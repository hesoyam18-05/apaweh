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
        $examSummary = $dataService->getExamSummary();

        return view('home', [
            'stats' => [
                'kanji_count' => count($kanjiList),
                'kotoba_count' => count($kotobaList),
                'bunpou_count' => count($bunpouList),
                'exam_question_total' => $examSummary['active_question_total'],
                'exam_max_score' => $examSummary['active_max_score'],
                'exam_duration' => $examSummary['metadata']['duration_minutes'] ?? 45,
            ],
        ]);
    }
}
