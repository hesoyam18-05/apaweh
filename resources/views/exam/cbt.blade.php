@extends('layouts.cbt')

@section('title', 'JFT-Basic CBT Simulation')

@section('content')
<div class="h-full flex flex-col bg-slate-100"
     x-data="cbtExam(
        {{ \Illuminate\Support\Js::from($examId) }},
        {{ \Illuminate\Support\Js::from($sections) }},
        {{ \Illuminate\Support\Js::from($questions) }},
        {{ \Illuminate\Support\Js::from($initialAnswers) }},
        {{ \Illuminate\Support\Js::from($initialFlags) }},
        {{ (int) $remainingSeconds }},
        {{ \Illuminate\Support\Js::from(route('exam.progress')) }}
     )"
     @keydown.arrow-left.window="if (!confirmModalOpen) prevQuestion()"
     @keydown.arrow-right.window="if (!confirmModalOpen) nextQuestion()">

    <!-- TOP CBT HEADER (Prometric Style) -->
    <header class="shrink-0 bg-[#102a43] text-white border-b border-slate-700 shadow-sm">
        <div class="px-4 sm:px-6 h-14 flex items-center justify-between gap-4">
            <!-- Left: Section Title -->
            <div class="flex items-center gap-3 min-w-0">
                <span class="hidden sm:inline-flex items-center rounded bg-sky-500/20 border border-sky-400/30 px-2.5 py-0.5 text-[11px] font-bold tracking-wider uppercase text-sky-200 shrink-0">
                    {{ $metadata['package_name'] ?? 'JFT-Basic CBT' }}
                </span>
                <div class="truncate">
                    <div class="text-sm sm:text-base font-bold truncate" x-text="currentQuestion.section_title"></div>
                </div>
            </div>

            <!-- Center: Active Question Counter -->
            <div class="hidden md:flex items-center gap-2 rounded-lg bg-white/10 px-3.5 py-1.5 text-xs font-semibold">
                <span>Soal</span>
                <span class="text-sm font-extrabold text-amber-300" x-text="currentIndex + 1"></span>
                <span class="text-slate-300">/</span>
                <span x-text="questions.length"></span>
                <span class="mx-1 text-slate-400">•</span>
                <span class="text-sky-200" x-text="currentQuestion.subcategory_label"></span>
            </div>

            <!-- Right: Timer & Finish -->
            <div class="flex items-center gap-2.5 shrink-0">
                <!-- Font Size Toggle -->
                <div class="hidden sm:flex items-center rounded-lg bg-white/10 p-0.5 text-xs">
                    <button @click="largeText = false" type="button"
                            :class="!largeText ? 'bg-white text-slate-900 font-bold' : 'text-slate-200 hover:text-white'"
                            class="rounded px-2 py-1 transition">A</button>
                    <button @click="largeText = true" type="button"
                            :class="largeText ? 'bg-white text-slate-900 font-bold' : 'text-slate-200 hover:text-white'"
                            class="rounded px-2 py-1 text-sm transition">A+</button>
                </div>

                <!-- Countdown Timer -->
                <div :class="{
                        'bg-rose-600 border-rose-400 animate-pulse': secondsLeft <= 60,
                        'bg-amber-600 border-amber-400': secondsLeft > 60 && secondsLeft <= 300,
                        'bg-slate-800 border-slate-600': secondsLeft > 300
                     }"
                     class="flex items-center gap-2 rounded-lg border px-3 py-1.5 font-mono text-sm font-bold">
                    <svg class="h-4 w-4 text-sky-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span x-text="formattedTime"></span>
                </div>

                <!-- Mobile Sidebar Toggle -->
                <button @click="sidebarOpen = !sidebarOpen" type="button"
                        class="lg:hidden rounded-lg bg-white/10 px-2.5 py-1.5 text-xs font-semibold hover:bg-white/20">
                    Grid (<span x-text="answeredCount"></span>/<span x-text="questions.length"></span>)
                </button>

                <!-- Finish Exam -->
                <button @click="confirmModalOpen = true" type="button"
                        class="rounded-lg bg-rose-600 px-3.5 py-1.5 text-xs sm:text-sm font-bold text-white shadow hover:bg-rose-500 transition cursor-pointer">
                    Finish Exam
                </button>
            </div>
        </div>

        <!-- Section Jump Sub-bar -->
        <div class="bg-[#1b3a57] px-4 sm:px-6 py-1.5 flex items-center gap-2 overflow-x-auto text-xs border-t border-slate-700/70">
            <span class="text-slate-300 font-medium shrink-0">Bagian:</span>
            <template x-for="sec in sections" :key="sec.key">
                <button @click="jumpToSection(sec)" type="button"
                        :class="currentQuestion.section_key === sec.key ? 'bg-white text-[#102a43] font-bold' : 'bg-white/10 text-slate-200 hover:bg-white/20'"
                        class="rounded px-2.5 py-1 shrink-0 transition">
                    <span x-text="sec.short_title"></span>
                    <span class="ml-1 opacity-75" x-text="'(' + sec.start_number + '-' + sec.end_number + ')'"></span>
                </button>
            </template>
            <span class="ml-auto hidden sm:inline text-slate-300 text-[11px]" x-text="syncStatus"></span>
        </div>
    </header>

    <!-- MAIN BODY: Question Area + Question Navigator Sidebar -->
    <div class="flex-1 min-h-0 flex overflow-hidden relative">
        <!-- Question Workspace -->
        <main x-ref="questionScroll" class="min-w-0 flex-1 overflow-y-auto overscroll-contain p-4 sm:p-6 lg:p-8 [overflow-anchor:none]">
            <div class="mx-auto max-w-6xl">
                <!-- Question Header Meta -->
                <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
                    <div class="flex items-center gap-2.5">
                        <span class="inline-flex h-8 min-w-[2rem] items-center justify-center rounded-lg bg-[#102a43] px-2.5 text-sm font-bold text-white"
                              x-text="'Q' + currentQuestion.number"></span>
                        <span class="rounded-md bg-white border border-slate-200 px-2.5 py-1 text-xs font-semibold text-slate-700"
                              x-text="currentQuestion.subcategory_label"></span>
                        <span class="rounded-md bg-sky-50 border border-sky-200 px-2.5 py-1 text-xs font-bold text-sky-800"
                              x-text="currentQuestion.points + ' Poin'"></span>
                    </div>

                    <button @click="toggleFlag(currentQuestion.id)" type="button"
                            :class="isFlagged(currentQuestion.id) ? 'bg-amber-100 border-amber-400 text-amber-900' : 'bg-white border-slate-300 text-slate-600 hover:bg-slate-50'"
                            class="inline-flex items-center gap-1.5 rounded-lg border px-3 py-1.5 text-xs font-bold transition cursor-pointer">
                        <svg class="h-4 w-4" :class="isFlagged(currentQuestion.id) ? 'text-amber-600 fill-amber-500' : 'text-slate-400'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 21v-4m0 0V5a2 2 0 012-2h6.5l1 1H21l-3 6 3 6h-8.5l-1-1H5a2 2 0 00-2 2zm9-13.5V9" />
                        </svg>
                        <span x-text="isFlagged(currentQuestion.id) ? 'Ditandai Ragu-ragu' : 'Flag / Tandai'"></span>
                    </button>
                </div>

                <!-- Split-screen when passage or Dokkai image exists, single card otherwise -->
                <div :class="(currentQuestion.passage || (currentQuestion.section_key === 'dokkai' && currentQuestion.image)) ? 'grid grid-cols-1 lg:grid-cols-2 gap-6 items-start' : 'max-w-3xl mx-auto'">

                    <!-- Left Pane: Passage / Reading / Dialogue / Dokkai Image -->
                    <template x-if="currentQuestion.passage || (currentQuestion.section_key === 'dokkai' && currentQuestion.image)">
                        <section class="rounded-2xl border border-slate-300 bg-white shadow-sm overflow-hidden">
                            <div class="bg-slate-50 border-b border-slate-200 px-5 py-3 flex items-center justify-between">
                                <span class="text-xs font-bold uppercase tracking-wider text-slate-500">
                                    Teks Bacaan / Informasi
                                </span>
                                <span class="font-jp text-xs font-semibold text-slate-700" x-text="currentQuestion.passage_title || ''"></span>
                            </div>
                            <div x-ref="passageScroll" class="space-y-4 p-5 sm:p-6 lg:max-h-[60dvh] lg:overflow-y-auto">
                                <template x-if="currentQuestion.image && currentQuestion.section_key === 'dokkai'">
                                    <div class="rounded-xl border border-slate-200 bg-slate-50 p-2">
                                        <img :src="currentQuestion.image" alt="Gambar informasi bacaan" class="mx-auto max-h-80 w-auto rounded-lg object-contain">
                                    </div>
                                </template>
                                <div x-show="currentQuestion.passage"
                                     class="font-jp text-slate-900 leading-loose whitespace-pre-line"
                                     :class="largeText ? 'text-lg' : 'text-base'"
                                     x-html="currentQuestion.passage"></div>
                            </div>
                        </section>
                    </template>

                    <!-- Right Pane (or Main Card): Instruction, Question & Options -->
                    <section class="rounded-2xl border border-slate-300 bg-white p-5 sm:p-7 shadow-sm">
                        <!-- Instruction -->
                        <p class="text-xs sm:text-sm font-medium text-slate-500 font-jp pb-3 border-b border-slate-100"
                           x-html="currentQuestion.prompt_instruction"></p>

                        <!-- Choukai Audio Player (Strict Max 2x Play, No Seek/Rewind) -->
                        <template x-if="currentQuestion.audio">
                            <div class="mt-4 rounded-xl border border-sky-200 bg-sky-50/70 p-4">
                                <div class="flex flex-wrap items-center justify-between gap-3">
                                    <div class="flex items-center gap-3">
                                        <button type="button"
                                                @click="playQuestionAudio()"
                                                :disabled="audioPlaying || remainingAudioPlays(currentQuestion) <= 0"
                                                :class="audioPlaying
                                                    ? 'bg-slate-800 text-white cursor-wait'
                                                    : (remainingAudioPlays(currentQuestion) > 0
                                                        ? 'bg-[#102a43] text-white hover:bg-[#1b3a57] cursor-pointer'
                                                        : 'bg-slate-300 text-slate-500 cursor-not-allowed')"
                                                class="inline-flex items-center gap-2 rounded-lg px-4 py-2.5 text-xs sm:text-sm font-bold shadow-sm transition">
                                            <svg x-show="!audioPlaying && remainingAudioPlays(currentQuestion) > 0" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                            <svg x-show="audioPlaying" x-cloak class="h-4 w-4 animate-pulse" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.536 8.464a5 5 0 010 7.072m2.828-9.9a9 9 0 010 12.728M5.586 15H4a1 1 0 01-1-1v-4a1 1 0 011-1h1.586l4.707-4.707C10.923 3.663 12 4.109 12 5v14c0 .891-1.077 1.337-1.707.707L5.586 15z" />
                                            </svg>
                                            <span x-text="audioButtonText()"></span>
                                        </button>

                                        <div class="text-xs text-slate-700 tabular-nums">
                                            <div class="font-bold">
                                                Putaran:
                                                <span :class="remainingAudioPlays(currentQuestion) <= 0 ? 'text-rose-600' : 'text-[#102a43]'"
                                                      x-text="usedAudioPlays(currentQuestion) + ' / ' + (currentQuestion.max_plays || 2)"></span>
                                            </div>
                                            <div class="text-[11px] text-slate-500"
                                                 x-text="audioPlaying ? 'Audio sedang berjalan (tidak bisa di-rewind)' : (remainingAudioPlays(currentQuestion) > 0 ? 'Maksimal 2× putar' : 'Kuota putar 2× telah habis')"></div>
                                        </div>
                                    </div>

                                    <span class="font-mono text-xs font-bold text-slate-600 tabular-nums"
                                          x-text="formatAudioTime(audioCurrentTime) + ' / ' + formatAudioTime(audioDuration)"></span>
                                </div>

                                <div class="mt-3 h-2 w-full overflow-hidden rounded-full bg-slate-200">
                                    <div class="h-full bg-sky-600 transition-all duration-150"
                                         :style="'width: ' + audioProgressPct() + '%'"></div>
                                </div>
                                <p x-show="audioError" x-cloak class="mt-2 text-xs font-semibold text-rose-600" x-text="audioError"></p>
                            </div>
                        </template>

                        <!-- Question Image (for Moji-Goi / Kaiwa / Choukai visual questions) -->
                        <template x-if="currentQuestion.image && currentQuestion.section_key !== 'dokkai'">
                            <div class="mt-4 rounded-xl border border-slate-200 bg-slate-50 p-3">
                                <img :src="currentQuestion.image" alt="Gambar soal" class="mx-auto max-h-80 w-auto rounded-lg object-contain">
                            </div>
                        </template>

                        <!-- Question Stem -->
                        <div class="my-5 font-jp font-semibold text-slate-900 leading-relaxed whitespace-pre-line"
                             :class="largeText ? 'text-xl sm:text-2xl' : 'text-lg sm:text-xl'"
                             x-html="currentQuestion.question"></div>

                        <!-- Radio Options A, B, C, D (2-col grid when options are images) -->
                        <div :class="currentQuestion.options_are_images ? 'grid grid-cols-1 sm:grid-cols-2 gap-3 mt-6' : 'space-y-3 mt-6'">
                            <template x-for="(opt, idx) in currentQuestion.options" :key="idx">
                                <label :class="getAnswer(currentQuestion.id) === idx
                                            ? 'border-sky-600 bg-sky-50 ring-2 ring-sky-600/20'
                                            : 'border-slate-200 bg-white hover:border-slate-400 hover:bg-slate-50'"
                                       class="relative flex min-w-0 items-center gap-4 rounded-xl border-2 px-4 py-3.5 cursor-pointer transition focus-within:ring-2 focus-within:ring-sky-600/20">
                                    <input type="radio"
                                           :name="'q_' + currentQuestion.id"
                                           :value="idx"
                                           :checked="getAnswer(currentQuestion.id) === idx"
                                           @change="selectAnswer(currentQuestion.id, idx)"
                                           class="sr-only">
                                    <span :class="getAnswer(currentQuestion.id) === idx ? 'bg-sky-600 text-white border-sky-600' : 'bg-slate-100 text-slate-700 border-slate-300'"
                                          class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg border text-sm font-extrabold transition"
                                          x-text="optionLabels[idx]"></span>
                                    <span class="font-jp min-w-0 flex-1 break-words font-medium text-slate-900 [&_img]:block [&_img]:max-w-full"
                                          :class="largeText ? 'text-lg' : 'text-base'"
                                          x-html="opt"></span>
                                </label>
                            </template>
                        </div>

                        <div :class="{ invisible: getAnswer(currentQuestion.id) === null }" class="mt-4 text-right">
                            <button @click="clearAnswer(currentQuestion.id)" type="button"
                                    class="text-xs font-semibold text-slate-400 hover:text-rose-600 transition">
                                Hapus Pilihan Jawaban
                            </button>
                        </div>
                    </section>
                </div>
            </div>
        </main>

        <!-- RIGHT SIDEBAR: Question Navigator Grid -->
        <aside :class="sidebarOpen ? 'translate-x-0' : 'translate-x-full lg:translate-x-0'"
               class="fixed inset-y-0 right-0 z-30 w-80 bg-white border-l border-slate-300 flex flex-col transition-transform duration-200 lg:static lg:w-80 shrink-0">
            <div class="p-4 border-b border-slate-200 flex items-center justify-between bg-slate-50">
                <div>
                    <h2 class="text-sm font-bold text-slate-900">Question Navigator</h2>
                    <p class="text-[11px] text-slate-500">Klik nomor untuk lompat ke soal</p>
                </div>
                <button @click="sidebarOpen = false" type="button" class="lg:hidden text-slate-500 hover:text-slate-900 p-1">
                    ✕
                </button>
            </div>

            <!-- Legend -->
            <div class="px-4 py-3 border-b border-slate-200 grid grid-cols-2 gap-2 text-[11px] font-semibold bg-white">
                <div class="flex items-center gap-2 text-slate-700">
                    <span class="h-3.5 w-3.5 rounded bg-emerald-600 inline-block"></span>
                    Dijawab (<span x-text="answeredCount"></span>)
                </div>
                <div class="flex items-center gap-2 text-slate-700">
                    <span class="h-3.5 w-3.5 rounded border border-slate-300 bg-white inline-block"></span>
                    Belum (<span x-text="questions.length - answeredCount"></span>)
                </div>
                <div class="flex items-center gap-2 text-amber-800">
                    <span class="h-3.5 w-3.5 rounded border-2 border-amber-500 bg-amber-100 inline-block"></span>
                    Ragu-ragu (<span x-text="flaggedCount"></span>)
                </div>
                <div class="flex items-center gap-2 text-sky-800">
                    <span class="h-3.5 w-3.5 rounded ring-2 ring-sky-600 bg-sky-50 inline-block"></span>
                    Aktif (#<span x-text="currentIndex + 1"></span>)
                </div>
            </div>

            <!-- Grid grouped by section -->
            <div class="flex-1 overflow-y-auto p-4 space-y-5">
                <template x-for="sec in sections" :key="sec.key">
                    <div>
                        <div class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-2 flex items-center justify-between">
                            <span x-text="sec.short_title"></span>
                            <span x-text="sec.question_count + ' soal'"></span>
                        </div>
                        <div class="grid grid-cols-5 gap-2">
                            <template x-for="q in questionsBySection(sec.key)" :key="q.id">
                                <button @click="goToIndex(q.number - 1)" type="button"
                                        :class="navBoxClass(q)"
                                        class="relative h-10 rounded-lg text-xs font-bold transition flex items-center justify-center cursor-pointer">
                                    <span x-text="q.number"></span>
                                    <span x-show="isFlagged(q.id)"
                                          class="absolute -top-1 -right-1 h-3 w-3 rounded-full bg-amber-500 border border-white"></span>
                                </button>
                            </template>
                        </div>
                    </div>
                </template>
            </div>
        </aside>
    </div>

    <!-- BOTTOM NAVIGATION BAR -->
    <footer class="shrink-0 bg-white border-t border-slate-300 px-4 sm:px-6 h-16 flex items-center justify-between gap-3">
        <button @click="prevQuestion()" type="button"
                :disabled="currentIndex === 0"
                :class="currentIndex === 0 ? 'opacity-40 cursor-not-allowed' : 'hover:bg-slate-100 cursor-pointer'"
                class="inline-flex items-center gap-2 rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-bold text-slate-700 transition">
            &larr; Previous
        </button>

        <button @click="toggleFlag(currentQuestion.id)" type="button"
                :class="isFlagged(currentQuestion.id) ? 'bg-amber-500 text-white border-amber-500' : 'bg-amber-50 text-amber-800 border-amber-300 hover:bg-amber-100'"
                class="inline-flex items-center gap-2 rounded-xl border px-4 py-2.5 text-sm font-bold transition cursor-pointer">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor">
                <path d="M4 3a1 1 0 011-1h8.5a1 1 0 01.7.29l.71.71H20a1 1 0 01.89 1.45L18.62 9l2.27 4.55A1 1 0 0120 15h-6.5a1 1 0 01-.7-.29l-.71-.71H5v7a1 1 0 11-2 0V3z"/>
            </svg>
            <span class="hidden sm:inline" x-text="isFlagged(currentQuestion.id) ? 'Hapus Flag' : 'Flag / Tandai Ragu-ragu'"></span>
            <span class="sm:hidden" x-text="isFlagged(currentQuestion.id) ? 'Flagged' : 'Flag'"></span>
        </button>

        <div class="flex items-center gap-2">
            <button x-show="currentIndex < questions.length - 1" @click="nextQuestion()" type="button"
                    class="inline-flex items-center gap-2 rounded-xl bg-[#102a43] px-5 py-2.5 text-sm font-bold text-white hover:bg-[#1b3a57] transition cursor-pointer">
                Next &rarr;
            </button>
            <button x-show="currentIndex === questions.length - 1" x-cloak @click="confirmModalOpen = true" type="button"
                    class="inline-flex items-center gap-2 rounded-xl bg-rose-600 px-5 py-2.5 text-sm font-bold text-white hover:bg-rose-700 transition cursor-pointer">
                Review & Finish
            </button>
        </div>
    </footer>

    <!-- SUBMIT CONFIRMATION MODAL -->
    <div x-show="confirmModalOpen" x-cloak
         class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4">
        <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-2xl border border-slate-200">
            <h3 class="text-lg font-extrabold text-slate-900">Selesaikan & Kirim Ujian?</h3>
            <p class="mt-1.5 text-sm text-slate-600">
                Pastikan Anda telah memeriksa kembali jawaban sebelum mengakhiri simulasi JFT-Basic.
            </p>

            <div class="mt-5 grid grid-cols-3 gap-3 text-center">
                <div class="rounded-xl bg-emerald-50 border border-emerald-200 p-3">
                    <div class="text-xl font-extrabold text-emerald-700" x-text="answeredCount"></div>
                    <div class="text-[11px] font-semibold text-emerald-800">Dijawab</div>
                </div>
                <div class="rounded-xl bg-stone-50 border border-stone-200 p-3">
                    <div class="text-xl font-extrabold text-slate-700" x-text="questions.length - answeredCount"></div>
                    <div class="text-[11px] font-semibold text-slate-600">Belum Dijawab</div>
                </div>
                <div class="rounded-xl bg-amber-50 border border-amber-200 p-3">
                    <div class="text-xl font-extrabold text-amber-700" x-text="flaggedCount"></div>
                    <div class="text-[11px] font-semibold text-amber-800">Ditandai Flag</div>
                </div>
            </div>

            <div class="mt-6 flex items-center justify-end gap-3">
                <button @click="confirmModalOpen = false" type="button"
                        class="rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50 cursor-pointer">
                    Kembali ke Soal
                </button>
                <button @click="submitExam()" type="button"
                        class="rounded-xl bg-rose-600 px-5 py-2.5 text-sm font-bold text-white hover:bg-rose-700 cursor-pointer">
                    Ya, Kirim Jawaban
                </button>
            </div>
        </div>
    </div>

    <!-- Hidden Submission Form -->
    <form x-ref="submitForm" action="{{ route('exam.submit') }}" method="POST" class="hidden">
        @csrf
        <input type="hidden" name="answers_json" :value="JSON.stringify(answers)">
    </form>
</div>

<script>
function cbtExam(examId, sections, questions, initialAnswers, initialFlags, initialSeconds, progressUrl) {
    const storageKey = 'jft_cbt_' + examId;

    return {
        examId: examId,
        sections: sections,
        questions: questions,
        optionLabels: ['A', 'B', 'C', 'D'],
        currentIndex: 0,
        answers: {},
        flags: [],
        secondsLeft: initialSeconds,
        largeText: false,
        sidebarOpen: false,
        confirmModalOpen: false,
        syncStatus: 'Auto-save aktif',
        timerHandle: null,
        syncTimer: null,
        submitted: false,
        audioPlays: {},
        audioEl: null,
        audioPlaying: false,
        audioCurrentTime: 0,
        audioDuration: 0,
        audioError: '',

        init() {
            let restored = null;
            try {
                const raw = localStorage.getItem(storageKey);
                if (raw) restored = JSON.parse(raw);
            } catch (e) {}

            if (restored && typeof restored === 'object') {
                this.answers = restored.answers || initialAnswers || {};
                this.flags = Array.isArray(restored.flags) ? restored.flags : (initialFlags || []);
                this.audioPlays = (restored.audioPlays && typeof restored.audioPlays === 'object') ? restored.audioPlays : {};
                if (typeof restored.currentIndex === 'number' && restored.currentIndex >= 0 && restored.currentIndex < this.questions.length) {
                    this.currentIndex = restored.currentIndex;
                }
            } else {
                this.answers = initialAnswers && !Array.isArray(initialAnswers) ? initialAnswers : {};
                this.flags = Array.isArray(initialFlags) ? initialFlags : [];
                this.audioPlays = {};
            }

            this.startTimer();
        },

        usedAudioPlays(q) {
            if (!q || !q.id) return 0;
            return Number(this.audioPlays[q.id] || 0);
        },

        remainingAudioPlays(q) {
            if (!q) return 0;
            const max = Number(q.max_plays || 2);
            return Math.max(0, max - this.usedAudioPlays(q));
        },

        audioButtonText() {
            if (this.audioPlaying) return 'Sedang diputar...';
            const rem = this.remainingAudioPlays(this.currentQuestion);
            const used = this.usedAudioPlays(this.currentQuestion);
            if (rem <= 0) return 'Kuota Putar Habis (2/2)';
            if (used === 0) return 'Putar Audio';
            return 'Putar Ulang (Sisa ' + rem + '×)';
        },

        playQuestionAudio() {
            const q = this.currentQuestion;
            if (!q || !q.audio || this.audioPlaying) return;
            if (this.remainingAudioPlays(q) <= 0) return;

            this.stopQuestionAudio();
            this.audioError = '';
            this.audioPlays = { ...this.audioPlays, [q.id]: this.usedAudioPlays(q) + 1 };
            this.saveLocalOnly();

            const audio = new Audio(q.audio);
            this.audioEl = audio;
            this.audioPlaying = true;
            this.audioCurrentTime = 0;
            this.audioDuration = 0;

            audio.addEventListener('loadedmetadata', () => {
                this.audioDuration = isFinite(audio.duration) ? audio.duration : 0;
            });
            audio.addEventListener('timeupdate', () => {
                this.audioCurrentTime = audio.currentTime || 0;
                if (isFinite(audio.duration)) {
                    this.audioDuration = audio.duration;
                }
            });
            audio.addEventListener('ended', () => {
                this.audioPlaying = false;
                this.audioCurrentTime = this.audioDuration;
            });
            audio.addEventListener('error', () => {
                this.audioPlaying = false;
                this.audioError = 'Gagal memuat file audio. Periksa koneksi atau muat ulang.';
            });

            audio.play().catch(() => {
                this.audioPlaying = false;
                this.audioError = 'Browser memblokir pemutaran audio. Klik tombol Putar Audio lagi.';
            });
        },

        stopQuestionAudio() {
            if (this.audioEl) {
                this.audioEl.pause();
                this.audioEl.src = '';
                this.audioEl = null;
            }
            this.audioPlaying = false;
            this.audioCurrentTime = 0;
            this.audioDuration = 0;
            this.audioError = '';
        },

        audioProgressPct() {
            if (!this.audioDuration || this.audioDuration <= 0) return 0;
            return Math.min(100, Math.round((this.audioCurrentTime / this.audioDuration) * 100));
        },

        formatAudioTime(sec) {
            const total = Math.max(0, Math.floor(sec || 0));
            const m = Math.floor(total / 60);
            const s = total % 60;
            return m + ':' + String(s).padStart(2, '0');
        },

        get currentQuestion() {
            return this.questions[this.currentIndex] || this.questions[0];
        },

        get answeredCount() {
            return Object.keys(this.answers).filter(id => this.answers[id] !== null && this.answers[id] !== undefined).length;
        },

        get flaggedCount() {
            return this.flags.length;
        },

        get formattedTime() {
            const mins = Math.floor(this.secondsLeft / 60);
            const secs = this.secondsLeft % 60;
            return String(mins).padStart(2, '0') + ':' + String(secs).padStart(2, '0');
        },

        startTimer() {
            this.timerHandle = setInterval(() => {
                if (this.secondsLeft > 0) {
                    this.secondsLeft--;
                } else {
                    clearInterval(this.timerHandle);
                    if (!this.submitted) {
                        this.submitExam();
                    }
                }
            }, 1000);
        },

        questionsBySection(sectionKey) {
            return this.questions.filter(q => q.section_key === sectionKey);
        },

        getAnswer(questionId) {
            const val = this.answers[questionId];
            return (val === undefined || val === null) ? null : Number(val);
        },

        selectAnswer(questionId, optionIndex) {
            this.answers = { ...this.answers, [questionId]: optionIndex };
            this.persistProgress();
        },

        clearAnswer(questionId) {
            const next = { ...this.answers };
            delete next[questionId];
            this.answers = next;
            this.persistProgress();
        },

        isFlagged(questionId) {
            return this.flags.includes(questionId);
        },

        toggleFlag(questionId) {
            if (this.isFlagged(questionId)) {
                this.flags = this.flags.filter(id => id !== questionId);
            } else {
                this.flags = [...this.flags, questionId];
            }
            this.persistProgress();
        },

        goToIndex(index) {
            if (index >= 0 && index < this.questions.length) {
                if (index !== this.currentIndex) {
                    this.stopQuestionAudio();
                }
                this.currentIndex = index;
                this.sidebarOpen = false;
                this.saveLocalOnly();

                this.$nextTick(() => {
                    this.$refs.questionScroll.scrollTop = 0;
                    if (this.$refs.passageScroll) {
                        this.$refs.passageScroll.scrollTop = 0;
                    }
                });
            }
        },

        jumpToSection(section) {
            if (section.start_number) {
                this.goToIndex(section.start_number - 1);
            }
        },

        prevQuestion() {
            this.goToIndex(this.currentIndex - 1);
        },

        nextQuestion() {
            this.goToIndex(this.currentIndex + 1);
        },

        navBoxClass(q) {
            const isCurrent = (q.number - 1) === this.currentIndex;
            const answered = this.getAnswer(q.id) !== null;
            const flagged = this.isFlagged(q.id);

            let cls = '';
            if (answered) {
                cls = 'bg-emerald-600 text-white border border-emerald-700';
            } else if (flagged) {
                cls = 'bg-amber-100 text-amber-900 border-2 border-amber-500';
            } else {
                cls = 'bg-white text-slate-700 border border-slate-300 hover:bg-slate-100';
            }

            if (isCurrent) {
                cls += ' ring-2 ring-offset-1 ring-sky-600';
            }
            return cls;
        },

        saveLocalOnly() {
            try {
                localStorage.setItem(storageKey, JSON.stringify({
                    answers: this.answers,
                    flags: this.flags,
                    audioPlays: this.audioPlays,
                    currentIndex: this.currentIndex
                }));
            } catch (e) {}
        },

        persistProgress() {
            this.saveLocalOnly();
            this.syncStatus = 'Menyimpan...';

            clearTimeout(this.syncTimer);
            this.syncTimer = setTimeout(() => {
                const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
                fetch(progressUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': token,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        answers: this.answers,
                        flags: this.flags
                    })
                }).then(() => {
                    this.syncStatus = 'Tersimpan';
                }).catch(() => {
                    this.syncStatus = 'Tersimpan lokal';
                });
            }, 350);
        },

        submitExam() {
            this.stopQuestionAudio();
            this.submitted = true;
            clearInterval(this.timerHandle);
            try {
                localStorage.removeItem(storageKey);
            } catch (e) {}
            this.$refs.submitForm.submit();
        }
    };
}
</script>
@endsection
