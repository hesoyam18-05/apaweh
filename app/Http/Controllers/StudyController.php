<?php

namespace App\Http\Controllers;

use App\Services\JftDataService;
use Illuminate\Http\Request;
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
            'kanjiStories' => $dataService->getKanjiStories(),
        ]);
    }

    public function kotoba(Request $request, JftDataService $dataService): View
    {
        if ($request->query('mode') !== 'regular') {
            $bookDays = collect($dataService->getKotobaBookDays())->keyBy('day');

            return view('study.kotoba', [
                'bookDays' => $bookDays,
                'selectedBookDay' => $bookDays->get($request->integer('day')) ?? $bookDays->first(),
                'quizCards' => $bookDays->flatMap(fn (array $day): array => array_map(
                    fn (array $word): array => [
                        'day' => $day['day'],
                        'kanji' => $word['word'],
                        'reading' => $word['reading'],
                        'meaning' => $word['meaning'],
                    ],
                    $day['words'],
                ))->values()->all(),
            ]);
        }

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

    public function conjugation(JftDataService $dataService): View
    {
        return view('study.conjugation', [
            'conjugation' => $dataService->getConjugationData(),
        ]);
    }

    public function counters(JftDataService $dataService): View
    {
        return view('study.counters', [
            'countersData' => $dataService->getCountersData(),
        ]);
    }

    public function particles(JftDataService $dataService): View
    {
        return view('study.particles', [
            'particlesData' => $dataService->getParticlesData(),
        ]);
    }

    public function kaiwa(JftDataService $dataService): View
    {
        return view('study.kaiwa', [
            'kaiwaData' => $dataService->getKaiwaData(),
        ]);
    }

    public function kosoado(JftDataService $dataService): View
    {
        return view('study.kosoado', [
            'kosoadoData' => $dataService->getKosoadoData(),
        ]);
    }
}
