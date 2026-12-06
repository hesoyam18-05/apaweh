@extends('layouts.app')

@section('title', 'Kata Tunjuk (こそあど) & Posisi/Arah — JFT-Basic')

@section('content')
<div class="mx-auto max-w-6xl px-4 py-6 sm:px-6 sm:py-10 lg:px-8"
     x-data="kosoadoApp({{ \Illuminate\Support\Js::from($kosoadoData) }})">

    <!-- Header -->
    <div class="border-b border-stone-300 pb-6">
        <div class="flex items-center gap-2 text-xs font-semibold text-stone-500">
            <a href="{{ route('home') }}" class="hover:text-red-800 hover:underline">Beranda</a>
            <span>/</span>
            <span class="text-red-800">こそあど &amp; Posisi</span>
        </div>
        <div class="mt-2 flex flex-col gap-3 md:flex-row md:items-end md:justify-between">
            <div>
                <h1 class="text-2xl font-extrabold text-stone-900 sm:text-3xl">Kata Tunjuk (こそあど) &amp; Arah / Posisi</h1>
                <p class="mt-1 max-w-2xl text-sm text-stone-600">
                    Ringkasan kata tunjuk こ・そ・あ・ど, kosakata posisi benda, arah mata angin, penunjuk jalan, dan kuis cepat.
                </p>
            </div>
        </div>

        <!-- Tabs -->
        <div class="mt-5 -mb-6 grid grid-cols-3 gap-1 sm:flex sm:flex-wrap sm:gap-x-6 sm:gap-y-1" role="tablist">
            <button type="button" role="tab" @click="activeTab = 'kosoado'"
                    :aria-selected="activeTab === 'kosoado'"
                    :class="activeTab === 'kosoado' ? 'border-red-800 text-stone-900' : 'border-transparent text-stone-500 hover:text-stone-900'"
                    class="min-h-11 border-b-2 px-1 text-center text-xs font-semibold transition sm:text-left sm:text-sm">
                <span class="font-jp">こそあど</span>
            </button>
            <button type="button" role="tab" @click="activeTab = 'positions'"
                    :aria-selected="activeTab === 'positions'"
                    :class="activeTab === 'positions' ? 'border-red-800 text-stone-900' : 'border-transparent text-stone-500 hover:text-stone-900'"
                    class="min-h-11 border-b-2 px-1 text-center text-xs font-semibold transition sm:text-left sm:text-sm">
                Posisi &amp; Arah
            </button>
            <button type="button" role="tab" @click="activeTab = 'quiz'"
                    :aria-selected="activeTab === 'quiz'"
                    :class="activeTab === 'quiz' ? 'border-red-800 text-stone-900' : 'border-transparent text-stone-500 hover:text-stone-900'"
                    class="min-h-11 border-b-2 px-1 text-center text-xs font-semibold transition sm:text-left sm:text-sm">
                Kuis Cepat
            </button>
        </div>
    </div>

    <!-- TAB 1: KOSOADO -->
    <section x-show="activeTab === 'kosoado'" class="mt-6 space-y-6">
        <!-- Konsep 4 Awalan -->
        <div class="grid grid-cols-2 gap-2.5 lg:grid-cols-4">
            <template x-for="r in rules" :key="r.prefix">
                <div class="min-w-0 border border-stone-300 bg-white p-3.5">
                    <div class="font-jp text-xl font-extrabold text-red-800" x-text="r.prefix"></div>
                    <div class="mt-0.5 text-sm font-bold text-stone-900" x-text="r.label"></div>
                    <p class="mt-1 text-xs leading-relaxed text-stone-600" x-text="r.desc"></p>
                </div>
            </template>
        </div>

        <!-- Daftar Seri Kosoado -->
        <div class="space-y-4">
            <template x-for="(row, rIdx) in rows" :key="rIdx">
                <article class="min-w-0 border border-stone-300 bg-white p-4 sm:p-5">
                    <div class="flex flex-wrap items-baseline justify-between gap-2 border-b border-stone-200 pb-2.5">
                        <h2 class="font-serif text-lg font-extrabold text-stone-900" x-text="row.group"></h2>
                        <span class="text-xs text-stone-500" x-text="row.note"></span>
                    </div>

                    <div class="mt-3.5 grid grid-cols-2 gap-2 sm:grid-cols-4">
                        <div class="min-w-0 border border-stone-200 bg-[#fbf9f4] p-3">
                            <span class="block text-[11px] font-semibold text-stone-500">こ (dekat saya)</span>
                            <div class="mt-1 flex items-center justify-between gap-1">
                                <span class="font-jp text-base font-extrabold text-stone-900" x-text="row.ko"></span>
                                <button type="button" @click="speakJp(row.ko.replace('〜', ''))" aria-label="Dengar" class="inline-flex h-7 w-7 shrink-0 items-center justify-center border border-stone-300 bg-white text-stone-500 hover:border-red-800 hover:text-red-800">
                                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5L6 9H2v6h4l5 4V5zm4.54 3.46a5 5 0 010 7.07" /></svg>
                                </button>
                            </div>
                        </div>
                        <div class="min-w-0 border border-stone-200 bg-[#fbf9f4] p-3">
                            <span class="block text-[11px] font-semibold text-stone-500">そ (dekat Anda)</span>
                            <div class="mt-1 flex items-center justify-between gap-1">
                                <span class="font-jp text-base font-extrabold text-stone-900" x-text="row.so"></span>
                                <button type="button" @click="speakJp(row.so.replace('〜', ''))" aria-label="Dengar" class="inline-flex h-7 w-7 shrink-0 items-center justify-center border border-stone-300 bg-white text-stone-500 hover:border-red-800 hover:text-red-800">
                                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5L6 9H2v6h4l5 4V5zm4.54 3.46a5 5 0 010 7.07" /></svg>
                                </button>
                            </div>
                        </div>
                        <div class="min-w-0 border border-stone-200 bg-[#fbf9f4] p-3">
                            <span class="block text-[11px] font-semibold text-stone-500">あ (jauh)</span>
                            <div class="mt-1 flex items-center justify-between gap-1">
                                <span class="font-jp text-base font-extrabold text-stone-900" x-text="row.a"></span>
                                <button type="button" @click="speakJp(row.a.replace('〜', ''))" aria-label="Dengar" class="inline-flex h-7 w-7 shrink-0 items-center justify-center border border-stone-300 bg-white text-stone-500 hover:border-red-800 hover:text-red-800">
                                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5L6 9H2v6h4l5 4V5zm4.54 3.46a5 5 0 010 7.07" /></svg>
                                </button>
                            </div>
                        </div>
                        <div class="min-w-0 border border-stone-200 border-l-2 border-l-red-800 bg-white p-3">
                            <span class="block text-[11px] font-semibold text-red-800">ど (tanya)</span>
                            <div class="mt-1 flex items-center justify-between gap-1">
                                <span class="font-jp text-base font-extrabold text-red-900" x-text="row.do"></span>
                                <button type="button" @click="speakJp(row.do.replace('〜', ''))" aria-label="Dengar" class="inline-flex h-7 w-7 shrink-0 items-center justify-center border border-stone-300 bg-[#fbf9f4] text-stone-500 hover:border-red-800 hover:text-red-800">
                                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5L6 9H2v6h4l5 4V5zm4.54 3.46a5 5 0 010 7.07" /></svg>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="mt-3 flex items-start justify-between gap-2 border-t border-stone-200 pt-3">
                        <div class="min-w-0">
                            <div class="font-jp text-sm font-semibold wrap-anywhere text-stone-900" x-text="row.example_jp"></div>
                            <div class="text-xs text-stone-600" x-text="row.example_id"></div>
                        </div>
                        <button type="button" @click="speakJp(row.example_jp)" aria-label="Dengarkan contoh"
                                class="inline-flex h-8 w-8 shrink-0 items-center justify-center border border-stone-300 bg-[#fbf9f4] text-stone-600 hover:border-red-800 hover:text-red-800">
                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M11 5L6 9H2v6h4l5 4V5zm4.54 3.46a5 5 0 010 7.07" />
                            </svg>
                        </button>
                    </div>
                </article>
            </template>
        </div>
    </section>

    <!-- TAB 2: POSISI & ARAH -->
    <section x-show="activeTab === 'positions'" x-cloak class="mt-6 space-y-6">
        <!-- Posisi Benda -->
        <div class="border border-stone-300 bg-white p-4 sm:p-6">
            <h2 class="font-serif text-xl font-extrabold text-stone-900">Posisi Benda &amp; Tempat (〜の + posisi)</h2>
            <p class="mt-1 text-xs text-stone-600">Rumus: [Kata Benda] の [Posisi] に あります / います.</p>

            <div class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3">
                <template x-for="(pos, pIdx) in positions" :key="pIdx">
                    <div class="flex min-w-0 flex-col justify-between border border-stone-200 bg-[#fbf9f4] p-3.5">
                        <div>
                            <div class="flex items-start justify-between gap-2">
                                <div>
                                    <span class="font-jp text-xl font-extrabold text-stone-900" x-text="pos.kanji"></span>
                                    <span class="ml-1.5 font-jp text-sm font-semibold text-red-800" x-text="pos.reading"></span>
                                </div>
                                <button type="button" @click="speakJp(pos.reading)" aria-label="Dengarkan posisi"
                                        class="inline-flex h-7 w-7 shrink-0 items-center justify-center border border-stone-300 bg-white text-stone-600 hover:border-red-800 hover:text-red-800">
                                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 5L6 9H2v6h4l5 4V5zm4.54 3.46a5 5 0 010 7.07" />
                                    </svg>
                                </button>
                            </div>
                            <p class="mt-0.5 text-xs font-bold text-stone-700" x-text="pos.meaning"></p>
                        </div>
                        <div class="mt-2.5 border-t border-stone-200 pt-2">
                            <div class="flex items-start justify-between gap-2">
                                <p class="min-w-0 font-jp text-xs font-semibold wrap-anywhere text-stone-800" x-text="pos.example_jp"></p>
                                <button type="button" @click="speakJp(pos.example_jp)" aria-label="Dengarkan contoh"
                                        class="inline-flex h-6 w-6 shrink-0 items-center justify-center border border-stone-300 bg-white text-stone-500 hover:border-red-800 hover:text-red-800">
                                    <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 5L6 9H2v6h4l5 4V5zm4.54 3.46a5 5 0 010 7.07" />
                                    </svg>
                                </button>
                            </div>
                            <p class="mt-0.5 text-[11px] text-stone-500" x-text="pos.example_id"></p>
                        </div>
                    </div>
                </template>
            </div>
        </div>

        <!-- Arah Mata Angin & Petunjuk Jalan -->
        <div class="border border-stone-300 bg-white p-4 sm:p-6">
            <h2 class="font-serif text-xl font-extrabold text-stone-900">Arah Mata Angin &amp; Penunjuk Jalan</h2>
            <div class="mt-4 grid grid-cols-2 gap-2.5 sm:grid-cols-4">
                <template x-for="(dir, dIdx) in directions" :key="dIdx">
                    <div class="min-w-0 border border-stone-200 bg-[#fbf9f4] p-3">
                        <div class="flex items-start justify-between gap-1">
                            <span class="font-jp text-lg font-extrabold text-stone-900" x-text="dir.kanji"></span>
                            <button type="button" @click="speakJp(dir.reading)" aria-label="Dengarkan arah"
                                    class="inline-flex h-7 w-7 shrink-0 items-center justify-center border border-stone-300 bg-white text-stone-600 hover:border-red-800 hover:text-red-800">
                                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M11 5L6 9H2v6h4l5 4V5zm4.54 3.46a5 5 0 010 7.07" />
                                </svg>
                            </button>
                        </div>
                        <div class="mt-0.5 font-jp text-sm font-bold text-red-800" x-text="dir.reading"></div>
                        <div class="text-xs text-stone-600" x-text="dir.meaning"></div>
                    </div>
                </template>
            </div>
        </div>
    </section>

    <!-- TAB 3: KUIS CEPAT -->
    <section x-show="activeTab === 'quiz'" x-cloak class="mx-auto mt-6 max-w-3xl">
        <!-- FASE 1: PENGATURAN -->
        <div x-show="quizPhase === 'setup'" class="min-w-0 border border-stone-300 bg-white p-4 sm:p-6">
            <div class="border-b border-stone-200 pb-4">
                <h2 class="font-serif text-xl font-extrabold text-stone-900">Atur Kuis こそあど &amp; Posisi</h2>
                <p class="mt-0.5 text-xs text-stone-600">Pilih cakupan materi dan jumlah soal.</p>
            </div>

            <div class="mt-5">
                <span class="block text-xs font-bold uppercase tracking-wider text-stone-500">Materi</span>
                <div class="mt-2 grid grid-cols-3 gap-1.5">
                    <button type="button" @click="quizScope = 'all'"
                            :class="quizScope === 'all' ? 'border-stone-900 bg-stone-900 text-white' : 'border-stone-300 bg-[#fbf9f4] text-stone-700'"
                            class="min-h-10 border px-3 py-2 text-xs font-semibold">Semua</button>
                    <button type="button" @click="quizScope = 'kosoado'"
                            :class="quizScope === 'kosoado' ? 'border-stone-900 bg-stone-900 text-white' : 'border-stone-300 bg-[#fbf9f4] text-stone-700'"
                            class="min-h-10 border px-3 py-2 font-jp text-xs font-semibold">こそあど</button>
                    <button type="button" @click="quizScope = 'position'"
                            :class="quizScope === 'position' ? 'border-stone-900 bg-stone-900 text-white' : 'border-stone-300 bg-[#fbf9f4] text-stone-700'"
                            class="min-h-10 border px-3 py-2 text-xs font-semibold">Posisi &amp; Arah</button>
                </div>
            </div>

            <div class="mt-5 border-t border-stone-200 pt-4">
                <div class="flex flex-wrap items-baseline justify-between gap-2">
                    <span class="text-xs font-bold uppercase tracking-wider text-stone-500">Jumlah Soal</span>
                    <span class="text-xs tabular-nums text-stone-600">Bank soal: <strong class="text-stone-900" x-text="quizPool.length"></strong> soal</span>
                </div>
                <div class="mt-2 grid grid-cols-3 gap-2 sm:flex sm:flex-wrap">
                    <template x-for="cnt in [5, 10, 0]" :key="'ksc-' + cnt">
                        <button type="button" @click="quizLimit = cnt"
                                :class="quizLimit === cnt ? 'border-red-800 bg-red-800 text-white' : 'border-stone-300 bg-white text-stone-700'"
                                class="min-h-10 border px-4 py-2 text-xs font-semibold tabular-nums"
                                x-text="cnt === 0 ? 'Semua' : (cnt + ' Soal')"></button>
                    </template>
                </div>
            </div>

            <div class="mt-6 flex justify-end border-t border-stone-200 pt-4">
                <button type="button" @click="startQuiz()" :disabled="quizPool.length === 0"
                        class="min-h-11 w-full bg-red-800 px-6 py-2.5 text-sm font-semibold text-white hover:bg-red-900 disabled:opacity-40 sm:w-auto">
                    Mulai Latihan &rarr;
                </button>
            </div>
        </div>

        <!-- FASE 2: MENGERJAKAN -->
        <div x-show="quizPhase === 'playing' && currentQuiz" x-cloak class="min-w-0 border border-stone-300 bg-white p-4 sm:p-8">
            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-stone-200 pb-3">
                <div class="text-xs font-semibold tabular-nums text-stone-600">
                    Soal <strong class="text-stone-900" x-text="quizIndex + 1"></strong> / <span x-text="quizQuestions.length"></span>
                    <span class="mx-1.5 text-stone-300">|</span>
                    Benar: <strong class="text-red-800" x-text="quizScore"></strong>
                </div>
                <button type="button" @click="quizPhase = 'setup'"
                        class="min-h-9 border border-stone-300 bg-[#fbf9f4] px-3 py-1 text-xs font-semibold text-stone-700">
                    Ubah Pengaturan
                </button>
            </div>

            <div class="mt-3 h-1.5 w-full bg-stone-200">
                <div class="h-full bg-red-800 transition-all duration-200"
                     :style="'width: ' + (quizQuestions.length ? (((quizIndex + 1) / quizQuestions.length) * 100) : 0) + '%'"></div>
            </div>

            <template x-if="currentQuiz">
                <div class="mt-5 min-w-0">
                    <div class="font-jp text-xl font-extrabold leading-relaxed wrap-anywhere text-stone-900 sm:text-2xl" x-text="currentQuiz.prompt"></div>
                    <p class="mt-1.5 text-sm text-stone-600" x-text="currentQuiz.translation"></p>

                    <div class="mt-6 grid grid-cols-2 gap-2.5">
                        <template x-for="(opt, idx) in currentQuiz.options" :key="quizIndex + '-' + idx">
                            <button type="button" @click="answerQuiz(idx)" :disabled="quizSelected !== null"
                                    :class="quizOptionClass(idx)"
                                    class="min-h-12 min-w-0 border px-4 py-3 text-center font-jp text-sm font-bold wrap-anywhere transition">
                                <span x-text="opt"></span>
                            </button>
                        </template>
                    </div>

                    <div x-show="quizSelected !== null" x-cloak class="mt-5 flex flex-col gap-3 border-t border-stone-200 pt-4 sm:flex-row sm:items-center sm:justify-between">
                        <div class="min-w-0 space-y-1 text-sm">
                            <p class="font-semibold" :class="quizSelected === currentQuiz.correctIndex ? 'text-emerald-800' : 'text-red-800'"
                               x-text="quizSelected === currentQuiz.correctIndex ? 'Benar!' : ('Jawaban benar: ' + currentQuiz.answer)"></p>
                            <p class="text-xs text-stone-600" x-text="currentQuiz.explain"></p>
                        </div>
                        <button type="button" @click="nextQuiz()"
                                class="min-h-11 w-full shrink-0 bg-red-800 px-5 py-2 text-xs font-semibold text-white hover:bg-red-900 sm:w-auto">
                            <span x-text="quizIndex + 1 >= quizQuestions.length ? 'Lihat Hasil →' : 'Soal Berikutnya →'"></span>
                        </button>
                    </div>
                </div>
            </template>
        </div>

        <!-- FASE 3: HASIL -->
        <div x-show="quizPhase === 'result'" x-cloak class="min-w-0 border border-stone-300 bg-white p-4 sm:p-8">
            <div class="border-b border-stone-200 pb-5 text-center">
                <p class="text-xs font-bold uppercase tracking-wider text-stone-500">Kuis Selesai</p>
                <div class="mt-2 font-serif text-4xl font-extrabold tabular-nums text-stone-900">
                    <span class="text-red-800" x-text="quizScore"></span> / <span x-text="quizQuestions.length"></span>
                </div>
                <p class="mt-1 text-sm text-stone-600">
                    Akurasi: <strong class="tabular-nums text-stone-900" x-text="quizQuestions.length ? Math.round((quizScore / quizQuestions.length) * 100) + '%' : '0%'"></strong>
                </p>
                <div class="mt-5 flex flex-col gap-2.5 sm:flex-row sm:justify-center">
                    <button type="button" @click="startQuiz()" class="min-h-11 bg-red-800 px-5 py-2 text-sm font-semibold text-white hover:bg-red-900">Ulangi Latihan</button>
                    <button type="button" @click="quizPhase = 'setup'" class="min-h-11 border border-stone-300 bg-[#fbf9f4] px-5 py-2 text-sm font-semibold text-stone-800">Ubah Pengaturan</button>
                </div>
            </div>

            <div x-show="quizMistakes.length > 0" class="mt-5">
                <h3 class="text-xs font-bold uppercase tracking-wider text-stone-500">Evaluasi Jawaban Salah (<span x-text="quizMistakes.length"></span>)</h3>
                <ul class="mt-2 divide-y divide-stone-200 border-y border-stone-300 text-sm">
                    <template x-for="(m, mIdx) in quizMistakes" :key="mIdx">
                        <li class="min-w-0 py-3">
                            <p class="font-jp font-bold wrap-anywhere text-stone-900" x-text="m.prompt"></p>
                            <div class="mt-1 flex flex-wrap gap-x-4 gap-y-1 text-xs">
                                <span class="text-red-800">Jawabanmu: <span class="font-jp line-through" x-text="m.chosen"></span></span>
                                <span class="text-emerald-800">Benar: <strong class="font-jp" x-text="m.answer"></strong></span>
                            </div>
                        </li>
                    </template>
                </ul>
            </div>
        </div>
    </section>
</div>

<script>
function kosoadoApp(data) {
    return {
        rules: data.kosoado_rule || [],
        rows: data.kosoado_rows || [],
        positions: data.positions || [],
        directions: data.directions || [],
        quizBank: data.quiz || [],
        activeTab: 'kosoado',

        quizPhase: 'setup',
        quizScope: 'all',
        quizLimit: 10,
        quizQuestions: [],
        quizIndex: 0,
        quizScore: 0,
        quizSelected: null,
        quizMistakes: [],

        get quizPool() {
            if (this.quizScope === 'all') return this.quizBank;
            return this.quizBank.filter(q => q.group === this.quizScope);
        },

        get currentQuiz() {
            return this.quizQuestions[this.quizIndex] || null;
        },

        shuffle(arr) {
            const copy = [...arr];
            for (let i = copy.length - 1; i > 0; i--) {
                const j = Math.floor(Math.random() * (i + 1));
                [copy[i], copy[j]] = [copy[j], copy[i]];
            }
            return copy;
        },

        startQuiz() {
            const pool = this.shuffle(this.quizPool);
            if (pool.length === 0) return;
            const count = this.quizLimit === 0 ? pool.length : Math.min(this.quizLimit, pool.length);
            this.quizQuestions = pool.slice(0, count).map(q => {
                const opts = this.shuffle(q.options);
                return { ...q, options: opts, correctIndex: opts.indexOf(q.answer) };
            });
            this.quizIndex = 0;
            this.quizScore = 0;
            this.quizSelected = null;
            this.quizMistakes = [];
            this.quizPhase = 'playing';
        },

        answerQuiz(idx) {
            if (this.quizSelected !== null || !this.currentQuiz) return;
            this.quizSelected = idx;
            if (idx === this.currentQuiz.correctIndex) {
                this.quizScore++;
            } else {
                this.quizMistakes.push({
                    prompt: this.currentQuiz.prompt,
                    chosen: this.currentQuiz.options[idx],
                    answer: this.currentQuiz.answer,
                });
            }
        },

        nextQuiz() {
            if (this.quizIndex + 1 >= this.quizQuestions.length) {
                this.quizPhase = 'result';
                return;
            }
            this.quizIndex++;
            this.quizSelected = null;
        },

        quizOptionClass(idx) {
            if (this.quizSelected === null) {
                return 'border-stone-300 bg-[#fbf9f4] text-stone-900 hover:border-red-800 hover:bg-white';
            }
            if (idx === this.currentQuiz.correctIndex) {
                return 'border-emerald-700 bg-emerald-50 text-emerald-900';
            }
            if (idx === this.quizSelected) {
                return 'border-red-800 bg-red-50 text-red-900';
            }
            return 'border-stone-200 bg-stone-50 text-stone-400';
        }
    };
}
</script>
@endsection
