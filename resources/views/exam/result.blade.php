@extends('layouts.app')

@section('title', 'Test Result Notification — JFT-Basic')

@section('content')
<div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8 py-8 sm:py-10"
     x-data="{ showReview: false, reviewFilter: 'all' }">

    <!-- Official Assessment Result Notification Card -->
    <section class="rounded-3xl border-2 border-slate-800 bg-white shadow-xl overflow-hidden print:shadow-none">
        <!-- Official Header -->
        <div class="border-b-4 border-rose-600 bg-slate-900 px-6 py-7 sm:px-10 text-white">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <div class="text-[11px] font-bold uppercase tracking-[0.2em] text-rose-300">
                        Assessment Result Notification • Simulation
                    </div>
                    <h1 class="mt-1.5 text-xl sm:text-2xl font-extrabold tracking-tight">
                        The Japan Foundation Test for Basic Japanese (JFT-Basic) - Test Result Notification
                    </h1>
                    <p class="mt-1 text-xs text-slate-300 font-jp">
                        国際交流基金日本語基礎テスト 判定結果通知書（模擬試験）
                    </p>
                </div>
                <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl border border-white/20 bg-white/10 font-jp text-2xl font-bold text-white">
                    証
                </div>
            </div>
        </div>

        <!-- Candidate / Simulation Info Strip -->
        <div class="grid grid-cols-1 sm:grid-cols-4 divide-y sm:divide-y-0 sm:divide-x divide-stone-200 border-b border-stone-200 bg-stone-50 text-sm">
            <div class="px-6 py-4">
                <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Paket Soal</div>
                <div class="mt-0.5 font-bold font-jp text-slate-900">{{ $result['package_name'] ?? 'Simulasi JFT-Basic' }}</div>
            </div>
            <div class="px-6 py-4">
                <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Tanggal Tes</div>
                <div class="mt-0.5 font-bold text-slate-900">{{ $result['evaluated_date'] }}</div>
            </div>
            <div class="px-6 py-4">
                <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Level Target</div>
                <div class="mt-0.5 font-bold text-slate-900">{{ $result['level_target'] }}</div>
            </div>
            <div class="px-6 py-4">
                <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Akurasi Jawaban</div>
                <div class="mt-0.5 font-bold text-slate-900">
                    {{ $result['total_correct'] }} / {{ $result['total_questions'] }} Benar ({{ $result['percentage'] }}%)
                </div>
            </div>
        </div>

        <!-- Main Total Score Box & Official Stamp -->
        <div class="p-6 sm:p-10">
            <div class="flex flex-col md:flex-row items-stretch md:items-center justify-between gap-6 rounded-2xl border-2 {{ $result['passed'] ? 'border-emerald-200 bg-emerald-50/40' : 'border-rose-200 bg-rose-50/40' }} p-6 sm:p-8">
                <div>
                    <div class="text-xs font-bold uppercase tracking-wider text-slate-500">
                        Total Score (Skala 250)
                    </div>
                    <div class="mt-2 flex items-baseline gap-3">
                        <span class="text-5xl sm:text-6xl font-black tracking-tight text-slate-900">
                            {{ $result['total_score'] }}
                        </span>
                        <span class="text-lg font-bold text-slate-500">
                            / {{ $result['active_max_score'] }} <span class="text-xs font-medium">(Skala penuh {{ $result['full_max_score'] }})</span>
                        </span>
                    </div>
                    <p class="mt-2 text-xs text-slate-600">
                        Rincian: Skor Sesi Aktif (<strong>{{ $result['raw_score'] }}</strong>) + Base Score (<strong>+{{ $result['base_score'] }}</strong>) = <strong>{{ $result['total_score'] }} Poin</strong> ({{ $result['percentage'] }}%).
                    </p>
                </div>

                <!-- PASS / NOT PASS Stamp -->
                <div class="flex flex-col items-start md:items-end justify-center">
                    <div class="inline-flex flex-col items-center rounded-2xl border-4 px-6 py-3 {{ $result['passed'] ? 'border-emerald-600 bg-white text-emerald-700' : 'border-rose-600 bg-white text-rose-700' }} shadow-sm">
                        <span class="text-[10px] font-bold uppercase tracking-[0.25em]">Result</span>
                        <span class="text-2xl sm:text-3xl font-black tracking-widest">{{ $result['status_badge'] }}</span>
                    </div>
                    <div class="mt-2 text-xs font-bold {{ $result['passed'] ? 'text-emerald-700' : 'text-rose-700' }}">
                        {{ $result['status_label'] }}
                    </div>
                </div>
            </div>

            @if(! $result['choukai_included'])
                <div class="mt-5 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-xs sm:text-sm text-amber-900 flex items-start gap-2.5">
                    <svg class="h-5 w-5 shrink-0 text-amber-600 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <div>
                        <strong>Catatan Mode Simulasi:</strong> Sesi <strong>Choukai (Listening Comprehension)</strong> belum disertakan pada simulasi ini (slot standar 60 poin). Skor maksimal paket ini adalah <strong>{{ $result['active_max_score'] }} poin</strong> (total skor 3 sesi aktif + 10 base score), dengan ambang batas kelulusan ≥ {{ $result['passing_percentage'] }}% (≥ {{ $result['passing_threshold_score'] }} poin).
                    </div>
                </div>
            @endif

            <!-- Section Breakdown -->
            <div class="mt-8">
                <h2 class="text-base font-bold text-slate-900 mb-4">Rincian Skor per Bagian (Section Breakdown)</h2>

                <div class="space-y-4">
                    @foreach($result['section_breakdown'] as $sec)
                        <div class="rounded-2xl border {{ $sec['enabled'] ? 'border-stone-200 bg-white' : 'border-dashed border-stone-300 bg-stone-50' }} p-4 sm:p-5">
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                                <div>
                                    <div class="flex items-center gap-2">
                                        <span class="font-bold text-slate-900">{{ $sec['title'] }}</span>
                                        @if(! $sec['enabled'])
                                            <span class="rounded bg-stone-200 px-2 py-0.5 text-[10px] font-bold uppercase text-slate-600">
                                                Skipped
                                            </span>
                                        @endif
                                    </div>
                                    <div class="text-xs text-slate-500 mt-0.5">
                                        @if($sec['enabled'])
                                            {{ $sec['correct_count'] }} benar dari {{ $sec['question_count'] }} soal ({{ $sec['points_per_question'] }} poin/soal)
                                        @else
                                            {{ $sec['note'] ?? 'Sesi belum diaktifkan' }}
                                        @endif
                                    </div>
                                </div>

                                <div class="text-left sm:text-right">
                                    @if($sec['enabled'])
                                        <span class="text-lg font-extrabold text-slate-900">{{ $sec['earned_score'] }}</span>
                                        <span class="text-xs font-semibold text-slate-500">/ {{ $sec['max_score'] }} Poin ({{ $sec['percentage'] }}%)</span>
                                    @else
                                        <span class="text-sm font-semibold text-slate-400">— / {{ $sec['max_score'] }} Poin</span>
                                    @endif
                                </div>
                            </div>

                            @if($sec['enabled'])
                                <div class="mt-3 h-2.5 w-full rounded-full bg-stone-100 overflow-hidden">
                                    <div class="h-full rounded-full transition-all duration-500 {{ $sec['percentage'] >= 80 ? 'bg-emerald-600' : ($sec['percentage'] >= 60 ? 'bg-amber-500' : 'bg-rose-600') }}"
                                         style="width: {{ $sec['percentage'] }}%"></div>
                                </div>
                            @else
                                <div class="mt-3 h-2.5 w-full rounded-full bg-stone-200/70"></div>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="mt-8 pt-6 border-t border-stone-200 flex flex-wrap items-center justify-between gap-3 print:hidden">
                <div class="flex flex-wrap items-center gap-3">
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

                <div class="flex flex-wrap items-center gap-3">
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
        </div>
    </section>

    <!-- REVIEW JAWABAN SECTION -->
    <section x-show="showReview" x-cloak x-transition class="mt-8 space-y-5 print:hidden">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 rounded-2xl border border-stone-200 bg-white p-5 shadow-sm">
            <div>
                <h2 class="text-lg font-extrabold text-slate-900">Pembahasan & Review Jawaban</h2>
                <p class="text-xs text-slate-500">Periksa jawaban Anda dibandingkan dengan kunci jawaban resmi.</p>
            </div>
            <div class="inline-flex rounded-xl border border-stone-200 bg-stone-50 p-1 text-xs font-semibold">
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
                     class="rounded-2xl border {{ $item['is_correct'] ? 'border-emerald-200' : 'border-rose-200' }} bg-white p-6 shadow-sm">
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
                            <span class="font-jp flex-1">{!! $opt !!}</span>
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
@endsection
