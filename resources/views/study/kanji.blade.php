@extends('layouts.app')

@section('title', 'Latihan Kanji — JFT-Basic')

@section('content')
<div class="mx-auto max-w-6xl px-4 py-6 sm:px-6 sm:py-10 lg:px-8"
     x-data="kanjiApp({{ \Illuminate\Support\Js::from($kanjiList) }}, {{ \Illuminate\Support\Js::from($categories) }}, {{ \Illuminate\Support\Js::from($bookCards) }})">

    <!-- Header -->
    <div class="border-b border-stone-300 pb-5">
        <div class="flex items-center gap-2 text-xs font-semibold text-stone-500">
            <a href="{{ route('home') }}" class="hover:text-red-800 hover:underline">Beranda</a>
            <span>/</span>
            <span class="text-red-800">Kanji</span>
        </div>
        <div class="mt-2 flex flex-col gap-3 md:flex-row md:items-end md:justify-between">
            <div>
                <h1 class="text-2xl font-extrabold text-stone-900 sm:text-3xl">Latihan &amp; Flashcard Kanji</h1>
                <p class="mt-1 max-w-2xl text-sm text-stone-600">Pelajari cara baca Onyomi, Kunyomi, arti, serta uji hafalan melalui kuis.</p>
            </div>
        </div>

        <!-- Mode Switcher (Tab utama) -->
        <div class="mt-5 -mb-5 flex flex-wrap gap-x-6 gap-y-1">
            <button @click="setMode('book')" type="button"
                    :aria-pressed="mode === 'book'"
                    :class="mode === 'book' ? 'border-red-800 text-stone-900' : 'border-transparent text-stone-500 hover:text-stone-900'"
                    class="min-h-11 border-b-2 px-1 text-sm font-semibold transition">
                Kanji Buku JFT
            </button>
            <button @click="if (mode === 'book' || mode === 'story') setMode('flashcard')" type="button"
                    :aria-pressed="mode !== 'book' && mode !== 'story'"
                    :class="mode !== 'book' && mode !== 'story' ? 'border-red-800 text-stone-900' : 'border-transparent text-stone-500 hover:text-stone-900'"
                    class="min-h-11 border-b-2 px-1 text-sm font-semibold transition">
                Kanji Sumber Lain
            </button>
            <button @click="setMode('story')" type="button"
                    :aria-pressed="mode === 'story'"
                    :class="mode === 'story' ? 'border-red-800 text-stone-900' : 'border-transparent text-stone-500 hover:text-stone-900'"
                    class="min-h-11 border-b-2 px-1 text-sm font-semibold transition">
                Baca Cerita
            </button>
        </div>
    </div>

    <!-- Sub-mode Kanji Sumber Lain -->
    <div x-show="mode !== 'book' && mode !== 'story'" x-cloak class="mt-5 flex flex-wrap gap-2">
        <template x-for="tab in [{key: 'flashcard', label: 'Flashcard'}, {key: 'quiz', label: 'Kuis Cepat'}, {key: 'list', label: 'Daftar Semua'}]" :key="tab.key">
            <button @click="setMode(tab.key)" type="button"
                    :aria-pressed="mode === tab.key"
                    :class="mode === tab.key ? 'border-stone-900 bg-stone-900 text-white' : 'border-stone-300 bg-white text-stone-700 hover:border-stone-500'"
                    class="min-h-10 border px-3.5 py-2 text-xs font-semibold transition" x-text="tab.label"></button>
        </template>
    </div>

    <!-- Category Filter Bar -->
    <div x-show="mode !== 'book' && mode !== 'story'" x-cloak class="mt-4 mb-6">
        <div class="sm:hidden">
            <label class="sr-only" for="kanji-mobile-cat">Kategori Kanji</label>
            <select id="kanji-mobile-cat" :value="selectedCategory" @change="selectCategory($event.target.value)"
                    class="min-h-11 w-full border border-stone-300 bg-white px-3 py-2 text-sm font-semibold text-stone-900 focus:border-red-800 focus:outline-none">
                <option value="ALL" x-text="'Semua Kategori (' + allKanji.length + ')'"></option>
                <template x-for="cat in categories" :key="'km-' + cat">
                    <option :value="cat" x-text="cat"></option>
                </template>
            </select>
        </div>
        <div class="hidden flex-wrap items-center gap-1.5 sm:flex">
            <button @click="selectCategory('ALL')" type="button"
                    :class="selectedCategory === 'ALL' ? 'border-stone-900 bg-stone-900 text-white' : 'border-stone-300 bg-[#fbf9f4] text-stone-700 hover:border-stone-500'"
                    class="min-h-9 border px-3 py-1.5 text-xs font-semibold transition">
                Semua (<span x-text="allKanji.length"></span>)
            </button>
            <template x-for="cat in categories" :key="cat">
                <button @click="selectCategory(cat)" type="button"
                        :class="selectedCategory === cat ? 'border-stone-900 bg-stone-900 text-white' : 'border-stone-300 bg-[#fbf9f4] text-stone-700 hover:border-stone-500'"
                        class="min-h-9 border px-3 py-1.5 text-xs font-semibold transition"
                        x-text="cat"></button>
            </template>
        </div>
    </div>

    <!-- MODE 1: FLASHCARD -->
    <div x-show="mode === 'flashcard'" x-cloak class="mx-auto max-w-2xl">
        <template x-if="filteredKanji.length > 0">
            <div>
                <!-- Progress -->
                <div class="mb-2 flex flex-wrap items-center justify-between gap-x-2 text-xs font-semibold text-stone-600">
                    <span>Kartu <strong class="text-stone-900" x-text="currentIndex + 1"></strong> dari <span x-text="filteredKanji.length"></span></span>
                    <div class="flex items-center gap-3">
                        <span class="text-emerald-800">Hafal: <span x-text="masteredIds.length"></span></span>
                        <button @click="shuffleCards()" type="button" class="text-red-800 hover:underline">Acak Kartu</button>
                    </div>
                </div>
                <div class="mb-5 h-1.5 w-full bg-stone-200">
                    <div class="h-full bg-red-800 transition-all duration-300"
                         :style="'width: ' + (((currentIndex + 1) / filteredKanji.length) * 100) + '%'"></div>
                </div>

                <!-- Flashcard Box -->
                <div @click="flipped = !flipped"
                     class="flex min-h-[340px] cursor-pointer flex-col justify-between border border-stone-300 bg-white p-5 transition hover:border-stone-500 sm:p-8">
                    <div class="flex items-center justify-between gap-2">
                        <span class="border border-stone-300 bg-[#fbf9f4] px-2.5 py-0.5 text-xs font-semibold text-stone-700"
                              x-text="currentCard.category"></span>
                        <span class="text-xs font-medium text-stone-500">
                            <span x-text="currentCard.level"></span> · Ketuk untuk balik
                        </span>
                    </div>

                    <!-- Front -->
                    <div x-show="!flipped" class="my-auto py-8 text-center">
                        <div class="select-none font-jp text-5xl font-bold leading-tight wrap-anywhere text-stone-900 sm:text-7xl"
                             x-text="currentCard.kanji"></div>
                        <p class="mt-5 text-xs text-stone-500 sm:text-sm">Ketuk kartu untuk melihat cara baca &amp; arti</p>
                    </div>

                    <!-- Back -->
                    <div x-show="flipped" x-cloak class="my-auto space-y-5 py-4">
                        <div class="flex items-center gap-4 border-b border-stone-200 pb-4">
                            <div class="shrink-0 font-jp text-4xl font-bold text-stone-900 sm:text-5xl" x-text="currentCard.kanji"></div>
                            <div class="min-w-0">
                                <div class="font-serif text-2xl font-extrabold text-red-800 wrap-anywhere" x-text="currentCard.meaning"></div>
                                <div class="mt-1.5 flex flex-wrap gap-2 text-xs">
                                    <span class="border border-stone-300 bg-[#fbf9f4] px-2.5 py-1 font-semibold text-stone-800">
                                        On: <span class="font-jp" x-text="currentCard.onyomi"></span>
                                    </span>
                                    <span class="border border-stone-300 bg-[#fbf9f4] px-2.5 py-1 font-semibold text-stone-800">
                                        Kun: <span class="font-jp" x-text="currentCard.kunyomi"></span>
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div>
                            <div class="mb-2 text-xs font-bold uppercase tracking-wider text-stone-500">Contoh Kata</div>
                            <div class="space-y-2">
                                <template x-for="(ex, idx) in currentCard.examples" :key="idx">
                                    <div class="flex flex-wrap items-center justify-between gap-2 border border-stone-200 bg-[#fbf9f4] px-3 py-2 text-sm">
                                        <div class="flex min-w-0 items-center gap-2">
                                            <button type="button" @click.stop="speakJp(ex.reading || ex.word)"
                                                    aria-label="Dengarkan contoh kata"
                                                    class="inline-flex h-7 w-7 shrink-0 items-center justify-center border border-stone-300 bg-white text-stone-600 hover:border-red-800 hover:text-red-800">
                                                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M11 5L6 9H2v6h4l5 4V5zm4.54 3.46a5 5 0 010 7.07" />
                                                </svg>
                                            </button>
                                            <div class="min-w-0">
                                                <span class="font-jp font-bold text-stone-900" x-text="ex.word"></span>
                                                <span class="ml-1.5 font-jp text-xs text-stone-500" x-text="'(' + ex.reading + ')'"></span>
                                            </div>
                                        </div>
                                        <span class="text-xs font-medium text-stone-700" x-text="ex.meaning"></span>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center justify-between border-t border-stone-200 pt-3 text-xs text-stone-500">
                        <span x-text="flipped ? 'Sisi Belakang (Detail)' : 'Sisi Depan (Kanji)'"></span>
                        <span class="font-semibold text-stone-700" x-text="'Level ' + currentCard.level"></span>
                    </div>
                </div>

                <!-- Controls -->
                <div class="mt-4 grid grid-cols-3 gap-2 sm:flex sm:items-center sm:justify-between">
                    <button @click="prevCard()" type="button"
                            class="min-h-11 border border-stone-300 bg-white px-3 py-2 text-xs font-semibold text-stone-800 transition hover:bg-stone-100 sm:px-4 sm:text-sm">
                        &larr; <span class="hidden sm:inline">Sebelumnya</span>
                    </button>

                    <button @click.stop="toggleMastered(currentCard.id)" type="button"
                            :class="isMastered(currentCard.id) ? 'border-emerald-700 bg-emerald-700 text-white' : 'border-stone-300 bg-white text-stone-800 hover:bg-stone-100'"
                            class="min-h-11 border px-3 py-2 text-xs font-semibold transition sm:px-4 sm:text-sm">
                        <span x-text="isMastered(currentCard.id) ? '✓ Hafal' : 'Tandai Hafal'"></span>
                    </button>

                    <button @click="nextCard()" type="button"
                            class="min-h-11 bg-stone-900 px-3 py-2 text-xs font-semibold text-white transition hover:bg-stone-800 sm:px-4 sm:text-sm">
                        <span class="hidden sm:inline">Berikutnya </span>&rarr;
                    </button>
                </div>
            </div>
        </template>
    </div>

    <!-- MODE 2: KUIS CEPAT -->
    <div x-show="mode === 'quiz'" x-cloak class="mx-auto max-w-3xl">
        <!-- FASE 1: PENGATURAN KUIS -->
        <div x-show="quizPhase === 'setup'" class="min-w-0 border border-stone-300 bg-white p-4 sm:p-6">
            <div class="border-b border-stone-200 pb-4">
                <h2 class="font-serif text-xl font-extrabold text-stone-900">Atur Kuis Kanji</h2>
                <p class="mt-0.5 text-xs text-stone-600">
                    Kategori aktif: <strong class="text-stone-900" x-text="selectedCategory === 'ALL' ? 'Semua Kategori' : selectedCategory"></strong>
                    (<span x-text="filteredKanji.length"></span> kanji). Pilihan jawaban dibuat mengecoh dari bunyi mirip dan kategori yang sama.
                </p>
            </div>

            <!-- Jenis Soal -->
            <div class="mt-5">
                <span class="block text-xs font-bold uppercase tracking-wider text-stone-500">Jenis Soal</span>
                <div class="mt-2 grid grid-cols-3 gap-1.5">
                    <button type="button" @click="quizType = 'mix'"
                            :class="quizType === 'mix' ? 'border-stone-900 bg-stone-900 text-white' : 'border-stone-300 bg-[#fbf9f4] text-stone-700 hover:border-stone-500'"
                            class="min-h-10 border px-3 py-2 text-xs font-semibold transition">
                        Campur
                    </button>
                    <button type="button" @click="quizType = 'reading'"
                            :class="quizType === 'reading' ? 'border-stone-900 bg-stone-900 text-white' : 'border-stone-300 bg-[#fbf9f4] text-stone-700 hover:border-stone-500'"
                            class="min-h-10 border px-3 py-2 text-xs font-semibold transition">
                        Cara Baca
                    </button>
                    <button type="button" @click="quizType = 'meaning'"
                            :class="quizType === 'meaning' ? 'border-stone-900 bg-stone-900 text-white' : 'border-stone-300 bg-[#fbf9f4] text-stone-700 hover:border-stone-500'"
                            class="min-h-10 border px-3 py-2 text-xs font-semibold transition">
                        Arti
                    </button>
                </div>
            </div>

            <!-- Jumlah Soal -->
            <div class="mt-5 border-t border-stone-200 pt-4">
                <div class="flex flex-wrap items-baseline justify-between gap-2">
                    <span class="text-xs font-bold uppercase tracking-wider text-stone-500">Jumlah Soal</span>
                    <span class="text-xs tabular-nums text-stone-600">
                        Tersedia <strong class="text-stone-900" x-text="filteredKanji.length"></strong> kanji
                    </span>
                </div>
                <div class="mt-2 grid grid-cols-3 gap-2 sm:flex sm:flex-wrap">
                    <template x-for="cnt in [5, 10, 15, 20, 30, 0]" :key="'kqc-' + cnt">
                        <button type="button"
                                @click="quizLimit = cnt"
                                :class="quizLimit === cnt ? 'border-red-800 bg-red-800 text-white' : 'border-stone-300 bg-white text-stone-700 hover:bg-stone-100'"
                                class="min-h-10 border px-3.5 py-2 text-xs font-semibold tabular-nums transition"
                                x-text="cnt === 0 ? 'Semua' : (cnt + ' Soal')"></button>
                    </template>
                </div>
            </div>

            <div class="mt-6 flex flex-col gap-3 border-t border-stone-200 pt-4 sm:flex-row sm:items-center sm:justify-between">
                <p class="text-xs text-stone-600">
                    Akan mengerjakan <strong class="text-stone-900" x-text="quizLimit === 0 ? filteredKanji.length : Math.min(quizLimit, filteredKanji.length)"></strong> soal acak.
                </p>
                <button type="button" @click="startQuiz()" :disabled="filteredKanji.length === 0"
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
                    <p class="text-xs font-semibold uppercase tracking-wider text-stone-500" x-text="currentQuiz.category + ' · ' + currentQuiz.typeLabel"></p>
                    <div class="mt-2 font-jp text-3xl font-extrabold wrap-anywhere text-stone-900 sm:text-5xl" x-text="currentQuiz.kanji"></div>
                    <p class="mt-1.5 text-sm text-stone-600" x-text="currentQuiz.prompt"></p>

                    <div class="mt-6 grid grid-cols-1 gap-2.5 sm:grid-cols-2">
                        <template x-for="(opt, idx) in currentQuiz.options" :key="quizIndex + '-' + idx">
                            <button @click="answerQuiz(idx)" type="button"
                                    :disabled="quizSelected !== null"
                                    :class="kanjiQuizOptionClass(idx)"
                                    class="min-h-12 min-w-0 border px-4 py-3 text-left font-jp text-sm font-semibold wrap-anywhere transition">
                                <span x-text="opt"></span>
                            </button>
                        </template>
                    </div>

                    <div x-show="quizSelected !== null" x-cloak class="mt-5 flex flex-col gap-3 border-t border-stone-200 pt-4 sm:flex-row sm:items-center sm:justify-between">
                        <div class="min-w-0 space-y-1 text-sm">
                            <p class="font-semibold wrap-anywhere"
                               :class="quizSelected === currentQuiz.correctIndex ? 'text-emerald-800' : 'text-red-800'">
                                <span x-show="quizSelected === currentQuiz.correctIndex">Benar!</span>
                                <span x-show="quizSelected !== currentQuiz.correctIndex">
                                    Kurang tepat. Jawaban benar: <span class="font-jp underline" x-text="currentQuiz.options[currentQuiz.correctIndex]"></span>
                                </span>
                            </p>
                            <p class="text-xs text-stone-600 wrap-anywhere" x-text="currentQuiz.detail"></p>
                        </div>
                        <button @click="nextQuiz()" type="button"
                                class="min-h-11 w-full shrink-0 bg-red-800 px-5 py-2 text-xs font-semibold text-white hover:bg-red-900 sm:w-auto">
                            <span x-text="quizIndex + 1 >= quizQuestions.length ? 'Lihat Hasil →' : 'Soal Berikutnya →'"></span>
                        </button>
                    </div>
                </div>
            </template>
        </div>

        <!-- FASE 3: HASIL LATIHAN -->
        <div x-show="quizPhase === 'result'" x-cloak class="min-w-0 border border-stone-300 bg-white p-4 sm:p-8">
            <div class="border-b border-stone-200 pb-5 text-center">
                <p class="text-xs font-bold uppercase tracking-wider text-stone-500">Kuis Kanji Selesai</p>
                <div class="mt-2 font-serif text-4xl font-extrabold tabular-nums text-stone-900">
                    <span class="text-red-800" x-text="quizScore"></span> / <span x-text="quizQuestions.length"></span>
                </div>
                <p class="mt-1 text-sm text-stone-600">
                    Akurasi: <strong class="tabular-nums text-stone-900" x-text="quizQuestions.length ? Math.round((quizScore / quizQuestions.length) * 100) + '%' : '0%'"></strong>
                </p>
                <div class="mt-5 flex flex-col gap-2.5 sm:flex-row sm:justify-center">
                    <button @click="startQuiz()" type="button"
                            class="min-h-11 bg-red-800 px-5 py-2 text-sm font-semibold text-white hover:bg-red-900">
                        Ulangi Latihan (Soal Acak Baru)
                    </button>
                    <button @click="quizPhase = 'setup'" type="button"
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
                            <div class="flex flex-wrap items-baseline justify-between gap-x-2 gap-y-0.5">
                                <span class="font-jp font-bold wrap-anywhere text-stone-900" x-text="m.kanji"></span>
                                <span class="text-xs font-semibold text-red-800" x-text="m.typeLabel"></span>
                            </div>
                            <div class="mt-1 flex flex-wrap gap-x-4 gap-y-1 text-xs">
                                <span class="text-red-800">Jawabanmu: <span class="font-jp line-through" x-text="m.chosen"></span></span>
                                <span class="text-emerald-800">Benar: <strong class="font-jp" x-text="m.answer"></strong></span>
                            </div>
                        </li>
                    </template>
                </ul>
            </div>

            <p x-show="quizMistakes.length === 0" class="mt-5 text-center text-sm font-semibold text-emerald-800">
                Sempurna! Semua jawaban benar tanpa kesalahan.
            </p>
        </div>
    </div>

    <!-- MODE 3: DAFTAR SEMUA -->
    <div x-show="mode === 'list'" x-cloak class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
        <template x-for="item in filteredKanji" :key="item.id">
            <div class="min-w-0 border border-stone-300 bg-white p-4 transition hover:border-stone-500 sm:p-5">
                <div class="flex items-start gap-3.5">
                    <div class="flex min-h-14 min-w-14 max-w-28 shrink-0 items-center justify-center border border-stone-300 bg-[#fbf9f4] px-2.5 py-2 text-center font-jp text-lg font-bold leading-snug wrap-anywhere text-stone-900"
                         x-text="item.kanji"></div>
                    <div class="min-w-0 flex-1">
                        <div class="flex items-baseline justify-between gap-2">
                            <h3 class="truncate font-serif font-bold text-stone-900" x-text="item.meaning"></h3>
                            <span class="shrink-0 text-[11px] font-semibold text-stone-500" x-text="item.level"></span>
                        </div>
                        <div class="mt-1 space-y-0.5 text-xs text-stone-600">
                            <div><span class="font-semibold text-red-800">On:</span> <span class="font-jp wrap-anywhere" x-text="item.onyomi"></span></div>
                            <div><span class="font-semibold text-stone-800">Kun:</span> <span class="font-jp wrap-anywhere" x-text="item.kunyomi"></span></div>
                        </div>
                    </div>
                </div>
                <div class="mt-3.5 space-y-1 border-t border-stone-200 pt-3">
                    <template x-for="(ex, i) in item.examples.slice(0, 2)" :key="i">
                        <div class="flex flex-wrap justify-between gap-1 text-xs">
                            <span class="font-jp text-stone-800"><strong x-text="ex.word"></strong> (<span x-text="ex.reading"></span>)</span>
                            <span class="text-stone-500" x-text="ex.meaning"></span>
                        </div>
                    </template>
                </div>
            </div>
        </template>
    </div>

    <section x-show="mode === 'book'" x-cloak aria-labelledby="kanji-book-heading" class="mt-6">
        <div class="border border-stone-300 bg-white p-4 sm:p-6">
            <div class="flex flex-col gap-3 border-b border-stone-200 pb-4 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <h2 id="kanji-book-heading" class="font-serif text-xl font-extrabold text-stone-900">Kanji Buku JFT</h2>
                    <p class="mt-0.5 text-xs text-stone-500" x-show="bookMode !== 'quiz'"
                       x-text="'Day ' + String(bookDay).padStart(2, '0') + ' · ' + bookDayCards.length + ' kanji'"></p>
                </div>
                <label x-show="bookMode !== 'quiz'" class="w-full text-xs font-bold uppercase tracking-wider text-stone-500 sm:w-auto">
                    Pilih Day
                    <select x-model.number="bookDay" @change="resetBookCard()"
                            class="mt-1 block min-h-11 w-full border border-stone-300 bg-[#fbf9f4] px-3 py-2 text-sm font-semibold text-stone-900 focus:border-red-800 focus:bg-white focus:outline-none sm:w-auto">
                        @foreach ($bookDays as $day)
                            <option value="{{ $day['day'] }}">
                                Day {{ sprintf('%02d', $day['day']) }} · {{ $day['topic'] ?? 'Belum tersedia' }}
                            </option>
                        @endforeach
                    </select>
                </label>
            </div>

            <div class="mt-4 grid grid-cols-3 gap-2 sm:flex sm:flex-wrap" aria-label="Mode Kanji Buku JFT">
                <template x-for="tab in [{key: 'flashcard', name: 'Flashcard'}, {key: 'quiz', name: 'Kuis Cepat'}, {key: 'table', name: 'Tabel'}]" :key="tab.key">
                    <button type="button" @click="bookMode = tab.key" :aria-pressed="bookMode === tab.key"
                            :class="bookMode === tab.key ? 'border-stone-900 bg-stone-900 text-white' : 'border-stone-300 bg-[#fbf9f4] text-stone-700 hover:border-stone-500'"
                            class="min-h-10 border px-2 py-2 text-xs font-semibold transition sm:px-4 sm:text-sm" x-text="tab.name"></button>
                </template>
            </div>

            <div x-show="bookMode === 'flashcard'" class="mx-auto mt-6 max-w-xl">
                <template x-if="bookCard">
                    <div>
                        <p class="mb-2 text-xs font-semibold tabular-nums text-stone-500">
                            Kartu <strong class="text-stone-900" x-text="bookCardIndex + 1"></strong> dari <span x-text="bookDayCards.length"></span>
                        </p>
                        <button type="button" @click="bookFlipped = !bookFlipped" :aria-pressed="bookFlipped"
                                class="w-full cursor-pointer border border-stone-300 bg-[#fbf9f4] p-5 text-center transition hover:border-stone-500 sm:p-8">
                            <div class="py-3"><span lang="ja" class="font-jp text-3xl font-bold wrap-anywhere text-stone-900 sm:text-5xl" x-text="bookCard.kanji"></span></div>
                            <div x-show="bookFlipped" class="mt-5 grid gap-3 border-t border-stone-300 pt-4 sm:grid-cols-2">
                                <div class="border border-stone-200 bg-white p-3">
                                    <span class="mb-1 block text-xs font-semibold text-stone-500">Cara baca</span>
                                    <span lang="ja" class="font-jp text-xl font-bold text-stone-900" x-text="bookCard.reading"></span>
                                </div>
                                <div class="border border-stone-200 bg-white p-3">
                                    <span class="mb-1 block text-xs font-semibold text-stone-500">Arti</span>
                                    <span class="font-jp text-lg font-bold text-red-800" x-text="bookCard.meaning"></span>
                                </div>
                            </div>
                            <span class="mt-4 block text-xs font-semibold text-red-800"
                                  x-text="bookFlipped ? 'Sembunyikan jawaban' : 'Ketuk untuk balik kartu'"></span>
                        </button>
                        <div class="mt-3 flex items-center justify-between gap-2">
                            <button type="button" @click="moveBookCard(-1)" :disabled="bookCardIndex === 0"
                                    class="min-h-11 border border-stone-300 bg-white px-4 py-2 text-xs font-semibold text-stone-800 hover:bg-stone-100 disabled:opacity-40 sm:text-sm">&larr; Sebelumnya</button>
                            <button type="button" @click="speakJp(bookCard.reading)"
                                    class="inline-flex min-h-11 items-center gap-1.5 border border-stone-300 bg-[#fbf9f4] px-3.5 py-2 text-xs font-semibold text-stone-800 hover:border-red-800 hover:text-red-800 sm:text-sm">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M11 5L6 9H2v6h4l5 4V5zm4.54 3.46a5 5 0 010 7.07" />
                                </svg>
                                Dengar
                            </button>
                            <button type="button" @click="moveBookCard(1)" :disabled="bookCardIndex >= bookDayCards.length - 1"
                                    class="min-h-11 bg-stone-900 px-4 py-2 text-xs font-semibold text-white hover:bg-stone-800 disabled:opacity-40 sm:text-sm">Berikutnya &rarr;</button>
                        </div>
                    </div>
                </template>
                <p x-show="!bookCard" class="text-sm text-stone-600">Materi untuk Day ini belum tersedia.</p>
            </div>

            @include('study.book-jft-quiz')

            <div x-show="bookMode === 'table'">
                <p x-show="bookDayCards.length" class="mt-5 text-xs font-semibold text-stone-600"
                   x-text="bookDayCards.length + ' kanji'"></p>
                <p x-show="!bookDayCards.length" class="mt-5 text-sm text-stone-600">Daftar kanji untuk Day ini belum tersedia.</p>
                <template x-if="bookDayCards.length">
                    @include('study.book-jft-table', ['columnLabel' => 'Kanji', 'wordField' => 'kanji', 'bookLabel' => 'Kanji Buku JFT'])
                </template>
            </div>
        </div>
    </section>

    @include('study.kanji-story')
</div>

<script>
function kanjiApp(kanjiList, categories, bookCards) {
    return {
        allKanji: kanjiList,
        categories: categories,
        selectedCategory: 'ALL',
        mode: 'book',
        bookDay: 1,
        bookMode: 'flashcard',
        bookCards: bookCards,
        page: 1,
        pageSize: 25,
        bookCardIndex: 0,
        bookFlipped: false,
        currentIndex: 0,
        flipped: false,
        masteredIds: JSON.parse(localStorage.getItem('jft_kanji_mastered') || '[]'),
        shuffledOrder: null,

        quizPhase: 'setup',
        quizType: 'mix',
        quizLimit: 10,
        quizQuestions: [],
        quizIndex: 0,
        quizScore: 0,
        quizSelected: null,
        quizMistakes: [],

        get bookDayCards() {
            return this.bookCards.filter(card => card.day === this.bookDay);
        },

        get bookCard() {
            return this.bookDayCards[this.bookCardIndex];
        },

        get pageCount() {
            return Math.ceil(this.bookDayCards.length / this.pageSize);
        },

        get pageWords() {
            const start = (this.page - 1) * this.pageSize;
            return this.bookDayCards.slice(start, start + this.pageSize);
        },

        resetBookCard() {
            this.page = 1;
            this.bookCardIndex = 0;
            this.bookFlipped = false;
        },

        moveBookCard(direction) {
            this.bookCardIndex += direction;
            this.bookFlipped = false;
        },

        get filteredKanji() {
            const base = this.selectedCategory === 'ALL'
                ? this.allKanji
                : this.allKanji.filter(k => k.category === this.selectedCategory);
            if (this.shuffledOrder) {
                const map = new Map(base.map(k => [k.id, k]));
                return this.shuffledOrder.map(id => map.get(id)).filter(Boolean);
            }
            return base;
        },

        get currentCard() {
            return this.filteredKanji[this.currentIndex] || this.filteredKanji[0];
        },

        get currentQuiz() {
            return this.quizQuestions[this.quizIndex];
        },

        setMode(newMode) {
            this.mode = newMode;
            if (newMode === 'quiz') {
                this.quizPhase = 'setup';
            }
        },

        selectCategory(cat) {
            this.selectedCategory = cat;
            this.shuffledOrder = null;
            this.currentIndex = 0;
            this.flipped = false;
            if (this.mode === 'quiz') {
                this.quizPhase = 'setup';
            }
        },

        nextCard() {
            this.flipped = false;
            this.currentIndex = (this.currentIndex + 1) % this.filteredKanji.length;
        },

        prevCard() {
            this.flipped = false;
            this.currentIndex = (this.currentIndex - 1 + this.filteredKanji.length) % this.filteredKanji.length;
        },

        shuffleCards() {
            const ids = this.filteredKanji.map(k => k.id);
            for (let i = ids.length - 1; i > 0; i--) {
                const j = Math.floor(Math.random() * (i + 1));
                [ids[i], ids[j]] = [ids[j], ids[i]];
            }
            this.shuffledOrder = ids;
            this.currentIndex = 0;
            this.flipped = false;
        },

        toggleMastered(id) {
            if (this.masteredIds.includes(id)) {
                this.masteredIds = this.masteredIds.filter(x => x !== id);
            } else {
                this.masteredIds.push(id);
            }
            localStorage.setItem('jft_kanji_mastered', JSON.stringify(this.masteredIds));
        },

        isMastered(id) {
            return this.masteredIds.includes(id);
        },

        makeReadingTraps(reading) {
            if (!reading || reading.length < 2) return [];
            const primary = reading.split(/[,、・/]/)[0].trim();
            if (!primary || primary.length < 2) return [];
            const traps = [];
            const pairs = [
                ['か', 'が'], ['き', 'ぎ'], ['く', 'ぐ'], ['け', 'げ'], ['こ', 'ご'],
                ['さ', 'ざ'], ['し', 'じ'], ['す', 'ず'], ['せ', 'ぜ'], ['そ', 'ぞ'],
                ['た', 'だ'], ['ち', 'ぢ'], ['つ', 'づ'], ['て', 'で'], ['と', 'ど'],
                ['は', 'ば'], ['ひ', 'び'], ['ふ', 'ぶ'], ['へ', 'べ'], ['ほ', 'ぼ'],
                ['カ', 'ガ'], ['キ', 'ギ'], ['ク', 'グ'], ['ケ', 'ゲ'], ['コ', 'ゴ'],
                ['サ', 'ザ'], ['シ', 'ジ'], ['ス', 'ズ'], ['セ', 'ゼ'], ['ソ', 'ゾ'],
                ['タ', 'ダ'], ['テ', 'デ'], ['ト', 'ド'], ['ハ', 'バ'], ['ヒ', 'ビ'],
            ];
            const swapMap = new Map();
            for (const [a, b] of pairs) {
                swapMap.set(a, b);
                if (!swapMap.has(b)) swapMap.set(b, a);
            }
            const chars = Array.from(primary);
            for (let i = 0; i < chars.length; i++) {
                if (swapMap.has(chars[i])) {
                    const copy = [...chars];
                    copy[i] = swapMap.get(chars[i]);
                    traps.push(copy.join(''));
                }
            }
            if (primary.includes('おう')) traps.push(primary.replace(/おう/g, 'お'));
            if (primary.includes('えい')) traps.push(primary.replace(/えい/g, 'え'));
            if (primary.includes('っ')) traps.push(primary.replace(/っ/g, ''));
            if (!primary.includes('う') && /[こそとのおよろ]$/.test(primary)) traps.push(primary + 'う');
            return [...new Set(traps)].filter(t => t !== reading && t !== primary);
        },

        startQuiz() {
            const pool = [...this.filteredKanji];
            for (let i = pool.length - 1; i > 0; i--) {
                const j = Math.floor(Math.random() * (i + 1));
                [pool[i], pool[j]] = [pool[j], pool[i]];
            }
            const count = this.quizLimit === 0 ? pool.length : Math.min(this.quizLimit, pool.length);
            const selected = pool.slice(0, count);

            this.quizQuestions = selected.map((item, idx) => {
                const askReading = this.quizType === 'reading'
                    ? true
                    : (this.quizType === 'meaning' ? false : idx % 2 === 0);
                const correctVal = askReading
                    ? (item.kunyomi !== '-' ? item.kunyomi : item.onyomi)
                    : item.meaning;

                const distractors = [];
                const used = new Set([correctVal]);

                if (askReading) {
                    const traps = this.makeReadingTraps(correctVal);
                    for (const t of traps) {
                        if (used.has(t)) continue;
                        used.add(t);
                        distractors.push(t);
                        if (distractors.length === 2) break;
                    }
                }

                // Prioritaskan kandidat dari kategori yang sama & panjang mirip
                const ranked = this.allKanji
                    .filter(k => k.id !== item.id)
                    .map(k => {
                        const val = askReading ? (k.kunyomi !== '-' ? k.kunyomi : k.onyomi) : k.meaning;
                        const sameCat = k.category === item.category ? 3 : 0;
                        const lenDiff = Math.abs((val || '').length - (correctVal || '').length);
                        return { val, score: sameCat - lenDiff * 0.25 + Math.random() * 0.5 };
                    })
                    .filter(c => c.val && !used.has(c.val))
                    .sort((a, b) => b.score - a.score);

                for (const c of ranked) {
                    if (used.has(c.val)) continue;
                    used.add(c.val);
                    distractors.push(c.val);
                    if (distractors.length === 3) break;
                }

                const options = [correctVal, ...distractors.slice(0, 3)];
                for (let i = options.length - 1; i > 0; i--) {
                    const j = Math.floor(Math.random() * (i + 1));
                    [options[i], options[j]] = [options[j], options[i]];
                }

                return {
                    kanji: item.kanji,
                    category: item.category || 'Kanji',
                    typeLabel: askReading ? 'Cara Baca Kanji' : 'Arti Kanji',
                    prompt: askReading ? 'Manakah cara baca yang tepat untuk Kanji di atas?' : 'Apa arti dari Kanji di atas?',
                    options: options,
                    correctIndex: options.indexOf(correctVal),
                    detail: `${item.kanji} = ${item.meaning} (On: ${item.onyomi}, Kun: ${item.kunyomi})`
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
                    kanji: this.currentQuiz.kanji,
                    typeLabel: this.currentQuiz.typeLabel,
                    chosen: this.currentQuiz.options[idx],
                    answer: this.currentQuiz.options[this.currentQuiz.correctIndex],
                });
            }
        },

        nextQuiz() {
            if (this.quizIndex + 1 >= this.quizQuestions.length) {
                this.quizPhase = 'result';
            } else {
                this.quizIndex++;
                this.quizSelected = null;
            }
        },

        kanjiQuizOptionClass(idx) {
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

