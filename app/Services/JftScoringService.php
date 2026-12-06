<?php

namespace App\Services;

class JftScoringService
{
    public const BASE_SCORE = 10;
    public const FULL_MAX_SCORE = 250;
    public const PASSING_SCORE_FULL = 200;
    public const PASSING_PERCENTAGE = 80.0;

    /**
     * Official section weights & quotas for JFT-Basic.
     */
    public const SECTION_WEIGHTS = [
        'moji_goi' => ['quota' => 13, 'points' => 3, 'max' => 39],
        'kaiwa_hyougen' => ['quota' => 15, 'points' => 4, 'max' => 60],
        // Slot Choukai disiapkan untuk diaktifkan nanti (15 soal x 4 poin = 60 poin):
        // 'choukai' => ['quota' => 15, 'points' => 4, 'max' => 60],
        'dokkai' => ['quota' => 15, 'points' => 5, 'max' => 75],
    ];

    /**
     * Calculate official JFT-Basic score, section breakdown, pass status, and review payload.
     *
     * @param  array<string, mixed>  $examSet
     * @param  array<string, int|string|null>  $submittedAnswers  Map of question_id => selected_index (0..3)
     * @return array<string, mixed>
     */
    public function evaluate(array $examSet, array $submittedAnswers): array
    {
        $sectionsMeta = $examSet['sections'] ?? [];
        $questions = $examSet['questions'] ?? [];
        $choukaiIncluded = (bool) ($examSet['metadata']['choukai_included'] ?? false);

        $sectionStats = [];
        foreach ($sectionsMeta as $sectionKey => $meta) {
            $sectionStats[$sectionKey] = [
                'key' => $sectionKey,
                'title' => $meta['title'] ?? $sectionKey,
                'short_title' => $meta['short_title'] ?? $sectionKey,
                'enabled' => (bool) ($meta['enabled'] ?? false),
                'points_per_question' => (int) ($meta['points_per_question'] ?? 0),
                'question_count' => (int) ($meta['question_count'] ?? 0),
                'max_score' => (int) ($meta['max_score'] ?? 0),
                'correct_count' => 0,
                'answered_count' => 0,
                'earned_score' => 0,
                'percentage' => 0.0,
            ];
        }

        $reviewItems = [];
        $totalCorrect = 0;
        $totalAnswered = 0;

        foreach ($questions as $question) {
            $qId = (string) $question['id'];
            $sectionKey = (string) $question['section_key'];
            $points = (int) $question['points'];
            $correctIndex = (int) $question['correct_index'];

            $rawAnswer = $submittedAnswers[$qId] ?? null;
            $selectedIndex = ($rawAnswer !== null && $rawAnswer !== '' && is_numeric($rawAnswer))
                ? (int) $rawAnswer
                : null;

            $isAnswered = $selectedIndex !== null && array_key_exists($selectedIndex, $question['options'] ?? []);
            $isCorrect = $isAnswered && $selectedIndex === $correctIndex;

            if ($isAnswered) {
                $totalAnswered++;
                $sectionStats[$sectionKey]['answered_count']++;
            }

            if ($isCorrect) {
                $totalCorrect++;
                $sectionStats[$sectionKey]['correct_count']++;
                $sectionStats[$sectionKey]['earned_score'] += $points;
            }

            $reviewItems[] = [
                'id' => $qId,
                'number' => $question['number'],
                'section_key' => $sectionKey,
                'section_short_title' => $question['section_short_title'],
                'subcategory_label' => $question['subcategory_label'],
                'points' => $points,
                'prompt_instruction' => $question['prompt_instruction'],
                'passage_title' => $question['passage_title'],
                'passage' => $question['passage'],
                'question' => $question['question'],
                'audio' => $question['audio'] ?? null,
                'image' => $question['image'] ?? null,
                'options' => $question['options'],
                'selected_index' => $isAnswered ? $selectedIndex : null,
                'correct_index' => $correctIndex,
                'is_answered' => $isAnswered,
                'is_correct' => $isCorrect,
                'earned_points' => $isCorrect ? $points : 0,
                'explanation' => $question['explanation'] ?? '',
            ];
        }

        $activeRawScore = 0;
        $activeRawMax = 0;

        foreach ($sectionStats as $key => &$stat) {
            if (! $stat['enabled']) {
                $stat['status'] = 'skipped';
                $stat['note'] = 'Choukai hanya disertakan pada Mode Acak 50 soal (tidak ada di paket PDF 3 bagian).';
                continue;
            }

            $stat['status'] = 'active';
            $stat['percentage'] = $stat['max_score'] > 0
                ? round(($stat['earned_score'] / $stat['max_score']) * 100, 1)
                : 0.0;

            $activeRawScore += $stat['earned_score'];
            $activeRawMax += $stat['max_score'];
        }
        unset($stat);

        if ($choukaiIncluded) {
            // Skala resmi JFT-Basic: 10–250 poin (Lulus Level A2: 200–250 poin)
            $scaledEarned = $activeRawMax > 0
                ? (int) round(($activeRawScore / $activeRawMax) * (self::FULL_MAX_SCORE - self::BASE_SCORE))
                : 0;
            $totalScore = self::BASE_SCORE + $scaledEarned;
            $activeMaxScore = self::FULL_MAX_SCORE;
        } else {
            $totalScore = $activeRawScore + self::BASE_SCORE;
            $activeMaxScore = $activeRawMax + self::BASE_SCORE; // 39 + 60 + 75 + 10 = 184 (tanpa Choukai)
        }

        $percentage = $activeMaxScore > 0
            ? round(($totalScore / $activeMaxScore) * 100, 1)
            : 0.0;

        if ($choukaiIncluded) {
            $passed = $totalScore >= self::PASSING_SCORE_FULL;
        } else {
            $passed = $totalScore >= self::PASSING_SCORE_FULL || $percentage >= self::PASSING_PERCENTAGE;
        }

        return [
            'evaluated_at' => now()->format('d F Y, H:i'),
            'evaluated_date' => now()->format('d F Y'),
            'package_slug' => $examSet['metadata']['package_slug'] ?? 'default',
            'package_name' => $examSet['metadata']['package_name'] ?? 'Simulasi JFT-Basic',
            'level_target' => 'CEFR A2',
            'choukai_included' => $choukaiIncluded,
            'base_score' => self::BASE_SCORE,
            'raw_score' => $activeRawScore,
            'total_score' => $totalScore,
            'active_max_score' => $activeMaxScore,
            'full_max_score' => self::FULL_MAX_SCORE,
            'percentage' => $percentage,
            'passing_threshold_score' => $choukaiIncluded
                ? self::PASSING_SCORE_FULL
                : (int) ceil($activeMaxScore * (self::PASSING_PERCENTAGE / 100)),
            'passing_percentage' => self::PASSING_PERCENTAGE,
            'passed' => $passed,
            'status_label' => $passed ? 'PASSED (Level A2 Achieved)' : 'NOT PASSED',
            'status_badge' => $passed ? 'PASS' : 'NOT PASS',
            'total_questions' => count($questions),
            'total_answered' => $totalAnswered,
            'total_correct' => $totalCorrect,
            'section_breakdown' => array_values($sectionStats),
            'review_items' => $reviewItems,
        ];
    }
}
