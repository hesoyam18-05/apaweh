<?php

namespace App\Http\Controllers;

use App\Services\JftDataService;
use App\Services\JftScoringService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ExamController extends Controller
{
    private const SESSION_EXAM_KEY = 'jft_active_exam';
    private const SESSION_PROGRESS_KEY = 'jft_exam_progress';
    private const SESSION_RESULT_KEY = 'jft_exam_result';

    public function index(JftDataService $dataService, Request $request): View
    {
        $summary = $dataService->getExamSummary();
        $packages = $dataService->getExamPackages();
        $randomPackage = $dataService->getRandomGuidelinePackageDescriptor();
        $activeExam = $request->session()->get(self::SESSION_EXAM_KEY);

        return view('exam.index', [
            'summary' => $summary,
            'packages' => $packages,
            'randomPackage' => $randomPackage,
            'hasActiveExam' => is_array($activeExam) && ! empty($activeExam['questions']),
            'activePackageName' => $activeExam['metadata']['package_name'] ?? null,
        ]);
    }

    public function start(JftDataService $dataService, Request $request): RedirectResponse
    {
        $packages = $dataService->getExamPackages();
        $validSlugs = array_column($packages, 'slug');
        $validSlugs[] = JftDataService::RANDOM_GUIDELINE_SLUG;
        $requestedPackage = $request->input('package');
        $packageSlug = is_string($requestedPackage) && in_array($requestedPackage, $validSlugs, true)
            ? $requestedPackage
            : ($validSlugs[0] ?? null);

        $examSet = $dataService->generateExamSet($packageSlug);
        $durationMinutes = (int) ($examSet['metadata']['duration_minutes'] ?? 45);

        $request->session()->put(self::SESSION_EXAM_KEY, $examSet);
        $request->session()->put(self::SESSION_PROGRESS_KEY, [
            'answers' => [],
            'flags' => [],
            'started_at' => now()->timestamp,
            'expires_at' => now()->addMinutes($durationMinutes)->timestamp,
        ]);
        $request->session()->forget(self::SESSION_RESULT_KEY);

        return redirect()->route('exam.cbt');
    }

    public function cbt(JftDataService $dataService, Request $request): View|RedirectResponse
    {
        $examSet = $request->session()->get(self::SESSION_EXAM_KEY);
        if (! is_array($examSet) || empty($examSet['questions'])) {
            return redirect()->route('exam.index')
                ->with('status', 'Silakan mulai sesi ujian baru terlebih dahulu.');
        }

        $progress = $request->session()->get(self::SESSION_PROGRESS_KEY, []);
        $durationSeconds = ((int) ($examSet['metadata']['duration_minutes'] ?? 45)) * 60;
        $expiresAt = (int) ($progress['expires_at'] ?? (now()->timestamp + $durationSeconds));
        $remainingSeconds = max(0, $expiresAt - now()->timestamp);

        return view('exam.cbt', [
            'examId' => sha1((string) ($examSet['generated_at'] ?? '')),
            'metadata' => $examSet['metadata'],
            'sections' => array_values(array_filter(
                $examSet['sections'] ?? [],
                static fn (array $section): bool => (bool) ($section['enabled'] ?? false)
            )),
            'questions' => $dataService->sanitizeQuestionsForClient($examSet),
            'initialAnswers' => $progress['answers'] ?? [],
            'initialFlags' => $progress['flags'] ?? [],
            'remainingSeconds' => $remainingSeconds,
        ]);
    }

    public function saveProgress(Request $request): JsonResponse
    {
        if (! $request->session()->has(self::SESSION_EXAM_KEY)) {
            return response()->json(['saved' => false, 'message' => 'No active exam'], 404);
        }

        $validated = $request->validate([
            'answers' => ['nullable', 'array'],
            'flags' => ['nullable', 'array'],
        ]);

        $progress = $request->session()->get(self::SESSION_PROGRESS_KEY, []);
        $progress['answers'] = $validated['answers'] ?? [];
        $progress['flags'] = $validated['flags'] ?? [];
        $request->session()->put(self::SESSION_PROGRESS_KEY, $progress);

        return response()->json(['saved' => true]);
    }

    public function submit(JftScoringService $scoringService, Request $request): RedirectResponse
    {
        $examSet = $request->session()->get(self::SESSION_EXAM_KEY);
        if (! is_array($examSet) || empty($examSet['questions'])) {
            if ($request->session()->has(self::SESSION_RESULT_KEY)) {
                return redirect()->route('exam.result');
            }

            return redirect()->route('exam.index');
        }

        $rawPayload = $request->input('answers_json');
        if (is_string($rawPayload) && $rawPayload !== '') {
            $decoded = json_decode($rawPayload, true);
            $submittedAnswers = is_array($decoded) ? $decoded : [];
        } else {
            $submittedAnswers = $request->input('answers', []);
            if (! is_array($submittedAnswers)) {
                $submittedAnswers = [];
            }
        }

        $result = $scoringService->evaluate($examSet, $submittedAnswers);

        $request->session()->put(self::SESSION_RESULT_KEY, $result);
        $request->session()->forget([self::SESSION_EXAM_KEY, self::SESSION_PROGRESS_KEY]);

        return redirect()->route('exam.result');
    }

    public function result(Request $request): View|RedirectResponse
    {
        $result = $request->session()->get(self::SESSION_RESULT_KEY);
        if (! is_array($result)) {
            return redirect()->route('exam.index')
                ->with('status', 'Belum ada hasil ujian. Silakan selesaikan simulasi terlebih dahulu.');
        }

        return view('exam.result', [
            'result' => $result,
        ]);
    }
}
