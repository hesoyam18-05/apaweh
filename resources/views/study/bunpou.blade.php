@extends('layouts.app')

@section('title', 'List Bunpou (Tata Bahasa) — JFT-Basic')

@section('content')
<div class="mx-auto max-w-6xl px-4 py-6 sm:px-6 sm:py-10 lg:px-8"
     x-data="bunpouApp({{ \Illuminate\Support\Js::from($bunpouList) }}, {{ \Illuminate\Support\Js::from($categories) }})">

    <!-- Header -->
    <div class="border-b border-stone-300 pb-5">
        <div class="flex items-center gap-2 text-xs font-semibold text-stone-500">
            <a href="{{ route('home') }}" class="hover:text-red-800 hover:underline">Beranda</a>
            <span>/</span>
            <span class="text-red-800">Bunpou</span>
        </div>
        <div class="mt-2 flex flex-col gap-3 md:flex-row md:items-end md:justify-between">
            <div>
                <h1 class="text-2xl font-extrabold text-stone-900 sm:text-3xl">Tata Bahasa JFT-Basic (Bunpou)</h1>
                <p class="mt-1 max-w-2xl text-sm text-stone-600">
                    Kumpulan pola kalimat level A2 lengkap dengan arti, aturan pembentukan, contoh kalimat, dan kuis latihan.
                </p>
            </div>
            <div class="text-xs font-semibold tabular-nums text-stone-600">
                Hafal: <strong class="text-red-800" x-text="masteredIds.length"></strong> / <span x-text="items.length"></span> pola
            </div>
        </div>

        <!-- Tab Utama -->
        <div class="mt-5 -mb-5 flex flex-wrap gap-x-6 gap-y-1" role="tablist" aria-label="Mode belajar bunpou">
            <button type="button" role="tab"
                    @click="activeTab = 'list'"
                    :aria-selected="activeTab === 'list'"
                    :class="activeTab === 'list' ? 'border-red-800 text-stone-900' : 'border-transparent text-stone-500 hover:text-stone-900'"
                    class="min-h-11 border-b-2 px-1 text-sm font-semibold transition">
                Daftar Pola (<span x-text="items.length"></span>)
            </button>
            <button type="button" role="tab"
                    @click="activeTab = 'quiz'"
                    :aria-selected="activeTab === 'quiz'"
                    :class="activeTab === 'quiz' ? 'border-red-800 text-stone-900' : 'border-transparent text-stone-500 hover:text-stone-900'"
                    class="min-h-11 border-b-2 px-1 text-sm font-semibold transition">
                Kuis Bunpou
            </button>
        </div>
    </div>

    <!-- TAB 1: DAFTAR POLA -->
    <div x-show="activeTab === 'list'">
    <!-- Filter & Alat Belajar -->
    <div class="mt-6 space-y-3 border border-stone-300 bg-[#fbf9f4] p-3.5 sm:p-4">
        <!-- Pencarian & Kategori HP -->
        <div class="grid gap-2.5 sm:grid-cols-[1fr_auto]">
            <div class="relative min-w-0">
                <input x-model.debounce.150ms="search" @input="page = 1" type="text"
                       placeholder="Cari pola, arti, atau contoh kalimat..."
                       class="min-h-11 w-full border border-stone-300 bg-white pr-9 pl-3.5 py-2 text-sm text-stone-900 placeholder:text-stone-400 focus:border-red-800 focus:outline-none">
                <button x-show="search" x-cloak @click="search = ''; page = 1" type="button"
                        aria-label="Hapus pencarian"
                        class="absolute inset-y-0 right-0 flex w-9 items-center justify-center text-stone-400 hover:text-stone-800">
                    &times;
                </button>
            </div>

            <!-- Dropdown Kategori khusus HP -->
            <div class="sm:hidden">
                <label class="sr-only" for="bunpou-mobile-cat">Filter kategori</label>
                <select id="bunpou-mobile-cat" x-model="selectedCategory" @change="page = 1"
                        class="min-h-11 w-full border border-stone-300 bg-white px-3 py-2 text-sm font-semibold text-stone-900 focus:border-red-800 focus:outline-none">
                    <option value="ALL" x-text="'Semua Kategori (' + items.length + ')'"></option>
                    <template x-for="cat in categories" :key="'mcat-' + cat">
                        <option :value="cat" x-text="cat"></option>
                    </template>
                </select>
            </div>
        </div>

        <!-- Tombol Kategori di Tablet / Laptop -->
        <div class="hidden flex-wrap gap-1.5 sm:flex">
            <button @click="selectedCategory = 'ALL'; page = 1" type="button"
                    :class="selectedCategory === 'ALL' ? 'border-stone-900 bg-stone-900 text-white' : 'border-stone-300 bg-white text-stone-700 hover:border-stone-500'"
                    class="min-h-9 border px-3 py-1.5 text-xs font-semibold transition">
                Semua (<span x-text="items.length"></span>)
            </button>
            <template x-for="cat in categories" :key="cat">
                <button @click="selectedCategory = cat; page = 1" type="button"
                        :class="selectedCategory === cat ? 'border-stone-900 bg-stone-900 text-white' : 'border-stone-300 bg-white text-stone-700 hover:border-stone-500'"
                        class="min-h-9 border px-3 py-1.5 text-xs font-semibold transition"
                        x-text="cat"></button>
            </template>
        </div>

        <!-- Kontrol Belajar -->
        <div class="flex flex-wrap items-center justify-between gap-2 border-t border-stone-200 pt-3">
            <div class="grid w-full grid-cols-2 gap-2 sm:flex sm:w-auto sm:flex-wrap">
                <button @click="toggleHideMeaning()" type="button"
                        :aria-pressed="hideMeaning"
                        :class="hideMeaning ? 'border-red-800 bg-red-800 text-white' : 'border-stone-300 bg-white text-stone-700 hover:border-stone-500'"
                        class="min-h-10 border px-3 py-1.5 text-xs font-semibold transition">
                    <span x-text="hideMeaning ? 'Tampilkan Arti' : 'Sembunyikan Arti'"></span>
                </button>
                <button @click="showFurigana = !showFurigana" type="button"
                        :aria-pressed="showFurigana"
                        :class="showFurigana ? 'border-stone-900 bg-stone-900 text-white' : 'border-stone-300 bg-white text-stone-700 hover:border-stone-500'"
                        class="min-h-10 border px-3 py-1.5 text-xs font-semibold transition">
                    <span x-text="showFurigana ? 'Furigana: Aktif' : 'Furigana: Mati'"></span>
                </button>
                <button @click="onlyUnmastered = !onlyUnmastered; page = 1" type="button"
                        :aria-pressed="onlyUnmastered"
                        :class="onlyUnmastered ? 'border-red-800 bg-red-800 text-white' : 'border-stone-300 bg-white text-stone-700 hover:border-stone-500'"
                        class="col-span-2 min-h-10 border px-3 py-1.5 text-xs font-semibold transition sm:col-span-1">
                    Hanya Belum Hafal
                </button>
            </div>
            <div class="text-xs tabular-nums text-stone-500">
                Menampilkan <strong class="text-stone-900" x-text="filteredItems.length"></strong> pola
            </div>
        </div>
    </div>

    <!-- Daftar Pola Tata Bahasa -->
    <div class="mt-6 grid grid-cols-1 gap-4 lg:grid-cols-2 lg:gap-5">
        <template x-for="item in pagedItems" :key="item.id">
            <article class="flex min-w-0 flex-col justify-between border border-stone-300 bg-white p-4 sm:p-5"
                     :class="isMastered(item.id) ? 'border-l-4 border-l-emerald-700' : ''">
                <div class="min-w-0">
                    <!-- Baris Atas: Kategori + Tombol Hafal -->
                    <div class="flex items-start justify-between gap-2">
                        <span class="min-w-0 border border-stone-300 bg-[#fbf9f4] px-2 py-0.5 text-[11px] font-semibold text-stone-700 wrap-anywhere"
                              x-text="item.category"></span>
                        <button type="button"
                                @click="toggleMastered(item.id)"
                                :aria-pressed="isMastered(item.id)"
                                :class="isMastered(item.id) ? 'border-emerald-700 bg-emerald-50 text-emerald-900' : 'border-stone-300 bg-white text-stone-500 hover:text-stone-900'"
                                class="min-h-8 shrink-0 border px-2.5 py-1 text-[11px] font-semibold transition">
                            <span x-text="isMastered(item.id) ? '✓ Hafal' : 'Tandai Hafal'"></span>
                        </button>
                    </div>

                    <!-- Pola Kalimat -->
                    <h2 class="mt-2.5 font-jp text-lg font-extrabold leading-snug wrap-anywhere text-stone-900 sm:text-xl"
                        x-text="item.pattern"></h2>

                    <!-- Arti -->
                    <div class="mt-1.5">
                        <button type="button"
                                x-show="hideMeaning && !peekedIds.includes(item.id)"
                                @click="peekedIds.push(item.id)"
                                class="min-h-9 border border-dashed border-stone-400 bg-[#fbf9f4] px-3 py-1 text-xs font-semibold text-stone-600 hover:border-red-800 hover:text-red-800">
                            Ketuk untuk lihat arti
                        </button>
                        <p x-show="!hideMeaning || peekedIds.includes(item.id)"
                           class="text-sm font-bold wrap-anywhere text-red-800"
                           x-text="item.meaning"></p>
                    </div>

                    <!-- Pembentukan / Variasi (tampil jika berbeda dari pola utama) -->
                    <div x-show="item.formation && item.formation !== item.pattern"
                         class="mt-3 border-l-2 border-red-800 bg-[#f6f2ea] px-3 py-2 text-xs">
                        <span class="block font-bold uppercase tracking-wider text-stone-500">Variasi / Pembentukan</span>
                        <span class="mt-0.5 block font-jp font-semibold wrap-anywhere text-stone-800" x-text="item.formation"></span>
                    </div>
                </div>

                <!-- Contoh Kalimat -->
                <div class="mt-4 border-t border-stone-200 pt-3.5">
                    <div class="text-[11px] font-bold uppercase tracking-wider text-stone-500">
                        Contoh Kalimat (<span x-text="item.examples.length"></span>)
                    </div>
                    <ol class="mt-2 space-y-2">
                        <template x-for="(ex, i) in item.examples" :key="item.id + '-ex-' + i">
                            <li class="min-w-0 border border-stone-200 bg-[#fbf9f4] px-3 py-2.5">
                                <div class="flex items-start justify-between gap-2">
                                    <div class="min-w-0 font-jp text-sm font-semibold leading-relaxed wrap-anywhere text-stone-900" x-text="ex.jp"></div>
                                    <button type="button" @click="speakJp(ex.jp)"
                                            aria-label="Dengarkan contoh kalimat"
                                            title="Dengarkan pengucapan"
                                            class="inline-flex h-8 w-8 shrink-0 items-center justify-center border border-stone-300 bg-white text-stone-600 transition hover:border-red-800 hover:text-red-800">
                                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M11 5L6 9H2v6h4l5 4V5zm4.54 3.46a5 5 0 010 7.07m2.83-9.9a9 9 0 010 12.73" />
                                        </svg>
                                    </button>
                                </div>
                                <div x-show="showFurigana && ex.furigana && ex.furigana !== ex.jp"
                                     class="mt-0.5 font-jp text-xs wrap-anywhere text-stone-600"
                                     x-text="ex.furigana"></div>
                                <div class="mt-1 text-xs leading-relaxed wrap-anywhere text-stone-600" x-text="ex.id"></div>
                            </li>
                        </template>
                    </ol>
                </div>
            </article>
        </template>
    </div>

    <!-- Kosong -->
    <div x-show="filteredItems.length === 0" x-cloak class="mt-6 border border-dashed border-stone-400 bg-white p-8 text-center text-sm text-stone-600">
        <p>Tidak ada pola tata bahasa yang cocok dengan filter Anda.</p>
        <button type="button" @click="resetFilters()"
                class="mt-3 min-h-10 border border-stone-300 bg-[#fbf9f4] px-4 py-1.5 text-xs font-semibold text-stone-800 hover:border-stone-500">
            Reset Filter
        </button>
    </div>

    <!-- Paginasi -->
    <div x-show="totalPages > 1" x-cloak class="mt-6 flex flex-wrap items-center justify-between gap-3 border-t border-stone-300 pt-4 text-xs">
        <button type="button" @click="goPage(page - 1)" :disabled="page <= 1"
                class="min-h-10 border border-stone-300 bg-white px-4 py-2 font-semibold text-stone-800 hover:bg-stone-100 disabled:opacity-40">
            &larr; Sebelumnya
        </button>
        <div class="flex items-center gap-3 tabular-nums text-stone-600">
            <span>Halaman <strong class="text-stone-900" x-text="page"></strong> / <span x-text="totalPages"></span></span>
            <button type="button" @click="showAll = !showAll; page = 1"
                    class="font-semibold text-red-800 underline underline-offset-2">
                <span x-text="showAll ? 'Bagi per halaman' : 'Tampilkan semua'"></span>
            </button>
        </div>
        <button type="button" @click="goPage(page + 1)" :disabled="page >= totalPages"
                class="min-h-10 border border-stone-300 bg-white px-4 py-2 font-semibold text-stone-800 hover:bg-stone-100 disabled:opacity-40">
            Berikutnya &rarr;
        </button>
    </div>
    <div x-show="showAll && filteredItems.length > pageSize" x-cloak class="mt-4 text-center">
        <button type="button" @click="showAll = false; page = 1"
                class="min-h-10 border border-stone-300 bg-white px-4 py-2 text-xs font-semibold text-stone-700 hover:bg-stone-100">
            Kembali ke tampilan per halaman
        </button>
    </div>
    </div><!-- /TAB 1 -->

    <!-- TAB 2: KUIS BUNPOU -->
    <section x-show="activeTab === 'quiz'" x-cloak class="mx-auto mt-6 max-w-3xl">
        <!-- FASE 1: PENGATURAN KUIS -->
        <div x-show="quizPhase === 'setup'" class="min-w-0 border border-stone-300 bg-white p-4 sm:p-6">
            <div class="flex flex-col gap-3 border-b border-stone-200 pb-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="font-serif text-xl font-extrabold text-stone-900">Atur Kuis Bunpou</h2>
                    <p class="mt-0.5 text-xs text-stone-600">Pilih kategori pola, jenis soal, dan jumlah soal. Pilihan pengecoh diambil dari kategori tata bahasa yang sama.</p>
                </div>
                <div class="flex flex-wrap gap-1.5">
                    <button type="button" @click="selectedQuizCategories = [...categories]"
                            class="min-h-9 border border-stone-300 bg-[#fbf9f4] px-2.5 py-1 text-xs font-semibold text-stone-800 hover:border-stone-500">
                        Pilih Semua
                    </button>
                    <button type="button" @click="selectedQuizCategories = []"
                            class="min-h-9 border border-stone-300 bg-white px-2.5 py-1 text-xs font-semibold text-stone-500 hover:text-stone-900">
                        Kosongkan
                    </button>
                </div>
            </div>

            <!-- Pilih Kategori -->
            <div class="mt-5">
                <div class="flex items-baseline justify-between gap-2">
                    <span class="text-xs font-bold uppercase tracking-wider text-stone-500">Kategori Pola</span>
                    <span class="text-xs text-stone-500" x-text="selectedQuizCategories.length + ' dipilih'"></span>
                </div>
                <div class="mt-2 grid grid-cols-1 gap-1.5 min-[420px]:grid-cols-2 sm:grid-cols-3">
                    <template x-for="cat in categories" :key="'qcat-' + cat">
                        <button type="button"
                                @click="toggleQuizCategory(cat)"
                                :aria-pressed="selectedQuizCategories.includes(cat)"
                                :class="selectedQuizCategories.includes(cat)
                                    ? 'border-stone-900 bg-stone-900 text-white'
                                    : 'border-stone-300 bg-[#fbf9f4] text-stone-700 hover:border-stone-500'"
                                class="min-h-10 min-w-0 border px-3 py-2 text-left text-xs font-semibold wrap-anywhere transition"
                                x-text="cat"></button>
                    </template>
                </div>
            </div>

            <!-- Jenis Soal -->
            <div class="mt-5 border-t border-stone-200 pt-4">
                <span class="block text-xs font-bold uppercase tracking-wider text-stone-500">Jenis Soal</span>
                <div class="mt-2 grid grid-cols-2 gap-1.5 sm:grid-cols-4">
                    <button type="button" @click="quizType = 'mix'"
                            :class="quizType === 'mix' ? 'border-stone-900 bg-stone-900 text-white' : 'border-stone-300 bg-[#fbf9f4] text-stone-700 hover:border-stone-500'"
                            class="min-h-10 border px-2.5 py-2 text-xs font-semibold transition">
                        Campur
                    </button>
                    <button type="button" @click="quizType = 'meaning'"
                            :class="quizType === 'meaning' ? 'border-stone-900 bg-stone-900 text-white' : 'border-stone-300 bg-[#fbf9f4] text-stone-700 hover:border-stone-500'"
                            class="min-h-10 border px-2.5 py-2 text-xs font-semibold transition">
                        Tebak Arti
                    </button>
                    <button type="button" @click="quizType = 'pattern'"
                            :class="quizType === 'pattern' ? 'border-stone-900 bg-stone-900 text-white' : 'border-stone-300 bg-[#fbf9f4] text-stone-700 hover:border-stone-500'"
                            class="min-h-10 border px-2.5 py-2 text-xs font-semibold transition">
                        Tebak Pola
                    </button>
                    <button type="button" @click="quizType = 'sentence'"
                            :class="quizType === 'sentence' ? 'border-stone-900 bg-stone-900 text-white' : 'border-stone-300 bg-[#fbf9f4] text-stone-700 hover:border-stone-500'"
                            class="min-h-10 border px-2.5 py-2 text-xs font-semibold transition">
                        Dari Kalimat
                    </button>
                </div>
            </div>

            <!-- Jumlah Soal -->
            <div class="mt-5 border-t border-stone-200 pt-4">
                <div class="flex flex-wrap items-baseline justify-between gap-2">
                    <span class="text-xs font-bold uppercase tracking-wider text-stone-500">Jumlah Soal</span>
                    <span class="text-xs tabular-nums text-stone-600">
                        Bank soal: <strong class="text-stone-900" x-text="quizPool.length"></strong> pola
                    </span>
                </div>
                <div class="mt-2 grid grid-cols-3 gap-2 sm:flex sm:flex-wrap">
                    <template x-for="cnt in [5, 10, 15, 20, 30, 0]" :key="'bqc-' + cnt">
                        <button type="button"
                                @click="quizLimit = cnt"
                                :class="quizLimit === cnt ? 'border-red-800 bg-red-800 text-white' : 'border-stone-300 bg-white text-stone-700 hover:bg-stone-100'"
                                class="min-h-10 border px-3.5 py-2 text-xs font-semibold tabular-nums transition"
                                x-text="cnt === 0 ? 'Semua' : (cnt + ' Soal')"></button>
                    </template>
                </div>
            </div>

            <div class="mt-6 flex flex-col gap-3 border-t border-stone-200 pt-4 sm:flex-row sm:items-center sm:justify-between">
                <p x-show="quizPool.length === 0" class="text-xs font-semibold text-red-800">
                    Pilih minimal satu kategori di atas untuk memulai kuis.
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
                    <p class="text-xs font-semibold uppercase tracking-wider text-stone-500"
                       x-text="currentQuiz.category + ' · ' + currentQuiz.typeLabel"></p>
                    <div class="mt-2 font-jp text-xl font-extrabold leading-snug wrap-anywhere text-stone-900 sm:text-2xl"
                         x-text="currentQuiz.prompt"></div>
                    <p x-show="currentQuiz.subPrompt" class="mt-1.5 text-sm text-stone-600 wrap-anywhere" x-text="currentQuiz.subPrompt"></p>
                    <p class="mt-1 text-xs text-stone-500" x-text="currentQuiz.instruction"></p>

                    <div class="mt-5 grid grid-cols-1 gap-2.5 sm:grid-cols-2">
                        <template x-for="(opt, idx) in currentQuiz.options" :key="quizIndex + '-' + idx">
                            <button type="button"
                                    @click="answerQuiz(idx)"
                                    :disabled="quizSelected !== null"
                                    :class="quizOptionClass(idx)"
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
                            <div x-show="currentQuiz.example" class="border-l-2 border-stone-300 pl-2.5 text-xs text-stone-600">
                                <p class="font-jp font-semibold text-stone-800 wrap-anywhere" x-text="currentQuiz.example?.jp"></p>
                                <p class="wrap-anywhere" x-text="currentQuiz.example?.id"></p>
                            </div>
                        </div>
                        <button type="button" @click="nextQuiz()"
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
                <p class="text-xs font-bold uppercase tracking-wider text-stone-500">Kuis Bunpou Selesai</p>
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
                            <div class="flex flex-wrap items-baseline justify-between gap-x-2 gap-y-0.5">
                                <span class="font-jp font-bold wrap-anywhere text-stone-900" x-text="m.prompt"></span>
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
    </section>
</div>

<script>
function bunpouApp(items, categories) {
    return {
        items: items,
        categories: categories,
        activeTab: 'list',
        selectedCategory: 'ALL',
        search: '',
        showFurigana: true,
        hideMeaning: false,
        onlyUnmastered: false,
        peekedIds: [],
        masteredIds: JSON.parse(localStorage.getItem('jft_bunpou_mastered') || '[]'),
        page: 1,
        pageSize: 12,
        showAll: false,

        // Quiz state
        quizPhase: 'setup',
        selectedQuizCategories: [...categories],
        quizType: 'mix',
        quizLimit: 10,
        quizQuestions: [],
        quizIndex: 0,
        quizScore: 0,
        quizSelected: null,
        quizMistakes: [],

        get quizPool() {
            return this.items.filter(item => this.selectedQuizCategories.includes(item.category));
        },

        get currentQuiz() {
            return this.quizQuestions[this.quizIndex] || null;
        },

        toggleQuizCategory(cat) {
            if (this.selectedQuizCategories.includes(cat)) {
                this.selectedQuizCategories = this.selectedQuizCategories.filter(c => c !== cat);
            } else {
                this.selectedQuizCategories = [...this.selectedQuizCategories, cat];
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
            const selected = pool.slice(0, count);
            const types = ['meaning', 'pattern', 'sentence'];

            this.quizQuestions = selected.map((item, idx) => {
                const mode = this.quizType === 'mix' ? types[idx % types.length] : this.quizType;
                const ex = (item.examples && item.examples.length)
                    ? item.examples[Math.floor(Math.random() * item.examples.length)]
                    : null;

                let prompt = item.pattern;
                let subPrompt = '';
                let instruction = '';
                let typeLabel = '';
                let correctVal = '';
                let pickField = 'meaning';

                if (mode === 'meaning') {
                    typeLabel = 'Tebak Arti Pola';
                    prompt = item.pattern;
                    instruction = 'Pilih arti atau fungsi yang paling tepat untuk pola di atas.';
                    correctVal = item.meaning;
                    pickField = 'meaning';
                } else if (mode === 'sentence' && ex) {
                    typeLabel = 'Tebak Pola dari Kalimat';
                    prompt = ex.jp;
                    subPrompt = ex.id;
                    instruction = 'Pola tata bahasa manakah yang digunakan pada kalimat di atas?';
                    correctVal = item.pattern;
                    pickField = 'pattern';
                } else {
                    typeLabel = 'Tebak Pola dari Arti';
                    prompt = item.meaning;
                    subPrompt = ex ? ('Contoh: "' + ex.id + '"') : '';
                    instruction = 'Pilih pola tata bahasa Jepang yang sesuai dengan arti di atas.';
                    correctVal = item.pattern;
                    pickField = 'pattern';
                }

                // Pengecoh mengecoh: prioritaskan pola dari kategori yang sama & panjang mirip
                const used = new Set([correctVal.toLowerCase().trim()]);
                const ranked = this.items
                    .filter(other => other.id !== item.id)
                    .map(other => {
                        const val = (other[pickField] || '').trim();
                        const sameCat = other.category === item.category ? 4 : 0;
                        const lenDiff = Math.abs(val.length - correctVal.length);
                        return { val, score: sameCat - lenDiff * 0.08 + Math.random() * 0.6 };
                    })
                    .filter(c => c.val && !used.has(c.val.toLowerCase()))
                    .sort((a, b) => b.score - a.score);

                const distractors = [];
                for (const c of ranked) {
                    const key = c.val.toLowerCase();
                    if (used.has(key)) continue;
                    used.add(key);
                    distractors.push(c.val);
                    if (distractors.length === 3) break;
                }

                const options = this.shuffle([correctVal, ...distractors]);

                return {
                    category: item.category,
                    typeLabel,
                    prompt,
                    subPrompt,
                    instruction,
                    options,
                    correctIndex: options.indexOf(correctVal),
                    example: ex,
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
                    prompt: this.currentQuiz.prompt,
                    typeLabel: this.currentQuiz.typeLabel,
                    chosen: this.currentQuiz.options[idx],
                    answer: this.currentQuiz.options[this.currentQuiz.correctIndex],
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
        },

        get filteredItems() {
            const q = this.search.trim().toLowerCase();
            return this.items.filter(item => {
                if (this.selectedCategory !== 'ALL' && item.category !== this.selectedCategory) return false;
                if (this.onlyUnmastered && this.masteredIds.includes(item.id)) return false;
                if (!q) return true;
                const inExamples = (item.examples || []).some(ex =>
                    (ex.jp || '').toLowerCase().includes(q) ||
                    (ex.furigana || '').toLowerCase().includes(q) ||
                    (ex.id || '').toLowerCase().includes(q)
                );
                return (
                    (item.pattern || '').toLowerCase().includes(q) ||
                    (item.meaning || '').toLowerCase().includes(q) ||
                    (item.formation || '').toLowerCase().includes(q) ||
                    inExamples
                );
            });
        },

        get totalPages() {
            if (this.showAll) return 1;
            return Math.max(1, Math.ceil(this.filteredItems.length / this.pageSize));
        },

        get pagedItems() {
            if (this.showAll) return this.filteredItems;
            const start = (this.page - 1) * this.pageSize;
            return this.filteredItems.slice(start, start + this.pageSize);
        },

        toggleHideMeaning() {
            this.hideMeaning = !this.hideMeaning;
            this.peekedIds = [];
        },

        isMastered(id) {
            return this.masteredIds.includes(id);
        },

        toggleMastered(id) {
            if (this.masteredIds.includes(id)) {
                this.masteredIds = this.masteredIds.filter(x => x !== id);
            } else {
                this.masteredIds = [...this.masteredIds, id];
            }
            localStorage.setItem('jft_bunpou_mastered', JSON.stringify(this.masteredIds));
        },

        goPage(next) {
            if (next < 1 || next > this.totalPages) return;
            this.page = next;
            window.scrollTo({ top: 0, behavior: 'smooth' });
        },

        resetFilters() {
            this.selectedCategory = 'ALL';
            this.search = '';
            this.onlyUnmastered = false;
            this.page = 1;
        }
    };
}
</script>
@endsection
