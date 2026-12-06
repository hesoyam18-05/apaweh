@extends('layouts.app')

@section('title', 'Test Result Notification — JFT-Basic')

@section('content')
@php
    $historyPayload = [
        'key' => md5(($result['package_slug'] ?? $result['package_name'] ?? 'exam').'|'.($result['evaluated_at'] ?? $result['evaluated_date'] ?? '').'|'.$result['total_score'].'|'.$result['total_correct']),
        'package_slug' => $result['package_slug'] ?? '',
        'package_name' => $result['package_name'] ?? 'Simulasi JFT-Basic',
        'date' => $result['evaluated_date'] ?? '',
        'total_score' => $result['total_score'],
        'max_score' => $result['active_max_score'],
        'percentage' => $result['percentage'],
        'passed' => (bool) $result['passed'],
        'total_correct' => $result['total_correct'],
        'total_questions' => $result['total_questions'],
    ];

    $wrongItemsPayload = array_values(array_map(static fn (array $item): array => [
        'id' => md5(($item['section_short_title'] ?? '').'|'.($item['question'] ?? '')),
        'package_name' => $result['package_name'] ?? 'Simulasi JFT-Basic',
        'section_short_title' => $item['section_short_title'] ?? '',
        'subcategory_label' => $item['subcategory_label'] ?? '',
        'passage_title' => $item['passage_title'] ?? null,
        'passage' => $item['passage'] ?? null,
        'image' => $item['image'] ?? null,
        'question' => $item['question'] ?? '',
        'options' => $item['options'] ?? [],
        'correct_index' => (int) ($item['correct_index'] ?? 0),
        'explanation' => $item['explanation'] ?? '',
    ], array_filter($result['review_items'] ?? [], static fn (array $item): bool => ! ($item['is_correct'] ?? false))));

    $correctIdsPayload = array_values(array_map(static fn (array $item): string => md5(($item['section_short_title'] ?? '').'|'.($item['question'] ?? '')), array_filter($result['review_items'] ?? [], static fn (array $item): bool => (bool) ($item['is_correct'] ?? false))));
@endphp
<div class="result-page mx-auto max-w-5xl px-4 sm:px-6 lg:px-8 py-5 sm:py-10"
     x-data="{ showReview: false, reviewFilter: 'all' }">

    @include('exam.result-sheet')

    <p class="mt-3 text-center text-xs text-stone-500 print:hidden">
        ✓ Hasil ujian &amp; daftar soal salah otomatis tersimpan di riwayat perangkat ini.
    </p>

    <!-- Action Buttons -->
    <div class="mt-8 grid gap-3 border-t border-stone-200 pt-6 sm:flex sm:flex-wrap sm:items-center sm:justify-between print:hidden">
        <div class="grid gap-3 text-center sm:flex sm:flex-wrap sm:items-center [&>button]:justify-center">
            <button @click="showReview = !showReview" type="button"
                    class="inline-flex items-center gap-2 rounded-xl bg-slate-900 px-5 py-3 text-sm font-bold text-white hover:bg-slate-800 transition cursor-pointer">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                </svg>
                <span x-text="showReview ? 'Tutup Review Jawaban' : 'Review Jawaban ({{ $result['total_questions'] }} Soal)'"></span>
            </button>

            <button onclick="window.print()" type="button"
                    class="inline-flex items-center gap-2 rounded-xl border border-stone-300 bg-white px-4 py-3 text-sm font-semibold text-slate-700 hover:bg-stone-100 transition cursor-pointer">
                Cetak Sertifikat
            </button>
        </div>

        <div class="grid gap-3 text-center sm:flex sm:flex-wrap sm:items-center [&>button]:justify-center">
            <a href="{{ route('exam.index') }}"
               class="rounded-xl border border-rose-200 bg-rose-50 px-5 py-3 text-sm font-bold text-rose-700 hover:bg-rose-100 transition">
                Ulangi Simulasi
            </a>
            <a href="{{ route('home') }}"
               class="rounded-xl border border-stone-300 bg-white px-5 py-3 text-sm font-semibold text-slate-700 hover:bg-stone-100 transition">
                Kembali ke Menu Utama
            </a>
        </div>
    </div>

    <!-- REVIEW JAWABAN SECTION -->
    <section x-show="showReview" x-cloak x-transition class="mt-8 space-y-5 print:hidden">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 rounded-2xl border border-stone-200 bg-white p-5 shadow-sm">
            <div>
                <h2 class="text-lg font-extrabold text-slate-900">Pembahasan & Review Jawaban</h2>
                <p class="text-xs text-slate-500">Periksa jawaban Anda dibandingkan dengan kunci jawaban resmi.</p>
            </div>
            <div class="grid grid-cols-3 rounded-xl border border-stone-200 bg-stone-50 p-1 text-xs font-semibold sm:inline-flex [&>button]:min-h-11">
                <button @click="reviewFilter = 'all'" type="button"
                        :class="reviewFilter === 'all' ? 'bg-slate-900 text-white' : 'text-slate-600'"
                        class="rounded-lg px-3 py-1.5 transition">Semua</button>
                <button @click="reviewFilter = 'wrong'" type="button"
                        :class="reviewFilter === 'wrong' ? 'bg-rose-600 text-white' : 'text-slate-600'"
                        class="rounded-lg px-3 py-1.5 transition">Salah / Kosong</button>
                <button @click="reviewFilter = 'correct'" type="button"
                        :class="reviewFilter === 'correct' ? 'bg-emerald-600 text-white' : 'text-slate-600'"
                        class="rounded-lg px-3 py-1.5 transition">Benar</button>
            </div>
        </div>

        @php($labels = ['A', 'B', 'C', 'D'])
        @foreach($result['review_items'] as $item)
            <article x-show="reviewFilter === 'all' || (reviewFilter === 'correct' && {{ $item['is_correct'] ? 'true' : 'false' }}) || (reviewFilter === 'wrong' && {{ $item['is_correct'] ? 'false' : 'true' }})"
                     class="rounded-2xl border {{ $item['is_correct'] ? 'border-emerald-200' : 'border-rose-200' }} bg-white p-4 shadow-sm sm:p-6">
                <div class="flex flex-wrap items-center justify-between gap-2 pb-3 border-b border-stone-100">
                    <div class="flex items-center gap-2">
                        <span class="inline-flex h-7 px-2.5 items-center justify-center rounded-lg bg-slate-900 text-xs font-bold text-white">
                            No. {{ $item['number'] }}
                        </span>
                        <span class="text-xs font-semibold text-slate-600">{{ $item['section_short_title'] }} • {{ $item['subcategory_label'] }}</span>
                    </div>
                    @if($item['is_correct'])
                        <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-bold text-emerald-700">
                            ✓ Benar (+{{ $item['earned_points'] }} Poin)
                        </span>
                    @elseif(! $item['is_answered'])
                        <span class="rounded-full bg-stone-100 px-3 py-1 text-xs font-bold text-slate-600">
                            — Tidak Dijawab (0 Poin)
                        </span>
                    @else
                        <span class="rounded-full bg-rose-50 px-3 py-1 text-xs font-bold text-rose-700">
                            ✕ Salah (0 Poin)
                        </span>
                    @endif
                </div>

                @if(!empty($item['passage']))
                    <div class="mt-4 rounded-xl bg-stone-50 border border-stone-200 p-4 font-jp text-sm text-slate-800 whitespace-pre-line leading-relaxed">
                        @if(!empty($item['passage_title']))
                            <div class="font-bold text-slate-900 mb-1.5">{{ $item['passage_title'] }}</div>
                        @endif
                        {!! $item['passage'] !!}
                    </div>
                @endif

                @if(!empty($item['audio']))
                    <div class="mt-4 rounded-xl border border-sky-200 bg-sky-50/70 p-3 flex flex-wrap items-center justify-between gap-2">
                        <span class="text-xs font-bold text-sky-900">Audio Soal Choukai (Mode Pembahasan):</span>
                        <audio src="{{ $item['audio'] }}" controls class="h-9 max-w-full"></audio>
                    </div>
                @endif

                @if(!empty($item['image']))
                    <div class="mt-4 rounded-xl border border-stone-200 bg-stone-50 p-3">
                        <img src="{{ $item['image'] }}" alt="Gambar soal {{ $item['number'] }}" class="mx-auto max-h-64 w-auto rounded-lg object-contain">
                    </div>
                @endif

                <div class="mt-4 font-jp text-base font-bold text-slate-900 whitespace-pre-line">
                    {!! $item['question'] !!}
                </div>

                <div class="mt-4 grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                    @foreach($item['options'] as $idx => $opt)
                        @php($isSelected = $item['selected_index'] === $idx)
                        @php($isKey = $item['correct_index'] === $idx)
                        <div class="flex items-center gap-3 rounded-xl border px-3.5 py-2.5 text-sm
                            {{ $isKey ? 'border-emerald-500 bg-emerald-50 text-emerald-950 font-semibold' : ($isSelected ? 'border-rose-400 bg-rose-50 text-rose-900' : 'border-stone-200 bg-white text-slate-600') }}">
                            <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-md text-xs font-bold
                                {{ $isKey ? 'bg-emerald-600 text-white' : ($isSelected ? 'bg-rose-600 text-white' : 'bg-stone-100 text-slate-600') }}">
                                {{ $labels[$idx] ?? ($idx + 1) }}
                            </span>
                            <span class="font-jp min-w-0 flex-1 wrap-anywhere">{!! $opt !!}</span>
                            @if($isKey)
                                <span class="text-[11px] font-bold text-emerald-700">Kunci</span>
                            @elseif($isSelected)
                                <span class="text-[11px] font-bold text-rose-700">Pilihan Anda</span>
                            @endif
                        </div>
                    @endforeach
                </div>

                @if(!empty($item['explanation']))
                    <div class="mt-4 rounded-xl bg-sky-50/70 border border-sky-200 px-4 py-3 text-xs sm:text-sm text-slate-700">
                        <strong class="text-sky-900">Pembahasan:</strong> {{ $item['explanation'] }}
                    </div>
                @endif
            </article>
        @endforeach
    </section>
</div>

<script>
(() => {
    try {
        const entry = @json($historyPayload);
        const history = JSON.parse(localStorage.getItem('jft_exam_history') || '[]');
        if (!history.some(h => h.key === entry.key)) {
            history.unshift(entry);
            localStorage.setItem('jft_exam_history', JSON.stringify(history.slice(0, 30)));
        }

        const wrongItems = @json($wrongItemsPayload);
        const correctIds = new Set(@json($correctIdsPayload));
        let bank = JSON.parse(localStorage.getItem('jft_exam_wrong_bank') || '[]');
        bank = bank.filter(item => !correctIds.has(item.id));
        const existingIds = new Set(bank.map(item => item.id));
        for (const w of wrongItems) {
            if (!existingIds.has(w.id)) {
                bank.unshift(w);
                existingIds.add(w.id);
            }
        }
        localStorage.setItem('jft_exam_wrong_bank', JSON.stringify(bank.slice(0, 120)));
    } catch (e) {}
})();
</script>
@endsection
