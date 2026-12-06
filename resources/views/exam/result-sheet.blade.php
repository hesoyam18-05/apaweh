@php
    $maximumScore = max(1, $result['active_max_score']);
    $scorePosition = min(100, max(0, 100 * $result['total_score'] / $maximumScore));
    $passingPosition = min(100, max(0, 100 * $result['passing_threshold_score'] / $maximumScore));
@endphp

<section aria-labelledby="result-heading"
         class="result-sheet mx-auto max-w-2xl border border-slate-400 bg-white p-3 text-slate-900 shadow-sm sm:p-7">
    <header class="border-b-2 border-slate-700 pb-3 text-center">
        <div class="mb-3 flex flex-wrap items-center justify-center gap-x-4 gap-y-2">
            <span class="text-sm font-extrabold tracking-wide text-slate-800">JFT-Basic</span>
            <span class="border border-rose-700 px-2 py-0.5 text-xs font-extrabold tracking-wider text-rose-800">HASIL SIMULASI</span>
        </div>
        <p lang="ja" class="font-jp text-sm font-bold sm:text-base">日本語基礎テスト 判定結果通知書（模擬試験）</p>
        <h1 id="result-heading" class="mt-1 text-sm font-semibold leading-snug sm:text-base">
            The Japan Foundation Test for Basic Japanese (JFT-Basic) - Test Result Notification
        </h1>
    </header>

    <section class="mt-3 border border-stone-300 bg-stone-100 p-3">
        <h2 class="border-b border-stone-300 pb-1 text-sm font-extrabold">
            <span lang="ja" class="font-jp">受験情報</span>
            <span class="ml-1 text-xs font-medium text-slate-700">Informasi Tes</span>
        </h2>
        <dl class="mt-2 grid grid-cols-2 gap-x-3 gap-y-2 text-sm">
            <div>
                <dt class="text-xs text-slate-600">Paket Soal</dt>
                <dd class="font-jp font-semibold wrap-anywhere">{{ $result['package_name'] ?? 'Simulasi JFT-Basic' }}</dd>
            </div>
            <div>
                <dt class="text-xs text-slate-600">Tanggal Tes</dt>
                <dd class="font-semibold">{{ $result['evaluated_date'] }}</dd>
            </div>
            <div>
                <dt class="text-xs text-slate-600">Level Target</dt>
                <dd class="font-semibold">{{ $result['level_target'] }}</dd>
            </div>
            <div>
                <dt class="text-xs text-slate-600">Jawaban Benar</dt>
                <dd class="font-semibold">{{ $result['total_correct'] }} / {{ $result['total_questions'] }} soal</dd>
            </div>
        </dl>
    </section>

    <section class="mt-3 border border-slate-500 p-3 sm:p-4">
        <div class="grid grid-cols-2 gap-3">
            <div>
                <h2 class="text-sm font-extrabold"><span lang="ja" class="font-jp">総合得点</span> <span class="text-xs font-medium">Skor Total</span></h2>
                <p class="mt-1 text-xl font-extrabold tabular-nums sm:text-2xl">
                    {{ $result['total_score'] }} <span class="text-sm font-medium text-slate-600">/ {{ $result['active_max_score'] }}</span>
                </p>
            </div>
            <div>
                <h2 class="text-sm font-extrabold"><span lang="ja" class="font-jp">判定結果</span> <span class="text-xs font-medium">Hasil</span></h2>
                <p class="mt-1 text-sm font-extrabold {{ $result['passed'] ? 'text-emerald-800' : 'text-rose-800' }}">{{ $result['status_label'] }}</p>
            </div>
        </div>
        <p class="mt-2 text-xs text-slate-600">Skor sesi aktif {{ $result['raw_score'] }} + skor dasar {{ $result['base_score'] }} · {{ $result['percentage'] }}% dari skala paket.</p>

        <div class="mt-3" aria-label="Skala skor simulasi">
            <div class="relative h-2.5 border border-slate-400 bg-rose-100">
                <div class="absolute inset-y-0 right-0 bg-emerald-200" style="left: {{ $passingPosition }}%"></div>
                <div class="absolute inset-y-0 w-px bg-slate-600" style="left: {{ $passingPosition }}%"></div>
                <div class="absolute top-1/2 size-3 -translate-x-1/2 -translate-y-1/2 rounded-full border-2 border-slate-900 bg-white"
                     style="left: {{ $scorePosition }}%"></div>
            </div>
            <div class="mt-1 flex justify-between gap-2 text-center text-xs tabular-nums text-slate-700">
                <span>0</span>
                <span>Ambang lulus {{ $result['passing_threshold_score'] }}</span>
                <span>{{ $result['active_max_score'] }}</span>
            </div>
        </div>

        <h2 class="mt-4 border-t border-stone-300 pt-2 text-sm font-extrabold">
            <span lang="ja" class="font-jp">セクション別の正答率</span>
            <span class="block text-xs font-medium text-slate-700">Persentase Jawaban Benar per Bagian</span>
        </h2>
        <ul class="mt-2 space-y-2.5">
            @foreach($result['section_breakdown'] as $sec)
                <li class="grid grid-cols-[minmax(0,1fr)_minmax(0,1fr)] items-center gap-2">
                    <div>
                        <p class="text-xs font-bold wrap-anywhere">{{ $sec['title'] }}</p>
                        <p class="text-xs text-slate-600">
                            @if($sec['enabled'])
                                {{ $sec['correct_count'] }}/{{ $sec['question_count'] }} benar · {{ $sec['earned_score'] }}/{{ $sec['max_score'] }} poin
                            @else
                                Tidak diujikan
                            @endif
                        </p>
                    </div>
                    @if($sec['enabled'])
                        <div class="flex items-center gap-1.5">
                            <div class="h-2 flex-1 overflow-hidden border border-stone-300 bg-stone-100" aria-hidden="true">
                                <div class="h-full bg-slate-500" style="width: {{ $sec['percentage'] }}%"></div>
                            </div>
                            <span class="min-w-9 text-right text-xs font-semibold tabular-nums">{{ $sec['percentage'] }}%</span>
                        </div>
                    @else
                        <span class="text-right text-xs text-slate-600">—</span>
                    @endif
                </li>
            @endforeach
        </ul>
    </section>

    @if(! $result['choukai_included'])
        <p class="mt-3 text-xs text-slate-600">Paket PDF ini terdiri dari 3 sesi tanpa Choukai. Untuk simulasi lengkap 4 sesi (50 soal, skala resmi 10–250 poin termasuk Choukai), gunakan Mode Acak Sesuai Pedoman JFT-Basic.</p>
    @endif
    <p class="mt-2 border-t border-stone-300 pt-2 text-center text-xs font-semibold text-slate-700">
        Dokumen hasil latihan JFT-Basic · Untuk pembelajaran
    </p>
</section>

<style>
    @media print {
        body:has(.result-sheet) > header,
        body:has(.result-sheet) > footer {
            display: none;
        }

        .result-page {
            max-width: none;
            padding: 0;
        }

        .result-sheet {
            break-inside: avoid;
            box-shadow: none;
            print-color-adjust: exact;
            -webkit-print-color-adjust: exact;
        }
    }
</style>
