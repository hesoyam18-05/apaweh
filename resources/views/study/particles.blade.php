@extends('layouts.app')

@section('title', 'Partikel Bahasa Jepang (助詞) — JFT-Basic')

@section('content')
<div class="mx-auto max-w-6xl px-4 py-6 sm:px-6 sm:py-10 lg:px-8"
     x-data="particlesApp({{ \Illuminate\Support\Js::from($particlesData) }})">

    <!-- Header -->
    <div class="border-b border-stone-300 pb-6">
        <div class="flex items-center gap-2 text-xs font-semibold text-stone-500">
            <a href="{{ route('home') }}" class="hover:text-red-800 hover:underline">Beranda</a>
            <span>/</span>
            <a href="{{ route('study.bunpou') }}" class="hover:text-red-800 hover:underline">Bunpou</a>
            <span>/</span>
            <span class="text-red-800">Partikel</span>
        </div>
        <div class="mt-2 flex flex-col gap-3 md:flex-row md:items-end md:justify-between">
            <div>
                <h1 class="text-2xl font-extrabold text-stone-900 sm:text-3xl">Partikel Bahasa Jepang (助詞)</h1>
                <p class="mt-1 max-w-2xl text-sm text-stone-600">
                    Fungsi 12 partikel inti JFT-Basic, perbandingan pasangan yang sering tertukar, dan kuis melengkapi kalimat rumpang.
                </p>
            </div>
            <div class="text-xs font-medium tabular-nums text-stone-500">
                <span x-text="particles.length"></span> partikel · <span x-text="quizBank.length"></span> soal isian
            </div>
        </div>

        <!-- Main Tabs -->
        <div class="mt-5 -mb-6 grid grid-cols-3 gap-1 sm:flex sm:flex-wrap sm:gap-x-6 sm:gap-y-1" role="tablist" aria-label="Menu belajar partikel">
            <button type="button" role="tab"
                    @click="activeTab = 'list'"
                    :aria-selected="activeTab === 'list'"
                    :class="activeTab === 'list' ? 'border-red-800 text-stone-900' : 'border-transparent text-stone-500 hover:text-stone-900'"
                    class="min-h-11 border-b-2 px-1 text-center text-xs font-semibold transition sm:text-left sm:text-sm">
                Daftar Partikel
            </button>
            <button type="button" role="tab"
                    @click="activeTab = 'compare'"
                    :aria-selected="activeTab === 'compare'"
                    :class="activeTab === 'compare' ? 'border-red-800 text-stone-900' : 'border-transparent text-stone-500 hover:text-stone-900'"
                    class="min-h-11 border-b-2 px-1 text-center text-xs font-semibold transition sm:text-left sm:text-sm">
                <span class="sm:hidden">Beda Partikel</span>
                <span class="hidden sm:inline">Perbandingan (Sering Tertukar)</span>
            </button>
            <button type="button" role="tab"
                    @click="activeTab = 'quiz'"
                    :aria-selected="activeTab === 'quiz'"
                    :class="activeTab === 'quiz' ? 'border-red-800 text-stone-900' : 'border-transparent text-stone-500 hover:text-stone-900'"
                    class="min-h-11 border-b-2 px-1 text-center text-xs font-semibold transition sm:text-left sm:text-sm">
                Kuis Isian
            </button>
        </div>
    </div>

    <!-- TAB 1: DAFTAR PARTIKEL -->
    <section x-show="activeTab === 'list'" class="mt-6 grid grid-cols-1 gap-4 lg:grid-cols-2 lg:gap-5">
        <template x-for="p in particles" :key="p.id">
            <article class="flex min-w-0 flex-col justify-between border border-stone-300 bg-white p-4 sm:p-5">
                <div class="min-w-0">
                    <div class="flex items-start gap-3.5">
                        <div class="flex h-12 w-12 shrink-0 items-center justify-center border-2 border-red-800 bg-[#fbf9f4] font-jp text-2xl font-extrabold text-red-800"
                             x-text="p.particle"></div>
                        <div class="min-w-0 flex-1">
                            <div class="flex items-baseline gap-2">
                                <h2 class="font-serif text-lg font-extrabold text-stone-900" x-text="'Partikel ' + p.particle"></h2>
                                <span class="text-xs font-semibold text-stone-500" x-text="'dibaca: ' + p.reading"></span>
                            </div>
                            <p class="mt-1 text-sm leading-relaxed text-stone-700" x-text="p.summary"></p>
                        </div>
                    </div>

                    <ul class="mt-3.5 list-disc space-y-1 pl-5 text-xs leading-relaxed text-stone-600">
                        <template x-for="(fn, fIdx) in p.functions" :key="p.id + '-fn-' + fIdx">
                            <li class="font-jp wrap-anywhere" x-text="fn"></li>
                        </template>
                    </ul>

                    <div class="mt-3 border-l-2 border-red-800 bg-[#f6f2ea] px-3 py-2 text-xs leading-relaxed text-stone-800"
                         x-text="p.tip"></div>
                </div>

                <div class="mt-4 space-y-2 border-t border-stone-200 pt-3.5">
                    <div class="text-[11px] font-bold uppercase tracking-wider text-stone-500">Contoh Kalimat</div>
                    <template x-for="(ex, eIdx) in p.examples" :key="p.id + '-ex-' + eIdx">
                        <div class="min-w-0 border border-stone-200 bg-[#fbf9f4] px-3 py-2">
                            <div class="flex items-start justify-between gap-2">
                                <div class="min-w-0 font-jp text-sm font-semibold wrap-anywhere text-stone-900" x-text="ex.jp"></div>
                                <button type="button" @click="speakJp(ex.jp)"
                                        aria-label="Dengarkan contoh kalimat"
                                        class="inline-flex h-7 w-7 shrink-0 items-center justify-center border border-stone-300 bg-white text-stone-600 transition hover:border-red-800 hover:text-red-800">
                                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 5L6 9H2v6h4l5 4V5zm4.54 3.46a5 5 0 010 7.07" />
                                    </svg>
                                </button>
                            </div>
                            <div class="mt-0.5 text-xs text-stone-600" x-text="ex.id"></div>
                        </div>
                    </template>
                </div>
            </article>
        </template>
    </section>

    <!-- TAB 2: PERBANDINGAN -->
    <section x-show="activeTab === 'compare'" x-cloak class="mt-6 space-y-4">
        <template x-for="(cmp, cIdx) in comparisons" :key="cIdx">
            <article class="min-w-0 border border-stone-300 bg-white p-4 sm:p-6">
                <h2 class="font-jp text-xl font-extrabold text-stone-900" x-text="cmp.pair"></h2>
                <p class="mt-1.5 text-sm leading-relaxed text-stone-600" x-text="cmp.summary"></p>

                <div class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-2">
                    <div class="min-w-0 border border-stone-200 bg-[#fbf9f4] p-3.5">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-xs font-bold uppercase tracking-wider text-red-800" x-text="cmp.left.label"></span>
                            <button type="button" @click="speakJp(cmp.left.jp)"
                                    aria-label="Dengarkan contoh kiri"
                                    class="inline-flex h-7 w-7 shrink-0 items-center justify-center border border-stone-300 bg-white text-stone-600 hover:border-red-800 hover:text-red-800">
                                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M11 5L6 9H2v6h4l5 4V5zm4.54 3.46a5 5 0 010 7.07" />
                                </svg>
                            </button>
                        </div>
                        <p class="mt-1.5 font-jp text-sm font-bold wrap-anywhere text-stone-900" x-text="cmp.left.jp"></p>
                        <p class="mt-1 text-xs text-stone-600" x-text="cmp.left.id"></p>
                    </div>
                    <div class="min-w-0 border border-stone-200 bg-[#fbf9f4] p-3.5">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-xs font-bold uppercase tracking-wider text-stone-800" x-text="cmp.right.label"></span>
                            <button type="button" @click="speakJp(cmp.right.jp)"
                                    aria-label="Dengarkan contoh kanan"
                                    class="inline-flex h-7 w-7 shrink-0 items-center justify-center border border-stone-300 bg-white text-stone-600 hover:border-red-800 hover:text-red-800">
                                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M11 5L6 9H2v6h4l5 4V5zm4.54 3.46a5 5 0 010 7.07" />
                                </svg>
                            </button>
                        </div>
                        <p class="mt-1.5 font-jp text-sm font-bold wrap-anywhere text-stone-900" x-text="cmp.right.jp"></p>
                        <p class="mt-1 text-xs text-stone-600" x-text="cmp.right.id"></p>
                    </div>
                </div>
            </article>
        </template>
    </section>

    <!-- TAB 3: KUIS ISIAN PARTIKEL -->
    <section x-show="activeTab === 'quiz'" x-cloak class="mx-auto mt-6 max-w-3xl">
        <!-- FASE 1: PENGATURAN -->
        <div x-show="quizPhase === 'setup'" class="min-w-0 border border-stone-300 bg-white p-4 sm:p-6">
            <div class="flex flex-col gap-3 border-b border-stone-200 pb-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="font-serif text-xl font-extrabold text-stone-900">Atur Kuis Isian Partikel</h2>
                    <p class="mt-0.5 text-xs text-stone-600">Pilih partikel yang ingin dilatih dan jumlah soalnya.</p>
                </div>
                <div class="flex flex-wrap gap-1.5">
                    <button type="button" @click="selectedQuizParticles = particles.map(p => p.id)"
                            class="min-h-9 border border-stone-300 bg-[#fbf9f4] px-2.5 py-1 text-xs font-semibold text-stone-800 hover:border-stone-500">
                        Pilih Semua
                    </button>
                    <button type="button" @click="selectedQuizParticles = []"
                            class="min-h-9 border border-stone-300 bg-white px-2.5 py-1 text-xs font-semibold text-stone-500 hover:text-stone-900">
                        Kosongkan
                    </button>
                </div>
            </div>

            <div class="mt-5">
                <span class="block text-xs font-bold uppercase tracking-wider text-stone-500">Pilih Partikel</span>
                <div class="mt-2 grid grid-cols-3 gap-1.5 min-[420px]:grid-cols-4 sm:grid-cols-6">
                    <template x-for="p in particles" :key="'qp-' + p.id">
                        <button type="button" @click="toggleQuizParticle(p.id)"
                                :aria-pressed="selectedQuizParticles.includes(p.id)"
                                :class="selectedQuizParticles.includes(p.id) ? 'border-stone-900 bg-stone-900 text-white' : 'border-stone-300 bg-[#fbf9f4] text-stone-700 hover:border-stone-500'"
                                class="min-h-10 border px-2 py-2 text-center font-jp text-sm font-bold transition"
                                x-text="p.particle"></button>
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
                    <template x-for="cnt in [5, 10, 15, 20, 0]" :key="'pqc-' + cnt">
                        <button type="button" @click="quizLimit = cnt"
                                :class="quizLimit === cnt ? 'border-red-800 bg-red-800 text-white' : 'border-stone-300 bg-white text-stone-700 hover:bg-stone-100'"
                                class="min-h-10 border px-3.5 py-2 text-xs font-semibold tabular-nums transition"
                                x-text="cnt === 0 ? 'Semua' : (cnt + ' Soal')"></button>
                    </template>
                </div>
            </div>

            <div class="mt-6 flex flex-col gap-3 border-t border-stone-200 pt-4 sm:flex-row sm:items-center sm:justify-between">
                <p x-show="quizPool.length === 0" class="text-xs font-semibold text-red-800">
                    Pilih minimal satu partikel di atas untuk memulai.
                </p>
                <p x-show="quizPool.length > 0" class="text-xs text-stone-600">
                    Akan mengerjakan <strong class="text-stone-900" x-text="quizLimit === 0 ? quizPool.length : Math.min(quizLimit, quizPool.length)"></strong> soal acak.
                </p>
                <button type="button" @click="startQuiz()" :disabled="quizPool.length === 0"
                        class="min-h-11 w-full bg-red-800 px-6 py-2.5 text-sm font-semibold text-white transition hover:bg-red-900 disabled:opacity-40 sm:w-auto">
                    Mulai Latihan &rarr;
                </button>
            </div>
        </div>

        <!-- FASE 2: MENGERJAKAN SOAL -->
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
                    <p class="text-xs font-semibold uppercase tracking-wider text-stone-500">Lengkapi Partikel yang Tepat</p>
                    <div class="mt-2 font-jp text-xl font-extrabold leading-relaxed wrap-anywhere text-stone-900 sm:text-2xl"
                         x-text="quizSelected !== null ? currentQuiz.sentence.replace('（　）', currentQuiz.answer) : currentQuiz.sentence"></div>
                    <p class="mt-1.5 text-sm text-stone-600" x-text="currentQuiz.translation"></p>

                    <div class="mt-6 grid grid-cols-2 gap-2.5">
                        <template x-for="(opt, idx) in currentQuiz.options" :key="quizIndex + '-' + idx">
                            <button type="button" @click="answerQuiz(idx)" :disabled="quizSelected !== null"
                                    :class="quizOptionClass(idx)"
                                    class="min-h-12 min-w-0 border px-4 py-3 text-center font-jp text-base font-bold transition">
                                <span x-text="opt"></span>
                            </button>
                        </template>
                    </div>

                    <div x-show="quizSelected !== null" x-cloak class="mt-5 flex flex-col gap-3 border-t border-stone-200 pt-4 sm:flex-row sm:items-center sm:justify-between">
                        <div class="min-w-0 space-y-1 text-sm">
                            <div class="flex items-center gap-2">
                                <p class="font-semibold"
                                   :class="quizSelected === currentQuiz.correctIndex ? 'text-emerald-800' : 'text-red-800'">
                                    <span x-show="quizSelected === currentQuiz.correctIndex">Benar!</span>
                                    <span x-show="quizSelected !== currentQuiz.correctIndex">
                                        Jawaban benar: <span class="font-jp underline" x-text="currentQuiz.answer"></span>
                                    </span>
                                </p>
                                <button type="button" @click="speakJp(currentQuiz.sentence.replace('（　）', currentQuiz.answer))"
                                        aria-label="Dengarkan kalimat lengkap"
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
                <p class="text-xs font-bold uppercase tracking-wider text-stone-500">Kuis Partikel Selesai</p>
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
                            <p class="font-jp font-bold wrap-anywhere text-stone-900" x-text="m.sentence"></p>
                            <div class="mt-1 flex flex-wrap gap-x-4 gap-y-1 text-xs">
                                <span class="text-red-800">Jawabanmu: <span class="font-jp line-through" x-text="m.chosen"></span></span>
                                <span class="text-emerald-800">Benar: <strong class="font-jp" x-text="m.answer"></strong></span>
                            </div>
                            <p class="mt-1 text-xs text-stone-600" x-text="m.explain"></p>
                        </li>
                    </template>
                </ul>
            </div>

            <p x-show="quizMistakes.length === 0" class="mt-5 text-center text-sm font-semibold text-emerald-800">
                Sempurna! Semua jawaban benar tanpa kesalahan.
            </p>
        </div>
    </section>
</div>

<script>
function particlesApp(data) {
    const allIds = (data.particles || []).map(p => p.id);

    return {
        particles: data.particles || [],
        comparisons: data.comparisons || [],
        quizBank: data.quiz || [],
        activeTab: 'list',

        // Quiz state
        quizPhase: 'setup',
        selectedQuizParticles: [...allIds],
        quizLimit: 10,
        quizQuestions: [],
        quizIndex: 0,
        quizScore: 0,
        quizSelected: null,
        quizMistakes: [],

        get quizPool() {
            return this.quizBank.filter(q => this.selectedQuizParticles.includes(q.particle));
        },

        get currentQuiz() {
            return this.quizQuestions[this.quizIndex] || null;
        },

        toggleQuizParticle(id) {
            if (this.selectedQuizParticles.includes(id)) {
                this.selectedQuizParticles = this.selectedQuizParticles.filter(x => x !== id);
            } else {
                this.selectedQuizParticles = [...this.selectedQuizParticles, id];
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
                    sentence: this.currentQuiz.sentence,
                    chosen: this.currentQuiz.options[idx],
                    answer: this.currentQuiz.answer,
                    explain: this.currentQuiz.explain,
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
