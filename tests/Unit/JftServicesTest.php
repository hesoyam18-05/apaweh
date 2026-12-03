<?php

namespace Tests\Unit;

use App\Services\JftDataService;
use App\Services\JftScoringService;
use Tests\TestCase;

class JftServicesTest extends TestCase
{
    public function test_data_service_loads_all_study_json_files(): void
    {
        $service = new JftDataService();

        $kanji = $service->getKanjiList();
        $kotoba = $service->getKotobaList();
        $bunpou = $service->getBunpouList();

        $this->assertNotEmpty($kanji);
        $this->assertNotEmpty($kotoba);
        $this->assertNotEmpty($bunpou);
        $this->assertArrayHasKey('kanji', $kanji[0]);
        $this->assertArrayHasKey('word', $kotoba[0]);
        $this->assertArrayHasKey('pattern', $bunpou[0]);
    }

    public function test_exam_set_loads_exact_pdf_package_in_deterministic_order(): void
    {
        $service = new JftDataService();
        $packages = $service->getExamPackages();

        $this->assertCount(15, $packages);

        $examSetA = $service->generateExamSet('chichi');
        $examSetB = $service->generateExamSet('chichi');

        $this->assertSame('chichi', $examSetA['metadata']['package_slug']);
        $this->assertSame('CHICHI 父 UPDATE', $examSetA['metadata']['package_name']);
        $this->assertSame(39, $examSetA['metadata']['total_questions']);
        $this->assertSame(161, $examSetA['metadata']['active_max_score']);
        $this->assertFalse($examSetA['metadata']['choukai_included']);

        // Exact order from PDF (not shuffled)
        $this->assertSame(
            array_column($examSetA['questions'], 'id'),
            array_column($examSetB['questions'], 'id')
        );

        $questions = collect($examSetA['questions']);
        $this->assertCount(17, $questions->where('section_key', 'moji_goi'));
        $this->assertCount(10, $questions->where('section_key', 'kaiwa_hyougen'));
        $this->assertCount(0, $questions->where('section_key', 'choukai'));
        $this->assertCount(12, $questions->where('section_key', 'dokkai'));

        // Verify sections appear sequentially: moji_goi -> kaiwa_hyougen -> dokkai
        $expectedSections = array_merge(
            array_fill(0, 17, 'moji_goi'),
            array_fill(0, 10, 'kaiwa_hyougen'),
            array_fill(0, 12, 'dokkai')
        );
        $this->assertSame($expectedSections, $questions->pluck('section_key')->values()->all());

        $sanitized = $service->sanitizeQuestionsForClient($examSetA);
        $this->assertArrayNotHasKey('correct_index', $sanitized[0]);
        $this->assertArrayNotHasKey('explanation', $sanitized[0]);
    }

    public function test_scoring_service_calculates_exact_package_scores_and_pass_status(): void
    {
        $dataService = new JftDataService();
        $scoringService = new JftScoringService();
        $examSet = $dataService->generateExamSet('chichi');

        // 1. All correct for CHICHI => 17*3 (51) + 10*4 (40) + 12*5 (60) + 10 = 161 (PASSED)
        $allCorrect = [];
        foreach ($examSet['questions'] as $q) {
            $allCorrect[$q['id']] = $q['correct_index'];
        }
        $perfectResult = $scoringService->evaluate($examSet, $allCorrect);

        $this->assertSame(161, $perfectResult['total_score']);
        $this->assertSame(161, $perfectResult['active_max_score']);
        $this->assertSame(100.0, $perfectResult['percentage']);
        $this->assertTrue($perfectResult['passed']);
        $this->assertSame('PASSED (Level A2 Achieved)', $perfectResult['status_label']);

        // Verify Choukai skipped entry in breakdown
        $choukaiBreakdown = collect($perfectResult['section_breakdown'])->firstWhere('key', 'choukai');
        $this->assertNotNull($choukaiBreakdown);
        $this->assertFalse($choukaiBreakdown['enabled']);
        $this->assertSame('skipped', $choukaiBreakdown['status']);

        // 2. Empty answers => Base score 10 only (NOT PASSED)
        $emptyResult = $scoringService->evaluate($examSet, []);
        $this->assertSame(10, $emptyResult['total_score']);
        $this->assertFalse($emptyResult['passed']);
        $this->assertSame('NOT PASSED', $emptyResult['status_label']);

        // 3. >= 80% threshold check (120 raw + 10 base = 130 / 161 = 80.7% => PASSED)
        // 17*3 (51) + 6*4 (24) + 9*5 (45) = 120 raw
        $boundaryAnswers = [];
        $mojiCount = 0;
        $kaiwaCount = 0;
        $dokkaiCount = 0;
        foreach ($examSet['questions'] as $q) {
            if ($q['section_key'] === 'moji_goi' && $mojiCount < 17) {
                $boundaryAnswers[$q['id']] = $q['correct_index'];
                $mojiCount++;
            } elseif ($q['section_key'] === 'kaiwa_hyougen' && $kaiwaCount < 6) {
                $boundaryAnswers[$q['id']] = $q['correct_index'];
                $kaiwaCount++;
            } elseif ($q['section_key'] === 'dokkai' && $dokkaiCount < 9) {
                $boundaryAnswers[$q['id']] = $q['correct_index'];
                $dokkaiCount++;
            }
        }
        $boundaryPass = $scoringService->evaluate($examSet, $boundaryAnswers);
        $this->assertSame(130, $boundaryPass['total_score']);
        $this->assertTrue($boundaryPass['passed']);
    }
}
