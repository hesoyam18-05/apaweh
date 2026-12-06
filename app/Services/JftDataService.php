<?php

namespace App\Services;

use RuntimeException;

class JftDataService
{
    public const RANDOM_GUIDELINE_SLUG = 'random_jft_guideline';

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
     * Load multi-theme Japanese reading stories for Kanji practice.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getKanjiStories(): array
    {
        return $this->readJsonFile('kanji_stories.json');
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
     * Load verb and adjective conjugation reference data from conjugation.json.
     *
     * @return array<string, mixed>
     */
    public function getConjugationData(): array
    {
        return $this->readJsonFile('conjugation.json');
    }

    /**
     * Load calendar (dates, months, years) and counter (josuushi) data from counters.json.
     *
     * @return array<string, mixed>
     */
    public function getCountersData(): array
    {
        return $this->readJsonFile('counters.json');
    }

    /**
     * Load Japanese particles reference, comparisons, and fill-in-the-blank quiz data from particles.json.
     *
     * @return array<string, mixed>
     */
    public function getParticlesData(): array
    {
        return $this->readJsonFile('particles.json');
    }

    /**
     * Load daily conversation (Kaiwa & Aizuchi) expressions and situational quiz data from kaiwa.json.
     *
     * @return array<string, mixed>
     */
    public function getKaiwaData(): array
    {
        return $this->readJsonFile('kaiwa.json');
    }

    /**
     * Load Kosoado (demonstratives) and position/direction reference data from kosoado.json.
     *
     * @return array<string, mixed>
     */
    public function getKosoadoData(): array
    {
        return $this->readJsonFile('kosoado.json');
    }

    /**
     * Load official Choukai (listening comprehension) audio & image sets from choukai.json.
     *
     * @return array<string, mixed>
     */
    public function getChoukaiData(): array
    {
        return $this->readJsonFile('choukai.json');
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
     * Official 50-question JFT-Basic subcategory quotas for the randomized 4-section mode.
     * Script & Vocab (12) + Conversation & Expression (12) + Listening (13) + Reading (13) = 50 questions.
     *
     * @var array<string, array<string, int>>
     */
    private const RANDOM_GUIDELINE_QUOTAS = [
        'moji_goi' => [
            'imi' => 3,
            'youhou' => 3,
            'yomikata' => 3,
            'kanji_meaning_usage' => 3,
        ],
        'kaiwa_hyougen' => [
            'bunpou' => 6,
            'hyougen' => 6,
        ],
        'choukai' => [
            'listening_comprehension' => 13,
        ],
        'dokkai' => [
            'reading_content' => 9,
            'info_search' => 4,
        ],
    ];

    /**
     * Build descriptor for the virtual JFT-guideline random sampling package.
     *
     * @return array<string, mixed>
     */
    public function getRandomGuidelinePackageDescriptor(): array
    {
        $choukaiBank = $this->getChoukaiData()['questions'] ?? [];
        $mojiCount = array_sum(self::RANDOM_GUIDELINE_QUOTAS['moji_goi']);
        $kaiwaCount = array_sum(self::RANDOM_GUIDELINE_QUOTAS['kaiwa_hyougen']);
        $choukaiCount = min(array_sum(self::RANDOM_GUIDELINE_QUOTAS['choukai']), count($choukaiBank));
        $dokkaiCount = array_sum(self::RANDOM_GUIDELINE_QUOTAS['dokkai']);

        $counts = [
            'moji_goi' => $mojiCount,
            'kaiwa_hyougen' => $kaiwaCount,
            'choukai' => $choukaiCount,
            'dokkai' => $dokkaiCount,
            'total' => $mojiCount + $kaiwaCount + $choukaiCount + $dokkaiCount,
        ];

        return [
            'slug' => self::RANDOM_GUIDELINE_SLUG,
            'name' => 'Acak Sesuai Pedoman JFT-Basic',
            'source_file' => '50 soal · 60 menit · Skala skor resmi 10–250 (Lulus A2: 200–250)',
            'counts' => $counts,
            'max_score' => 250,
            'duration_minutes' => 60,
            'choukai_included' => $choukaiCount > 0,
            'choukai_bank_count' => count($choukaiBank),
            'is_random' => true,
        ];
    }

    /**
     * Generate an ordered exam set from a chosen PDF package, or random sampling following official JFT-Basic quotas.
     *
     * @return array<string, mixed>
     */
    public function generateExamSet(?string $packageSlug = null): array
    {
        if ($packageSlug === self::RANDOM_GUIDELINE_SLUG) {
            return $this->generateRandomGuidelineExamSet();
        }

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
     * Generate a randomized exam set strictly following official JFT-Basic section and subcategory quotas.
     *
     * @return array<string, mixed>
     */
    public function generateRandomGuidelineExamSet(): array
    {
        $bank = $this->getExamBank();
        $metadata = $bank['metadata'] ?? [];
        $rawSections = $bank['sections'] ?? [];
        $packages = $bank['packages'] ?? [];

        $sectionDescriptors = [];
        $orderedQuestions = [];
        $globalNumber = 1;
        $activePointsTotal = 0;

        $choukaiBankQuestions = $this->getChoukaiData()['questions'] ?? [];
        $choukaiEnabledInRandom = count($choukaiBankQuestions) > 0;

        foreach ($rawSections as $sectionKey => $section) {
            $isChoukai = $sectionKey === 'choukai';
            $enabled = $isChoukai ? $choukaiEnabledInRandom : (bool) ($section['enabled'] ?? false);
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

            // Kumpulkan seluruh soal unik untuk sesi ini dari semua paket dan bank sesi
            $poolBySub = [];
            $seenFingerprints = [];
            $allCandidates = [];

            if ($isChoukai) {
                $allCandidates = $choukaiBankQuestions;
            } else {
                foreach ($packages as $pkg) {
                    foreach ($pkg['sections'][$sectionKey] ?? [] as $item) {
                        $allCandidates[] = $item;
                    }
                }
                foreach ($section['questions'] ?? [] as $item) {
                    $allCandidates[] = $item;
                }
            }

            foreach ($allCandidates as $item) {
                $fingerprint = md5(
                    trim((string) ($item['id'] ?? '')).'|'.
                    trim((string) ($item['question'] ?? '')).'|'.
                    trim((string) ($item['passage'] ?? '')).'|'.
                    trim((string) ($item['image'] ?? '')).'|'.
                    trim((string) ($item['audio'] ?? ''))
                );
                if (isset($seenFingerprints[$fingerprint])) {
                    continue;
                }
                $seenFingerprints[$fingerprint] = true;
                $subKey = (string) ($item['subcategory'] ?? 'general');
                $poolBySub[$subKey][] = $item;
            }

            $selectedForSection = [];
            $usedIds = [];

            // Ambil acak sesuai kuota resmi 50 soal (12 + 12 + 13 + 13) per sub-kategori
            $sectionQuotas = self::RANDOM_GUIDELINE_QUOTAS[$sectionKey] ?? null;

            foreach ($subcategories as $subKey => $subInfo) {
                $quota = $sectionQuotas !== null
                    ? (int) ($sectionQuotas[$subKey] ?? 0)
                    : (int) ($subInfo['quota'] ?? 0);
                if ($quota <= 0) {
                    continue;
                }

                $subPool = $poolBySub[$subKey] ?? [];
                shuffle($subPool);
                $picked = array_slice($subPool, 0, $quota);

                foreach ($picked as $item) {
                    $selectedForSection[] = $item;
                    $usedIds[$item['id'] ?? spl_object_id((object) $item)] = true;
                }
            }

            $sectionStart = $globalNumber;
            $sectionNumber = 1;
            $sectionQuestionCount = 0;

            foreach ($selectedForSection as $item) {
                $subKey = $item['subcategory'] ?? 'general';
                $subLabel = $subcategories[$subKey]['label'] ?? $subKey;

                $orderedQuestions[] = [
                    'id' => 'rnd_'.$globalNumber.'_'.($item['id'] ?? $globalNumber),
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
                    'audio' => $item['audio'] ?? null,
                    'max_plays' => isset($item['max_plays']) ? (int) $item['max_plays'] : null,
                    'image' => $item['image'] ?? null,
                    'options_are_images' => (bool) ($item['options_are_images'] ?? false),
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
                'package_slug' => self::RANDOM_GUIDELINE_SLUG,
                'package_name' => 'Acak Sesuai Pedoman JFT-Basic',
                'source_file' => 'Sampling acak proporsional 4 sesi (termasuk Choukai resmi Japan Foundation)',
                'level' => $metadata['level'] ?? 'CEFR A2',
                'base_score' => $baseScore,
                'full_max_score' => (int) ($metadata['full_max_score'] ?? 250),
                'active_max_score' => $choukaiEnabledInRandom
                    ? (int) ($metadata['full_max_score'] ?? 250)
                    : ($activePointsTotal + $baseScore),
                'total_questions' => count($orderedQuestions),
                'duration_minutes' => $choukaiEnabledInRandom ? 60 : (int) ($metadata['duration_minutes'] ?? 45),
                'choukai_included' => $choukaiEnabledInRandom,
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
                'audio' => $q['audio'] ?? null,
                'max_plays' => $q['max_plays'] ?? null,
                'image' => $q['image'] ?? null,
                'options_are_images' => (bool) ($q['options_are_images'] ?? false),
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
