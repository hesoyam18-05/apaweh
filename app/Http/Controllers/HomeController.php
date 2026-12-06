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
        $randomPackage = $dataService->getRandomGuidelinePackageDescriptor();

        return view('home', [
            'stats' => [
                'kanji_count' => count($kanjiList),
                'kotoba_count' => count($kotobaList),
                'bunpou_count' => count($bunpouList),
                'verb_form_count' => count($conjugationData['verb_forms'] ?? []),
                'counter_count' => count($countersData['counters'] ?? []),
                'particle_count' => count($particlesData['particles'] ?? []),
                'kaiwa_count' => count($kaiwaData['situations'] ?? []),
                'exam_question_total' => $randomPackage['counts']['total'] ?? 50,
                'exam_max_score' => $randomPackage['max_score'] ?? 250,
                'exam_duration' => $randomPackage['duration_minutes'] ?? 60,
            ],
        ]);
    }
}
