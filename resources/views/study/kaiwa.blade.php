@extends('layouts.app')

@section('title', 'Percakapan Harian (Kaiwa & Aizuchi) — JFT-Basic')

@section('content')
<div class="mx-auto max-w-6xl px-4 py-6 sm:px-6 sm:py-10 lg:px-8"
     x-data="kaiwaApp({{ \Illuminate\Support\Js::from($kaiwaData) }})">

    <!-- Header -->
    <div class="border-b border-stone-300 pb-6">
        <div class="flex items-center gap-2 text-xs font-semibold text-stone-500">
            <a href="{{ route('home') }}" class="hover:text-red-800 hover:underline">Beranda</a>
            <span>/</span>
            <span class="text-red-800">Kaiwa</span>
        </div>
        <div class="mt-2 flex flex-col gap-3 md:flex-row md:items-end md:justify-between">
            <div>
                <h1 class="text-2xl font-extrabold text-stone-900 sm:text-3xl">Percakapan Harian (Kaiwa &amp; Aizuchi)</h1>
                <p class="mt-1 max-w-2xl text-sm text-stone-600">
                    Ungkapan dan respons alami sehari-hari untuk persiapan Section 2 (Kaiwa to Hyougen) JFT-Basic.
                </p>
            </div>
            <div class="text-xs font-medium tabular-nums text-stone-500">
                <span x-text="situations.length"></span> situasi · <span x-text="quizBank.length"></span> soal respons
            </div>
        </div>

        <!-- Tabs -->
        <div class="mt-5 -mb-6 flex flex-wrap gap-x-6 gap-y-1" role="tablist" aria-label="Mode belajar kaiwa">
            <button type="button" role="tab"
                    @click="activeTab = 'list'"
                    :aria-selected="activeTab === 'list'"
                    :class="activeTab === 'list' ? 'border-red-800 text-stone-900' : 'border-transparent text-stone-500 hover:text-stone-900'"
                    class="min-h-11 border-b-2 px-1 text-sm font-semibold transition">
                Ungkapan per Situasi
            </button>
            <button type="button" role="tab"
                    @click="activeTab = 'quiz'"
                    :aria-selected="activeTab === 'quiz'"
                    :class="activeTab === 'quiz' ? 'border-red-800 text-stone-900' : 'border-transparent text-stone-500 hover:text-stone-900'"
                    class="min-h-11 border-b-2 px-1 text-sm font-semibold transition">
                Kuis Respons Kaiwa
            </button>
        </div>
    </div>

    <!-- TAB 1: UNGKAPAN PER SITUASI -->
    <section x-show="activeTab === 'list'" class="mt-6">
        <div class="grid min-w-0 gap-5 lg:grid-cols-[260px_1fr] lg:items-start lg:gap-6">
            <!-- Pemilih Situasi di HP -->
            <div class="min-w-0 border border-stone-300 bg-[#fbf9f4] p-3 lg:hidden">
                <label for="mobile-kaiwa-select" class="block text-xs font-bold uppercase tracking-wider text-stone-500">
                    Pilih Situasi (<span x-text="(currentSitIndex + 1) + '/' + situations.length"></span>)
                </label>
                <div class="mt-2 flex min-w-0 items-stretch gap-2">
                    <button type="button" @click="moveSit(-1)" :disabled="currentSitIndex <= 0"
                            aria-label="Situasi sebelumnya"
                            class="inline-flex min-h-11 w-10 shrink-0 items-center justify-center border border-stone-300 bg-white text-base font-bold text-stone-800 disabled:opacity-35">
                        &larr;
                    </button>
                    <select id="mobile-kaiwa-select" :value="selectedSlug" @change="selectedSlug = $event.target.value"
                            class="min-h-11 w-full min-w-0 max-w-full flex-1 truncate border border-stone-300 bg-white px-2.5 py-2 text-sm font-semibold text-stone-900 focus:border-red-800 focus:outline-none">
                        <template x-for="(s, idx) in situations" :key="s.slug">
                            <option :value="s.slug" x-text="String(idx + 1).padStart(2, '0') + '. ' + s.title"></option>
                        </template>
                    </select>
                    <button type="button" @click="moveSit(1)" :disabled="currentSitIndex >= situations.length - 1"
                            aria-label="Situasi berikutnya"
                            class="inline-flex min-h-11 w-10 shrink-0 items-center justify-center border border-stone-300 bg-white text-base font-bold text-stone-800 disabled:opacity-35">
                        &rarr;
                    </button>
                </div>
            </div>

            <!-- Sidebar Situasi di Laptop -->
            <aside class="hidden border border-stone-300 bg-[#fbf9f4] lg:block">
                <div class="border-b border-stone-300 px-4 py-2.5 text-xs font-bold uppercase tracking-wider text-stone-500">
                    Pilih Situasi
                </div>
                <nav class="divide-y divide-stone-200" aria-label="Daftar situasi percakapan">
                    <template x-for="(s, idx) in situations" :key="s.slug">
                        <button type="button" @click="selectedSlug = s.slug"
                                :aria-current="selectedSlug === s.slug ? 'true' : 'false'"
                                :class="selectedSlug === s.slug ? 'bg-stone-900 text-white' : 'text-stone-700 hover:bg-stone-200/60 hover:text-stone-900'"
                                class="flex w-full items-baseline gap-2.5 px-4 py-2.5 text-left text-sm transition">
                            <span class="w-5 shrink-0 text-xs tabular-nums opacity-60" x-text="String(idx + 1).padStart(2, '0')"></span>
                            <span class="min-w-0 flex-1 font-semibold" x-text="s.title"></span>
                        </button>
                    </template>
                </nav>
            </aside>

            <!-- Detail Situasi -->
            <div x-show="currentSituation" class="min-w-0">
                <div class="min-w-0 border border-stone-300 bg-white p-4 sm:p-6">
                    <div class="border-b border-stone-200 pb-4">
                        <h2 class="font-serif text-xl font-extrabold text-stone-900 sm:text-2xl" x-text="currentSituation.title"></h2>
                        <p class="mt-1 text-sm text-stone-600" x-text="currentSituation.description"></p>
                    </div>

                    <ul class="mt-4 divide-y divide-stone-200">
                        <template x-for="(ex, eIdx) in currentSituation.expressions" :key="currentSituation.slug + '-' + eIdx">
                            <li class="min-w-0 py-4 first:pt-2">
                                <div class="flex items-start justify-between gap-2">
                                    <div class="min-w-0 font-jp text-base font-extrabold wrap-anywhere text-stone-900 sm:text-lg" x-text="ex.jp"></div>
                                    <button type="button" @click="speakJp(ex.jp)"
                                            aria-label="Dengarkan ungkapan"
                                            class="inline-flex h-8 w-8 shrink-0 items-center justify-center border border-stone-300 bg-[#fbf9f4] text-stone-600 transition hover:border-red-800 hover:text-red-800">
                                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M11 5L6 9H2v6h4l5 4V5zm4.54 3.46a5 5 0 010 7.07" />
                                        </svg>
                                    </button>
                                </div>
                                <p class="mt-1 text-sm text-stone-700" x-text="ex.meaning"></p>
                                <div x-show="ex.reply && ex.reply !== '—'"
                                     class="mt-2 flex items-center justify-between gap-2 border-l-2 border-red-800 bg-[#f6f2ea] px-3 py-1.5 text-xs">
                                    <div class="min-w-0">
                                        <span class="font-semibold text-stone-500">Balasan umum:</span>
                                        <span class="ml-1 font-jp font-semibold wrap-anywhere text-stone-900" x-text="ex.reply"></span>
                                    </div>
                                    <button type="button"
                                            x-show="!ex.reply.startsWith('（')"
                                            @click="speakJp(ex.reply)"
                                            aria-label="Dengarkan balasan"
                                            class="inline-flex h-6 w-6 shrink-0 items-center justify-center border border-stone-300 bg-white text-stone-500 hover:border-red-800 hover:text-red-800">
                                        <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M11 5L6 9H2v6h4l5 4V5zm4.54 3.46a5 5 0 010 7.07" />
                                        </svg>
                                    </button>
                                </div>
                            </li>
                        </template>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- TAB 2: KUIS RESPONS KAIWA -->
    <section x-show="activeTab === 'quiz'" x-cloak class="mx-auto mt-6 max-w-3xl">
        <!-- FASE 1: PENGATURAN -->
        <div x-show="quizPhase === 'setup'" class="min-w-0 border border-stone-300 bg-white p-4 sm:p-6">
            <div class="flex flex-col gap-3 border-b border-stone-200 pb-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="font-serif text-xl font-extrabold text-stone-900">Atur Kuis Respons Kaiwa</h2>
                    <p class="mt-0.5 text-xs text-stone-600">Pilih situasi percakapan yang ingin dilatih dan jumlah soalnya.</p>
                </div>
                <div class="flex flex-wrap gap-1.5">
                    <button type="button" @click="selectedQuizSituations = situations.map(s => s.slug)"
                            class="min-h-9 border border-stone-300 bg-[#fbf9f4] px-2.5 py-1 text-xs font-semibold text-stone-800 hover:border-stone-500">
                        Pilih Semua
                    </button>
                    <button type="button" @click="selectedQuizSituations = []"
                            class="min-h-9 border border-stone-300 bg-white px-2.5 py-1 text-xs font-semibold text-stone-500 hover:text-stone-900">
                        Kosongkan
                    </button>
                </div>
            </div>

            <div class="mt-5">
                <span class="block text-xs font-bold uppercase tracking-wider text-stone-500">Pilih Situasi</span>
                <div class="mt-2 grid grid-cols-1 gap-1.5 min-[420px]:grid-cols-2 sm:grid-cols-3">
                    <template x-for="s in situations" :key="'qs-' + s.slug">
                        <button type="button" @click="toggleQuizSituation(s.slug)"
                                :aria-pressed="selectedQuizSituations.includes(s.slug)"
                                :class="selectedQuizSituations.includes(s.slug) ? 'border-stone-900 bg-stone-900 text-white' : 'border-stone-300 bg-[#fbf9f4] text-stone-700 hover:border-stone-500'"
                                class="min-h-10 min-w-0 border px-3 py-2 text-left text-xs font-semibold wrap-anywhere transition"
                                x-text="s.title"></button>
                    </template>
                </div>
            </div>

            <div class="mt-5 border-t border-stone-200 pt-4">
                <div class="flex flex-wrap items-baseline justify-between gap-2">
                    <span class="text-xs font-bold uppercase tracking-wider text-stone-500">Jumlah Soal</span>
                    <span class="text-xs tabular-nums text-stone-600">
                        Bank soal: <strong class="text-stone-900" x-text="quizPool.length"></strong> soal
                    </span>
                </div>
                <div class="mt-2 grid grid-cols-3 gap-2 sm:flex sm:flex-wrap">
                    <template x-for="cnt in [5, 10, 15, 0]" :key="'kac-' + cnt">
                        <button type="button" @click="quizLimit = cnt"
                                :class="quizLimit === cnt ? 'border-red-800 bg-red-800 text-white' : 'border-stone-300 bg-white text-stone-700 hover:bg-stone-100'"
                                class="min-h-10 border px-3.5 py-2 text-xs font-semibold tabular-nums transition"
                                x-text="cnt === 0 ? 'Semua' : (cnt + ' Soal')"></button>
                    </template>
                </div>
            </div>

            <div class="mt-6 flex flex-col gap-3 border-t border-stone-200 pt-4 sm:flex-row sm:items-center sm:justify-between">
                <p x-show="quizPool.length === 0" class="text-xs font-semibold text-red-800">Pilih minimal satu situasi di atas.</p>
                <p x-show="quizPool.length > 0" class="text-xs text-stone-600">
                    Akan mengerjakan <strong class="text-stone-900" x-text="quizLimit === 0 ? quizPool.length : Math.min(quizLimit, quizPool.length)"></strong> soal acak.
                </p>
                <button type="button" @click="startQuiz()" :disabled="quizPool.length === 0"
                        class="min-h-11 w-full bg-red-800 px-6 py-2.5 text-sm font-semibold text-white transition hover:bg-red-900 disabled:opacity-40 sm:w-auto">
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
                        class="min-h-9 border border-stone-300 bg-[#fbf9f4] px-3 py-1 text-xs font-semibold text-stone-700 hover:text-stone-900">
                    Ubah Pengaturan
                </button>
            </div>

            <div class="mt-3 h-1.5 w-full bg-stone-200">
                <div class="h-full bg-red-800 transition-all duration-200"
                     :style="'width: ' + (quizQuestions.length ? (((quizIndex + 1) / quizQuestions.length) * 100) : 0) + '%'"></div>
            </div>

            <template x-if="currentQuiz">
                <div class="mt-5 min-w-0">
                    <p class="text-xs font-semibold uppercase tracking-wider text-stone-500">Pilih Respons Paling Alami</p>
                    <p class="mt-1.5 text-sm text-stone-600" x-text="currentQuiz.context"></p>
                    <div class="mt-3 flex items-center justify-between gap-2 border-l-2 border-red-800 bg-[#f6f2ea] px-3.5 py-2.5">
                        <span class="min-w-0 font-jp text-base font-bold wrap-anywhere text-stone-900" x-text="currentQuiz.lineA"></span>
                        <button type="button"
                                x-show="currentQuiz.lineA.startsWith('A:')"
                                @click="speakJp(currentQuiz.lineA.replace(/^A:\s*/, ''))"
                                aria-label="Dengarkan dialog A"
                                class="inline-flex h-8 w-8 shrink-0 items-center justify-center border border-stone-300 bg-white text-stone-600 hover:border-red-800 hover:text-red-800">
                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M11 5L6 9H2v6h4l5 4V5zm4.54 3.46a5 5 0 010 7.07" />
                            </svg>
                        </button>
                    </div>

                    <div class="mt-5 grid grid-cols-1 gap-2.5">
                        <template x-for="(opt, idx) in currentQuiz.options" :key="quizIndex + '-' + idx">
                            <button type="button" @click="answerQuiz(idx)" :disabled="quizSelected !== null"
                                    :class="quizOptionClass(idx)"
                                    class="min-h-12 min-w-0 border px-4 py-3 text-left font-jp text-sm font-semibold wrap-anywhere transition">
                                <span x-text="opt"></span>
                            </button>
                        </template>
                    </div>

                    <div x-show="quizSelected !== null" x-cloak class="mt-5 flex flex-col gap-3 border-t border-stone-200 pt-4 sm:flex-row sm:items-center sm:justify-between">
                        <div class="min-w-0 space-y-1 text-sm">
                            <div class="flex items-center gap-2">
                                <p class="font-semibold"
                                   :class="quizSelected === currentQuiz.correctIndex ? 'text-emerald-800' : 'text-red-800'"
                                   x-text="quizSelected === currentQuiz.correctIndex ? 'Benar!' : 'Kurang tepat.'"></p>
                                <button type="button" @click="speakJp(currentQuiz.answer)"
                                        aria-label="Dengarkan jawaban benar"
                                        class="inline-flex h-7 w-7 items-center justify-center border border-stone-300 bg-[#fbf9f4] text-stone-600 hover:border-red-800 hover:text-red-800">
                                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 5L6 9H2v6h4l5 4V5zm4.54 3.46a5 5 0 010 7.07" />
                                    </svg>
                                </button>
                            </div>
                            <p class="text-xs leading-relaxed text-stone-600" x-text="currentQuiz.explain"></p>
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
                <p class="text-xs font-bold uppercase tracking-wider text-stone-500">Kuis Kaiwa Selesai</p>
                <div class="mt-2 font-serif text-4xl font-extrabold tabular-nums text-stone-900">
                    <span class="text-red-800" x-text="quizScore"></span> / <span x-text="quizQuestions.length"></span>
                </div>
                <p class="mt-1 text-sm text-stone-600">
                    Akurasi: <strong class="tabular-nums text-stone-900" x-text="quizQuestions.length ? Math.round((quizScore / quizQuestions.length) * 100) + '%' : '0%'"></strong>
                </p>
                <div class="mt-5 flex flex-col gap-2.5 sm:flex-row sm:justify-center">
                    <button type="button" @click="startQuiz()"
                            class="min-h-11 bg-red-800 px-5 py-2 text-sm font-semibold text-white hover:bg-red-900">
                        Ulangi Latihan (Soal Acak Baru)
                    </button>
                    <button type="button" @click="quizPhase = 'setup'"
                            class="min-h-11 border border-stone-300 bg-[#fbf9f4] px-5 py-2 text-sm font-semibold text-stone-800 hover:bg-stone-100">
                        Ubah Pengaturan
                    </button>
                </div>
            </div>

            <div x-show="quizMistakes.length > 0" class="mt-5">
                <h3 class="text-xs font-bold uppercase tracking-wider text-stone-500">
                    Evaluasi Jawaban Salah (<span x-text="quizMistakes.length"></span>)
                </h3>
                <ul class="mt-2 divide-y divide-stone-200 border-y border-stone-300 text-sm">
                    <template x-for="(m, mIdx) in quizMistakes" :key="mIdx">
                        <li class="min-w-0 py-3">
                            <p class="text-xs font-semibold text-stone-600" x-text="m.context"></p>
                            <div class="mt-1 flex flex-wrap gap-x-4 gap-y-1 text-xs">
                                <span class="text-red-800">Jawabanmu: <span class="font-jp line-through" x-text="m.chosen"></span></span>
                                <span class="text-emerald-800">Benar: <strong class="font-jp" x-text="m.answer"></strong></span>
                            </div>
                        </li>
                    </template>
                </ul>
            </div>

            <p x-show="quizMistakes.length === 0" class="mt-5 text-center text-sm font-semibold text-emerald-800">
                Sempurna! Semua respons benar.
            </p>
        </div>
    </section>
</div>

<script>
function kaiwaApp(data) {
    const allSlugs = (data.situations || []).map(s => s.slug);

    return {
        situations: data.situations || [],
        quizBank: data.quiz || [],
        activeTab: 'list',
        selectedSlug: allSlugs[0] || '',

        // Quiz state
        quizPhase: 'setup',
        selectedQuizSituations: [...allSlugs],
        quizLimit: 10,
        quizQuestions: [],
        quizIndex: 0,
        quizScore: 0,
        quizSelected: null,
        quizMistakes: [],

        get currentSitIndex() {
            return this.situations.findIndex(s => s.slug === this.selectedSlug);
        },

        get currentSituation() {
            return this.situations.find(s => s.slug === this.selectedSlug) || this.situations[0] || null;
        },

        get quizPool() {
            return this.quizBank.filter(q => this.selectedQuizSituations.includes(q.situation));
        },

        get currentQuiz() {
            return this.quizQuestions[this.quizIndex] || null;
        },

        moveSit(delta) {
            const next = this.currentSitIndex + delta;
            if (next >= 0 && next < this.situations.length) {
                this.selectedSlug = this.situations[next].slug;
            }
        },

        toggleQuizSituation(slug) {
            if (this.selectedQuizSituations.includes(slug)) {
                this.selectedQuizSituations = this.selectedQuizSituations.filter(x => x !== slug);
            } else {
                this.selectedQuizSituations = [...this.selectedQuizSituations, slug];
            }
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
                return {
                    ...q,
                    options: opts,
                    correctIndex: opts.indexOf(q.answer),
                };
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
                    context: this.currentQuiz.context,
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
