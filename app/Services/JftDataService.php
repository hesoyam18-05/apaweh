<?php

namespace App\Services;

use RuntimeException;

class JftDataService
{
    private string $dataPath;

    public function __construct(?string $dataPath = null)
    {
        $this->dataPath = $dataPath ?? storage_path('app/jft_data');
    }

    /**
     * Load all Kanji entries from kanji.json.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getKanjiList(): array
    {
        return $this->readJsonFile('kanji.json');
    }

    /**
     * @return array<int, array{day: int, topic: string|null, pages: list<array{file: string, width: int, height: int, label: string}>}>
     */
    public function getKanjiBookDays(): array
    {
        return $this->readJsonFile('kanji_book.json');
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function getKanjiBookCards(): array
    {
        return $this->readJsonFile('kanji_book_cards.json');
    }

    /**
     * Get unique Kanji categories for filtering.
     *
     * @return array<int, string>
     */
    public function getKanjiCategories(): array
    {
        return collect($this->getKanjiList())
            ->pluck('category')
            ->filter()
            ->unique()
            ->values()
            ->all();
    }

    /**
     * Load all Kotoba (vocabulary) entries from kotoba.json.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getKotobaList(): array
    {
        return $this->readJsonFile('kotoba.json');
    }

    /**
     * @return list<array{day: int, words: list<array{word: string, reading: string, meaning: string}>}>
     */
    public function getKotobaBookDays(): array
    {
        return $this->readJsonFile('kotoba_book.json');
    }

    /**
     * Get unique Kotoba categories and topics for filtering.
     *
     * @return array{categories: array<int, string>, topics: array<int, string>}
     */
    public function getKotobaFilters(): array
    {
        $items = collect($this->getKotobaList());

        return [
            'categories' => $items->pluck('category')->filter()->unique()->values()->all(),
            'topics' => $items->pluck('topic')->filter()->unique()->values()->all(),
        ];
    }

    /**
     * Load all Bunpou (grammar) entries from bunpou.json.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getBunpouList(): array
    {
        return $this->readJsonFile('bunpou.json');
    }

    /**
     * Get unique Bunpou categories for filtering.
     *
     * @return array<int, string>
     */
    public function getBunpouCategories(): array
    {
        return collect($this->getBunpouList())
            ->pluck('category')
            ->filter()
            ->unique()
            ->values()
            ->all();
    }

    /**
     * Load raw exam question bank from exam_questions.json.
     *
     * @return array<string, mixed>
     */
    public function getExamBank(): array
    {
        return $this->readJsonFile('exam_questions.json');
    }

    /**
     * Build a summary of active and placeholder sections for the exam instruction screen.
     *
     * @return array<string, mixed>
     */
    public function getExamSummary(): array
    {
        $bank = $this->getExamBank();
        $metadata = $bank['metadata'] ?? [];
        $sections = $bank['sections'] ?? [];

        $sectionSummaries = [];
        $activeQuestionTotal = 0;
        $activePointsTotal = 0;

        foreach ($sections as $key => $section) {
            $enabled = (bool) ($section['enabled'] ?? false);
            $pointsPerQuestion = (int) ($section['points_per_question'] ?? 0);
            $subcategories = $section['subcategories'] ?? [];
            $quotaTotal = array_sum(array_map(
                static fn (array $sub): int => (int) ($sub['quota'] ?? 0),
                $subcategories
            ));
            $maxPoints = $quotaTotal * $pointsPerQuestion;

            if ($enabled) {
                $activeQuestionTotal += $quotaTotal;
                $activePointsTotal += $maxPoints;
            }

            $sectionSummaries[] = [
                'key' => $key,
                'title' => $section['title'] ?? $key,
                'short_title' => $section['short_title'] ?? $key,
                'enabled' => $enabled,
                'points_per_question' => $pointsPerQuestion,
                'question_count' => $quotaTotal,
                'bank_count' => count($section['questions'] ?? []),
                'max_score' => $maxPoints,
                'subcategories' => $subcategories,
            ];
        }

        $baseScore = (int) ($metadata['base_score'] ?? 10);

        return [
            'metadata' => $metadata,
            'sections' => $sectionSummaries,
            'active_question_total' => $activeQuestionTotal,
            'active_max_score' => $activePointsTotal + $baseScore,
            'base_score' => $baseScore,
            'choukai_included' => (bool) ($sections['choukai']['enabled'] ?? false),
        ];
    }

    /**
     * Get the list of available PDF exam packages (ordered, unshuffled).
     *
     * @return array<int, array<string, mixed>>
     */
    public function getExamPackages(): array
    {
        $bank = $this->getExamBank();
        $packages = $bank['packages'] ?? [];

        return array_values(array_map(static function (array $pkg): array {
            return [
                'slug' => $pkg['slug'],
                'name' => $pkg['name'],
                'source_file' => $pkg['source_file'] ?? '',
                'counts' => $pkg['counts'] ?? [],
                'max_score' => (int) ($pkg['max_score'] ?? 0),
            ];
        }, $packages));
    }

    /**
     * Generate an ordered exam set from a chosen PDF package (no random shuffling).
     *
     * @return array<string, mixed>
     */
    public function generateExamSet(?string $packageSlug = null): array
    {
        $bank = $this->getExamBank();
        $metadata = $bank['metadata'] ?? [];
        $rawSections = $bank['sections'] ?? [];
        $packages = $bank['packages'] ?? [];

        if (! empty($packages)) {
            $selectedKey = ($packageSlug && isset($packages[$packageSlug]))
                ? $packageSlug
                : (string) array_key_first($packages);
            $package = $packages[$selectedKey];
        } else {
            $package = null;
        }

        $sectionDescriptors = [];
        $orderedQuestions = [];
        $globalNumber = 1;
        $activePointsTotal = 0;

        foreach ($rawSections as $sectionKey => $section) {
            $enabled = (bool) ($section['enabled'] ?? false);
            $pointsPerQuestion = (int) ($section['points_per_question'] ?? 0);
            $subcategories = $section['subcategories'] ?? [];

            if (! $enabled) {
                $placeholderQuota = array_sum(array_map(
                    static fn (array $sub): int => (int) ($sub['quota'] ?? 0),
                    $subcategories
                ));

                $sectionDescriptors[$sectionKey] = [
                    'key' => $sectionKey,
                    'title' => $section['title'] ?? $sectionKey,
                    'short_title' => $section['short_title'] ?? $sectionKey,
                    'enabled' => false,
                    'points_per_question' => $pointsPerQuestion,
                    'question_count' => $placeholderQuota,
                    'max_score' => $placeholderQuota * $pointsPerQuestion,
                    'start_number' => null,
                    'end_number' => null,
                ];

                continue;
            }

            $sectionStart = $globalNumber;
            $sectionNumber = 1;
            $sectionQuestionCount = 0;

            $sourceQuestions = $package !== null
                ? ($package['sections'][$sectionKey] ?? [])
                : ($section['questions'] ?? []);

            foreach ($sourceQuestions as $item) {
                $subKey = $item['subcategory'] ?? 'general';
                $subLabel = $subcategories[$subKey]['label'] ?? $subKey;

                $orderedQuestions[] = [
                    'id' => $item['id'],
                    'number' => $globalNumber,
                    'section_number' => $sectionNumber,
                    'section_key' => $sectionKey,
                    'section_title' => $section['title'] ?? $sectionKey,
                    'section_short_title' => $section['short_title'] ?? $sectionKey,
                    'subcategory' => $subKey,
                    'subcategory_label' => $subLabel,
                    'points' => $pointsPerQuestion,
                    'prompt_instruction' => $item['prompt_instruction'] ?? '',
                    'passage_title' => $item['passage_title'] ?? null,
                    'passage' => $item['passage'] ?? null,
                    'question' => $item['question'] ?? '',
                    'image' => $item['image'] ?? null,
                    'options' => $item['options'] ?? [],
                    'correct_index' => (int) ($item['correct_index'] ?? 0),
                    'explanation' => $item['explanation'] ?? '',
                ];

                $globalNumber++;
                $sectionNumber++;
                $sectionQuestionCount++;
            }

            $sectionMaxScore = $sectionQuestionCount * $pointsPerQuestion;
            $activePointsTotal += $sectionMaxScore;

            $sectionDescriptors[$sectionKey] = [
                'key' => $sectionKey,
                'title' => $section['title'] ?? $sectionKey,
                'short_title' => $section['short_title'] ?? $sectionKey,
                'enabled' => true,
                'points_per_question' => $pointsPerQuestion,
                'question_count' => $sectionQuestionCount,
                'max_score' => $sectionMaxScore,
                'start_number' => $sectionQuestionCount > 0 ? $sectionStart : null,
                'end_number' => $sectionQuestionCount > 0 ? $globalNumber - 1 : null,
            ];
        }

        $baseScore = (int) ($metadata['base_score'] ?? 10);

        return [
            'generated_at' => now()->toIso8601String(),
            'metadata' => [
                'title' => $metadata['title'] ?? 'JFT-Basic Simulation',
                'package_slug' => $package['slug'] ?? 'default',
                'package_name' => $package['name'] ?? 'Default Package',
                'source_file' => $package['source_file'] ?? '',
                'level' => $metadata['level'] ?? 'CEFR A2',
                'base_score' => $baseScore,
                'full_max_score' => (int) ($metadata['full_max_score'] ?? 250),
                'active_max_score' => $activePointsTotal + $baseScore,
                'total_questions' => count($orderedQuestions),
                'duration_minutes' => (int) ($metadata['duration_minutes'] ?? 45),
                'choukai_included' => (bool) ($rawSections['choukai']['enabled'] ?? false),
            ],
            'sections' => $sectionDescriptors,
            'questions' => $orderedQuestions,
        ];
    }

    /**
     * Strip answer keys and explanations before sending questions to the CBT client view.
     *
     * @param  array<string, mixed>  $examSet
     * @return array<int, array<string, mixed>>
     */
    public function sanitizeQuestionsForClient(array $examSet): array
    {
        return array_map(static function (array $q): array {
            return [
                'id' => $q['id'],
                'number' => $q['number'],
                'section_number' => $q['section_number'],
                'section_key' => $q['section_key'],
                'section_title' => $q['section_title'],
                'section_short_title' => $q['section_short_title'],
                'subcategory' => $q['subcategory'],
                'subcategory_label' => $q['subcategory_label'],
                'points' => $q['points'],
                'prompt_instruction' => $q['prompt_instruction'],
                'passage_title' => $q['passage_title'],
                'passage' => $q['passage'],
                'question' => $q['question'],
                'image' => $q['image'] ?? null,
                'options' => $q['options'],
            ];
        }, $examSet['questions'] ?? []);
    }

    /**
     * Read and decode a JSON file inside storage/app/jft_data.
     *
     * @return array<mixed>
     */
    private function readJsonFile(string $filename): array
    {
        $path = $this->dataPath.DIRECTORY_SEPARATOR.$filename;

        if (! file_exists($path)) {
            throw new RuntimeException("JFT data file not found: {$path}");
        }

        $content = file_get_contents($path);
        if ($content === false) {
            throw new RuntimeException("Unable to read JFT data file: {$path}");
        }

        $decoded = json_decode($content, true);
        if (json_last_error() !== JSON_ERROR_NONE || ! is_array($decoded)) {
            throw new RuntimeException("Invalid JSON in JFT data file {$filename}: ".json_last_error_msg());
        }

        return $decoded;
    }
}
