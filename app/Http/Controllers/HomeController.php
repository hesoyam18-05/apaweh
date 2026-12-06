<?php

namespace App\Http\Controllers;

use App\Services\JftDataService;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(JftDataService $dataService): View
    {
        $kanjiList = $dataService->getKanjiList();
        $kotobaList = $dataService->getKotobaList();
        $bunpouList = $dataService->getBunpouList();
        $conjugationData = $dataService->getConjugationData();
        $countersData = $dataService->getCountersData();
        $particlesData = $dataService->getParticlesData();
        $kaiwaData = $dataService->getKaiwaData();
        $examSummary = $dataService->getExamSummary();

        return view('home', [
            'stats' => [
                'kanji_count' => count($kanjiList),
                'kotoba_count' => count($kotobaList),
                'bunpou_count' => count($bunpouList),
                'verb_form_count' => count($conjugationData['verb_forms'] ?? []),
                'counter_count' => count($countersData['counters'] ?? []),
                'particle_count' => count($particlesData['particles'] ?? []),
                'kaiwa_count' => count($kaiwaData['situations'] ?? []),
                'exam_question_total' => $examSummary['active_question_total'],
                'exam_max_score' => $examSummary['active_max_score'],
                'exam_duration' => $examSummary['metadata']['duration_minutes'] ?? 45,
            ],
        ]);
    }
}
