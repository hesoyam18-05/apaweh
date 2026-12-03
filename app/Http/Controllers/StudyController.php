<?php

namespace App\Http\Controllers;

use App\Services\JftDataService;
use Illuminate\View\View;

class StudyController extends Controller
{
    public function kanji(JftDataService $dataService): View
    {
        return view('study.kanji', [
            'kanjiList' => $dataService->getKanjiList(),
            'categories' => $dataService->getKanjiCategories(),
            'bookDays' => $dataService->getKanjiBookDays(),
            'bookCards' => $dataService->getKanjiBookCards(),
        ]);
    }

    public function kotoba(JftDataService $dataService): View
    {
        $filters = $dataService->getKotobaFilters();

        return view('study.kotoba', [
            'kotobaList' => $dataService->getKotobaList(),
            'categories' => $filters['categories'],
            'topics' => $filters['topics'],
        ]);
    }

    public function bunpou(JftDataService $dataService): View
    {
        return view('study.bunpou', [
            'bunpouList' => $dataService->getBunpouList(),
            'categories' => $dataService->getBunpouCategories(),
        ]);
    }
}
