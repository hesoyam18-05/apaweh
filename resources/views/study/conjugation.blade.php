@extends('layouts.app')

@section('title', 'Perubahan Kata Kerja & Kata Sifat — JFT-Basic')

@section('content')
<div class="mx-auto max-w-6xl px-4 py-6 sm:px-6 sm:py-10 lg:px-8"
     x-data="conjugationApp({{ \Illuminate\Support\Js::from($conjugation) }})">

    <!-- Header -->
    <div class="border-b border-stone-300 pb-6">
        <div class="flex items-center gap-2 text-xs font-semibold text-stone-500">
            <a href="{{ route('home') }}" class="hover:text-red-800 hover:underline">Beranda</a>
            <span>/</span>
            <span class="text-red-800">Perubahan Kata</span>
        </div>
        <div class="mt-2 flex flex-col gap-3 md:flex-row md:items-end md:justify-between">
            <div>
                <h1 class="text-2xl font-extrabold text-stone-900 sm:text-3xl">Perubahan Kata Kerja &amp; Kata Sifat</h1>
                <p class="mt-1 max-w-2xl text-sm text-stone-600">
                    Panduan konjugasi kata kerja kelompok 1, 2, dan 3 beserta perubahan kata sifat い dan な untuk persiapan JFT-Basic.
                </p>
            </div>
            <div class="text-xs font-medium tabular-nums text-stone-500">
                <span x-text="verbForms.length"></span> bentuk kata kerja · 2 jenis kata sifat
            </div>
        </div>

        <!-- Main Tabs -->
        <div class="mt-5 -mb-6 grid grid-cols-3 gap-1 sm:flex sm:flex-wrap sm:gap-x-6 sm:gap-y-1" role="tablist" aria-label="Kategori perubahan kata">
            <button type="button" role="tab"
                    @click="activeTab = 'verbs'"
                    :aria-selected="activeTab === 'verbs'"
                    :class="activeTab === 'verbs' ? 'border-red-800 text-stone-900' : 'border-transparent text-stone-500 hover:text-stone-900'"
                    class="min-h-11 border-b-2 px-1 text-center text-xs font-semibold transition sm:text-left sm:text-sm">
                <span class="sm:hidden">Kata Kerja</span>
                <span class="hidden sm:inline">Kata Kerja (Kelompok 1, 2, 3)</span>
            </button>
            <button type="button" role="tab"
                    @click="activeTab = 'adjectives'"
                    :aria-selected="activeTab === 'adjectives'"
                    :class="activeTab === 'adjectives' ? 'border-red-800 text-stone-900' : 'border-transparent text-stone-500 hover:text-stone-900'"
                    class="min-h-11 border-b-2 px-1 text-center text-xs font-semibold transition sm:text-left sm:text-sm">
                <span class="sm:hidden">Kata Sifat い/な</span>
                <span class="hidden sm:inline">Kata Sifat (い &amp; な)</span>
            </button>
            <button type="button" role="tab"
                    @click="openQuiz()"
                    :aria-selected="activeTab === 'quiz'"
                    :class="activeTab === 'quiz' ? 'border-red-800 text-stone-900' : 'border-transparent text-stone-500 hover:text-stone-900'"
                    class="min-h-11 border-b-2 px-1 text-center text-xs font-semibold transition sm:text-left sm:text-sm">
                Latihan Cepat
            </button>
        </div>
    </div>

    <!-- TAB 1: KATA KERJA -->
    <section x-show="activeTab === 'verbs'" class="mt-6 space-y-6">
        <!-- Ringkasan Kelompok 1, 2, 3 & Kata Kerja Spesial -->
        <div class="space-y-3">
            <div class="border border-stone-300 bg-[#fbf9f4]">
                <button type="button"
                        @click="showGroupGuide = !showGroupGuide"
                        :aria-expanded="showGroupGuide"
                        class="flex min-h-11 w-full items-center justify-between gap-3 px-4 py-3 text-left text-sm font-semibold text-stone-900 hover:bg-stone-200/40">
                    <span>Cara membedakan kata kerja Kelompok 1, 2, dan 3</span>
                    <span class="shrink-0 text-xs font-medium text-red-800" x-text="showGroupGuide ? 'Tutup' : 'Lihat panduan'"></span>
                </button>
                <div x-show="showGroupGuide" x-cloak class="grid gap-4 border-t border-stone-300 p-4 md:grid-cols-3">
                    <template x-for="g in verbGroups" :key="g.group">
                        <div class="min-w-0 border-l-2 border-red-800 pl-3">
                            <h2 class="text-sm font-bold text-stone-900" x-text="g.name"></h2>
                            <p class="mt-1 font-jp text-xs leading-relaxed wrap-anywhere text-stone-700" x-text="g.summary"></p>
                            <p class="mt-2 text-xs leading-relaxed text-stone-500" x-text="g.note"></p>
                        </div>
                    </template>
                </div>
            </div>

            <div class="border border-stone-300 bg-[#fbf9f4]">
                <button type="button"
                        @click="showSpecialVerbs = !showSpecialVerbs"
                        :aria-expanded="showSpecialVerbs"
                        class="flex min-h-11 w-full items-center justify-between gap-3 px-4 py-3 text-left text-sm font-semibold text-stone-900 hover:bg-stone-200/40">
                    <span>Kata Kerja Spesial, <span class="font-jp">あります・います</span> &amp; Pengecualian</span>
                    <span class="shrink-0 text-xs font-medium text-red-800" x-text="showSpecialVerbs ? 'Tutup' : 'Lihat daftar'"></span>
                </button>
                <div x-show="showSpecialVerbs" x-cloak class="space-y-6 border-t border-stone-300 bg-white p-4 sm:p-5">
                    <!-- Tabel Khusus あります & います -->
                    <div x-show="arimasuImasu && arimasuImasu.rows" class="min-w-0">
                        <h3 class="font-serif text-base font-bold text-stone-900 sm:text-lg" x-text="arimasuImasu.title"></h3>
                        <p class="mt-1 font-jp text-xs leading-relaxed text-stone-600 sm:text-sm" x-text="arimasuImasu.description"></p>

                        <!-- Tampilan HP: kartu ringkas tanpa scroll menyamping -->
                        <ul class="mt-3 divide-y divide-stone-200 border-y border-stone-300 sm:hidden">
                            <template x-for="(row, rIdx) in arimasuImasu.rows" :key="'mai-' + rIdx">
                                <li class="min-w-0 py-3">
                                    <div class="flex flex-wrap items-baseline justify-between gap-x-2 gap-y-0.5">
                                        <span class="text-sm font-bold text-stone-900" x-text="row.form"></span>
                                        <span class="text-xs text-stone-500" x-text="row.meaning"></span>
                                    </div>
                                    <dl class="mt-2 grid grid-cols-2 gap-2 bg-[#fbf9f4] p-2.5 text-xs">
                                        <div class="min-w-0">
                                            <dt class="text-[11px] text-stone-500">あります (Benda)</dt>
                                            <dd class="font-jp font-semibold wrap-anywhere text-red-900" x-text="row.arimasu"></dd>
                                        </div>
                                        <div class="min-w-0">
                                            <dt class="text-[11px] text-stone-500">います (Makhluk hidup)</dt>
                                            <dd class="font-jp font-semibold wrap-anywhere text-stone-900" x-text="row.imasu"></dd>
                                        </div>
                                    </dl>
                                </li>
                            </template>
                        </ul>

                        <!-- Tampilan Tablet / Laptop: tabel -->
                        <div class="mt-3 hidden overflow-x-auto sm:block">
                            <table class="w-full min-w-[34rem] border-y border-stone-300 text-left text-sm">
                                <thead class="border-b border-stone-300 bg-[#fbf9f4] text-xs text-stone-500">
                                    <tr>
                                        <th class="py-2 pr-3 pl-2 font-semibold">Bentuk</th>
                                        <th class="py-2 pr-3 font-semibold text-red-800">あります (Benda mati)</th>
                                        <th class="py-2 pr-3 font-semibold">います (Makhluk hidup)</th>
                                        <th class="py-2 pr-2 font-semibold">Arti</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-stone-200">
                                    <template x-for="(row, rIdx) in arimasuImasu.rows" :key="'ai-' + rIdx">
                                        <tr class="hover:bg-[#fbf9f4]">
                                            <td class="py-2.5 pr-3 pl-2 font-semibold text-stone-900" x-text="row.form"></td>
                                            <td class="py-2.5 pr-3 font-jp font-semibold text-red-900" x-text="row.arimasu"></td>
                                            <td class="py-2.5 pr-3 font-jp font-semibold text-stone-900" x-text="row.imasu"></td>
                                            <td class="py-2.5 pr-2 text-xs text-stone-600" x-text="row.meaning"></td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <template x-for="sec in specialVerbs" :key="sec.id">
                        <div class="min-w-0 border-t border-stone-200 pt-5">
                            <h3 class="font-serif text-base font-bold text-stone-900 sm:text-lg" x-text="sec.title"></h3>
                            <p class="mt-1 text-xs leading-relaxed text-stone-600 sm:text-sm" x-text="sec.description"></p>

                            <!-- Tampilan HP: daftar ringkas tanpa scroll menyamping -->
                            <ul class="mt-3 divide-y divide-stone-200 border-y border-stone-300 sm:hidden">
                                <template x-for="(item, sIdx) in sec.items" :key="'ms-' + sec.id + '-' + sIdx">
                                    <li class="min-w-0 py-3">
                                        <div class="flex flex-wrap items-baseline justify-between gap-x-2 gap-y-0.5">
                                            <div class="min-w-0 font-jp text-sm wrap-anywhere text-stone-900">
                                                <span class="font-bold" x-text="item.masu"></span>
                                                <span class="text-xs text-stone-500" x-text="'（' + item.kanji + '）'"></span>
                                            </div>
                                            <span class="text-xs text-stone-600 wrap-anywhere" x-text="item.meaning"></span>
                                        </div>
                                        <dl class="mt-2 grid grid-cols-3 gap-2 bg-[#fbf9f4] p-2 text-xs">
                                            <div class="min-w-0">
                                                <dt class="text-[11px] text-stone-500">Kamus</dt>
                                                <dd class="font-jp font-semibold wrap-anywhere text-stone-800" x-text="item.dict"></dd>
                                            </div>
                                            <div class="min-w-0">
                                                <dt class="text-[11px] text-stone-500">Bentuk て</dt>
                                                <dd class="font-jp font-semibold wrap-anywhere text-red-900" x-text="item.te"></dd>
                                            </div>
                                            <div class="min-w-0">
                                                <dt class="text-[11px] text-stone-500">Bentuk ない</dt>
                                                <dd class="font-jp font-semibold wrap-anywhere text-stone-800" x-text="item.nai"></dd>
                                            </div>
                                        </dl>
                                    </li>
                                </template>
                            </ul>

                            <!-- Tampilan Tablet / Laptop: tabel -->
                            <div class="mt-3 hidden overflow-x-auto sm:block">
                                <table class="w-full min-w-[34rem] border-y border-stone-300 text-left text-sm">
                                    <thead class="border-b border-stone-300 bg-[#fbf9f4] text-xs text-stone-500">
                                        <tr>
                                            <th class="py-2 pr-3 pl-2 font-semibold">Bentuk ます</th>
                                            <th class="py-2 pr-3 font-semibold">Kanji</th>
                                            <th class="py-2 pr-3 font-semibold">Kamus</th>
                                            <th class="py-2 pr-3 font-semibold text-red-800">Bentuk て</th>
                                            <th class="py-2 pr-3 font-semibold">Bentuk ない</th>
                                            <th class="py-2 pr-2 font-semibold">Arti</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-stone-200">
                                        <template x-for="(item, sIdx) in sec.items" :key="sec.id + '-' + sIdx">
                                            <tr class="hover:bg-[#fbf9f4]">
                                                <td class="py-2 pr-3 pl-2 font-jp font-semibold text-stone-900" x-text="item.masu"></td>
                                                <td class="py-2 pr-3 font-jp text-stone-600" x-text="item.kanji"></td>
                                                <td class="py-2 pr-3 font-jp text-stone-800" x-text="item.dict"></td>
                                                <td class="py-2 pr-3 font-jp font-semibold text-red-900" x-text="item.te"></td>
                                                <td class="py-2 pr-3 font-jp text-stone-800" x-text="item.nai"></td>
                                                <td class="py-2 pr-2 text-xs text-stone-600" x-text="item.meaning"></td>
                                            </tr>
                                        </template>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </div>

        <div class="grid min-w-0 gap-5 lg:grid-cols-[260px_1fr] lg:items-start lg:gap-6">
            <!-- Pemilih Bentuk di HP (ringkas, langsung tampil materi di bawahnya) -->
            <div class="min-w-0 border border-stone-300 bg-[#fbf9f4] p-3 lg:hidden">
                <label for="mobile-verb-form-select" class="block text-xs font-bold uppercase tracking-wider text-stone-500">
                    Pilih Bentuk Perubahan (<span x-text="(currentFormIndex + 1) + '/' + verbForms.length"></span>)
                </label>
                <div class="mt-2 flex min-w-0 items-stretch gap-2">
                    <button type="button"
                            @click="moveForm(-1)"
                            :disabled="currentFormIndex <= 0"
                            aria-label="Bentuk sebelumnya"
                            class="inline-flex min-h-11 w-10 shrink-0 items-center justify-center border border-stone-300 bg-white text-base font-bold text-stone-800 active:bg-stone-100 disabled:opacity-35">
                        &larr;
                    </button>
                    <select id="mobile-verb-form-select"
                            :value="selectedSlug"
                            @change="selectForm($event.target.value)"
                            class="min-h-11 w-full min-w-0 max-w-full flex-1 truncate border border-stone-300 bg-white px-2.5 py-2 font-jp text-sm font-semibold text-stone-900 focus:border-red-800 focus:outline-none">
                        <template x-for="(form, idx) in verbForms" :key="form.slug">
                            <option :value="form.slug" x-text="String(idx + 1).padStart(2, '0') + '. ' + form.name"></option>
                        </template>
                    </select>
                    <button type="button"
                            @click="moveForm(1)"
                            :disabled="currentFormIndex >= verbForms.length - 1"
                            aria-label="Bentuk berikutnya"
                            class="inline-flex min-h-11 w-10 shrink-0 items-center justify-center border border-stone-300 bg-white text-base font-bold text-stone-800 active:bg-stone-100 disabled:opacity-35">
                        &rarr;
                    </button>
                </div>
            </div>

            <!-- Daftar 13 Bentuk Kata Kerja (Laptop / Desktop) -->
            <aside class="hidden border border-stone-300 bg-[#fbf9f4] lg:block">
                <div class="border-b border-stone-300 px-4 py-2.5 text-xs font-bold uppercase tracking-wider text-stone-500">
                    Pilih Bentuk Perubahan
                </div>
                <nav class="divide-y divide-stone-200" aria-label="Daftar bentuk perubahan kata kerja">
                    <template x-for="(form, idx) in verbForms" :key="form.slug">
                        <button type="button"
                                @click="selectForm(form.slug)"
                                :aria-current="selectedSlug === form.slug ? 'true' : 'false'"
                                :class="selectedSlug === form.slug
                                    ? 'bg-stone-900 text-white'
                                    : 'text-stone-700 hover:bg-stone-200/60 hover:text-stone-900'"
                                class="flex w-full items-baseline gap-2.5 px-4 py-2.5 text-left text-sm transition">
                            <span class="w-5 shrink-0 text-xs tabular-nums opacity-60" x-text="String(idx + 1).padStart(2, '0')"></span>
                            <span class="min-w-0 flex-1 font-jp font-semibold" x-text="form.name"></span>
                        </button>
                    </template>
                </nav>
            </aside>

            <!-- Detail Bentuk Terpilih -->
            <div x-show="currentForm" class="min-w-0 space-y-6">
                <div class="min-w-0 border border-stone-300 bg-white p-4 sm:p-6">
                    <div class="flex flex-col gap-3 border-b border-stone-200 pb-4 sm:flex-row sm:items-start sm:justify-between">
                        <div>
                            <p class="font-jp text-xs font-semibold text-red-800" x-text="currentForm.jp"></p>
                            <h2 class="mt-1 font-jp text-xl font-extrabold text-stone-900 sm:text-2xl" x-text="currentForm.name"></h2>
                            <p class="mt-2 text-sm leading-relaxed text-stone-600" x-text="currentForm.meaning"></p>
                        </div>
                        <button type="button"
                                @click="toggleHideAnswers()"
                                :aria-pressed="hideAnswers"
                                :class="hideAnswers ? 'border-red-800 bg-red-800 text-white' : 'border-stone-300 bg-[#fbf9f4] text-stone-800 hover:border-stone-500'"
                                class="min-h-11 w-full shrink-0 border px-3.5 py-2 text-xs font-semibold transition sm:w-auto sm:self-start">
                            <span x-text="hideAnswers ? 'Tampilkan Semua Hasil' : 'Sembunyikan Hasil (Hafalan)'"></span>
                        </button>
                    </div>

                    <!-- Filter Kelompok -->
                    <div class="mt-4 grid grid-cols-2 gap-2 sm:flex sm:flex-wrap sm:items-center">
                        <span class="hidden text-xs font-semibold text-stone-500 sm:inline">Filter:</span>
                        <button type="button"
                                @click="selectedGroup = 0"
                                :class="selectedGroup === 0 ? 'bg-stone-900 text-white' : 'border border-stone-300 bg-white text-stone-700 hover:bg-stone-100'"
                                class="min-h-10 px-3 py-1.5 text-xs font-semibold transition">
                            Semua Kelompok
                        </button>
                        <template x-for="gNum in [1, 2, 3]" :key="gNum">
                            <button type="button"
                                    @click="selectedGroup = gNum"
                                    :class="selectedGroup === gNum ? 'bg-stone-900 text-white' : 'border border-stone-300 bg-white text-stone-700 hover:bg-stone-100'"
                                    class="min-h-10 px-3 py-1.5 text-xs font-semibold transition"
                                    x-text="'Kelompok ' + gNum"></button>
                        </template>
                    </div>

                    <!-- Daftar Kelompok -->
                    <div class="mt-6 space-y-6">
                        <template x-for="grp in filteredFormGroups" :key="grp.group">
                            <div class="border-t border-stone-200 pt-5 first:border-t-0 first:pt-0">
                                <div class="flex items-baseline justify-between gap-2">
                                    <h3 class="font-serif text-lg font-bold text-stone-900" x-text="groupLabel(grp.group)"></h3>
                                    <span class="text-xs text-stone-500" x-text="grp.examples.length + ' contoh'"></span>
                                </div>

                                <div class="mt-2.5 border-l-2 border-red-800 bg-[#f6f2ea] px-3.5 py-2.5 font-jp text-sm leading-relaxed whitespace-pre-line wrap-anywhere text-stone-800"
                                     x-text="grp.rule"></div>

                                <!-- Tampilan HP: daftar ringkas tanpa scroll menyamping -->
                                <ul class="mt-3 divide-y divide-stone-200 border-y border-stone-300 sm:hidden">
                                    <template x-for="(ex, eIdx) in grp.examples" :key="'m-' + grp.group + '-' + eIdx">
                                        <li class="min-w-0 py-3">
                                            <div class="flex flex-wrap items-baseline justify-between gap-x-2 gap-y-0.5">
                                                <div class="min-w-0 font-jp text-sm wrap-anywhere text-stone-800">
                                                    <span class="font-semibold" x-text="ex.masu"></span>
                                                    <span class="text-xs text-stone-500" x-text="'（' + ex.dict + '）'"></span>
                                                </div>
                                                <span class="text-xs text-stone-500 wrap-anywhere" x-text="ex.meaning"></span>
                                            </div>
                                            <div class="mt-1.5 flex min-w-0 items-center gap-2">
                                                <span class="shrink-0 text-xs font-semibold text-stone-400">&rarr;</span>
                                                <button type="button"
                                                        x-show="hideAnswers && !isRevealed(grp.group, eIdx)"
                                                        @click="revealRow(grp.group, eIdx)"
                                                        class="min-h-9 border border-dashed border-stone-400 px-3 py-1 text-xs font-medium text-stone-600 active:border-red-800 active:text-red-800">
                                                    Ketuk untuk lihat hasil
                                                </button>
                                                <div x-show="!hideAnswers || isRevealed(grp.group, eIdx)" class="flex min-w-0 items-center gap-2">
                                                    <span class="min-w-0 font-jp text-base font-bold wrap-anywhere text-red-900"
                                                          x-text="ex.result"></span>
                                                    <button type="button" @click="speakJp(ex.result)"
                                                            aria-label="Dengarkan hasil perubahan"
                                                            class="inline-flex h-7 w-7 shrink-0 items-center justify-center border border-stone-300 bg-white text-stone-600 hover:border-red-800 hover:text-red-800">
                                                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                            <path stroke-linecap="round" stroke-linejoin="round" d="M11 5L6 9H2v6h4l5 4V5zm4.54 3.46a5 5 0 010 7.07" />
                                                        </svg>
                                                    </button>
                                                </div>
                                            </div>
                                        </li>
                                    </template>
                                </ul>

                                <!-- Tampilan Tablet / Laptop: tabel 4 kolom -->
                                <div class="mt-3 hidden overflow-x-auto sm:block">
                                    <table class="w-full min-w-[30rem] border-y border-stone-300 text-left text-sm">
                                        <thead class="border-b border-stone-300 bg-[#fbf9f4] text-xs text-stone-500">
                                            <tr>
                                                <th class="py-2 pr-3 pl-2 font-semibold">Bentuk ます</th>
                                                <th class="py-2 pr-3 font-semibold">Bentuk Kamus</th>
                                                <th class="py-2 pr-3 font-semibold text-red-800">Hasil Perubahan</th>
                                                <th class="py-2 pr-2 font-semibold">Arti</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-stone-200">
                                            <template x-for="(ex, eIdx) in grp.examples" :key="grp.group + '-' + eIdx">
                                                <tr class="hover:bg-[#fbf9f4]">
                                                    <td class="py-2.5 pr-3 pl-2 font-jp text-stone-700" x-text="ex.masu"></td>
                                                    <td class="py-2.5 pr-3 font-jp text-stone-700" x-text="ex.dict"></td>
                                                    <td class="py-2.5 pr-3 font-jp font-bold text-stone-900">
                                                        <button type="button"
                                                                x-show="hideAnswers && !isRevealed(grp.group, eIdx)"
                                                                @click="revealRow(grp.group, eIdx)"
                                                                class="border border-dashed border-stone-400 px-2 py-0.5 text-xs font-medium text-stone-500 hover:border-red-800 hover:text-red-800">
                                                            Klik untuk lihat
                                                        </button>
                                                        <div x-show="!hideAnswers || isRevealed(grp.group, eIdx)" class="inline-flex items-center gap-2">
                                                            <span class="text-red-900" x-text="ex.result"></span>
                                                            <button type="button" @click="speakJp(ex.result)"
                                                                    aria-label="Dengarkan hasil perubahan"
                                                                    class="inline-flex h-6 w-6 shrink-0 items-center justify-center border border-stone-300 bg-white text-stone-500 hover:border-red-800 hover:text-red-800">
                                                                <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M11 5L6 9H2v6h4l5 4V5zm4.54 3.46a5 5 0 010 7.07" />
                                                                </svg>
                                                            </button>
                                                        </div>
                                                    </td>
                                                    <td class="py-2.5 pr-2 text-xs text-stone-600" x-text="ex.meaning"></td>
                                                </tr>
                                            </template>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </template>
                    </div>

                    <!-- Contoh Kalimat -->
                    <div class="mt-6 border-t border-stone-300 pt-4">
                        <div class="text-xs font-bold uppercase tracking-wider text-stone-500">Contoh Kalimat</div>
                        <div class="mt-1.5 flex items-start justify-between gap-2">
                            <p class="min-w-0 font-jp text-base font-semibold wrap-anywhere text-stone-900" x-text="currentForm.sample_sentence.jp"></p>
                            <button type="button" @click="speakJp(currentForm.sample_sentence.jp)"
                                    aria-label="Dengarkan contoh kalimat"
                                    class="inline-flex h-8 w-8 shrink-0 items-center justify-center border border-stone-300 bg-[#fbf9f4] text-stone-600 transition hover:border-red-800 hover:text-red-800">
                                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M11 5L6 9H2v6h4l5 4V5zm4.54 3.46a5 5 0 010 7.07" />
                                </svg>
                            </button>
                        </div>
                        <p class="mt-0.5 text-sm text-stone-600" x-text="currentForm.sample_sentence.id"></p>
                    </div>

                    <!-- Navigasi Bentuk Sebelumnya / Berikutnya -->
                    <div class="mt-6 flex items-center justify-between gap-2 border-t border-stone-200 pt-4">
                        <button type="button"
                                @click="moveForm(-1)"
                                :disabled="currentFormIndex <= 0"
                                class="min-h-11 border border-stone-300 bg-white px-3 py-2 text-xs font-semibold text-stone-800 transition hover:bg-stone-100 disabled:opacity-40 sm:px-3.5">
                            &larr; <span class="hidden sm:inline">Bentuk </span>Sebelumnya
                        </button>
                        <span class="text-xs tabular-nums text-stone-500"
                              x-text="(currentFormIndex + 1) + ' / ' + verbForms.length"></span>
                        <button type="button"
                                @click="moveForm(1)"
                                :disabled="currentFormIndex >= verbForms.length - 1"
                                class="min-h-11 border border-stone-300 bg-white px-3 py-2 text-xs font-semibold text-stone-800 transition hover:bg-stone-100 disabled:opacity-40 sm:px-3.5">
                            <span class="hidden sm:inline">Bentuk </span>Berikutnya &rarr;
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- TAB 2: KATA SIFAT い & な -->
    <section x-show="activeTab === 'adjectives'" x-cloak class="mt-6 space-y-6">
        <div class="grid grid-cols-3 gap-2 sm:flex sm:flex-wrap">
            <button type="button"
                    @click="adjFilter = 'all'"
                    :class="adjFilter === 'all' ? 'bg-stone-900 text-white' : 'border border-stone-300 bg-white text-stone-700 hover:bg-stone-100'"
                    class="min-h-11 px-2 py-2 text-xs font-semibold transition sm:px-3.5">
                Semua
            </button>
            <button type="button"
                    @click="adjFilter = 'i_adj'"
                    :class="adjFilter === 'i_adj' ? 'bg-stone-900 text-white' : 'border border-stone-300 bg-white text-stone-700 hover:bg-stone-100'"
                    class="min-h-11 px-2 py-2 text-xs font-semibold transition sm:px-3.5">
                Kata Sifat い
            </button>
            <button type="button"
                    @click="adjFilter = 'na_adj'"
                    :class="adjFilter === 'na_adj' ? 'bg-stone-900 text-white' : 'border border-stone-300 bg-white text-stone-700 hover:bg-stone-100'"
                    class="min-h-11 px-2 py-2 text-xs font-semibold transition sm:px-3.5">
                Kata Sifat な
            </button>
        </div>

        <template x-for="adjKey in visibleAdjKeys" :key="adjKey">
            <article class="border border-stone-300 bg-white p-4 sm:p-6">
                <h2 class="font-jp text-xl font-extrabold text-stone-900 sm:text-2xl" x-text="adjectives[adjKey].name"></h2>
                <p class="mt-1.5 text-sm leading-relaxed text-stone-600" x-text="adjectives[adjKey].description"></p>

                <div class="mt-4 border-l-2 border-red-800 bg-[#f6f2ea] px-3.5 py-3 font-jp text-xs leading-relaxed text-stone-800 sm:px-4"
                     x-text="adjectives[adjKey].exception"></div>

                <!-- Pola Perubahan -->
                <div class="mt-5">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-stone-500">Pola Perubahan</h3>

                    <!-- Tampilan HP: kartu ringkas tanpa scroll menyamping -->
                    <ul class="mt-2 divide-y divide-stone-200 border-y border-stone-300 sm:hidden">
                        <template x-for="(row, rIdx) in adjectives[adjKey].rows" :key="'mr-' + rIdx">
                            <li class="min-w-0 py-3">
                                <div class="flex flex-wrap items-baseline justify-between gap-x-2 gap-y-0.5">
                                    <span class="text-sm font-bold text-stone-900" x-text="row.form"></span>
                                    <span class="text-xs text-stone-500" x-text="row.meaning"></span>
                                </div>
                                <p class="mt-1 font-jp text-xs wrap-anywhere text-stone-600" x-text="row.rule"></p>
                                <div class="mt-2 grid grid-cols-1 gap-2 bg-[#fbf9f4] p-2.5 text-xs min-[380px]:grid-cols-2">
                                    <div class="min-w-0">
                                        <span class="block text-[11px] text-stone-500">Sopan</span>
                                        <span class="block font-jp font-semibold wrap-anywhere text-red-900" x-text="row.polite"></span>
                                    </div>
                                    <div class="min-w-0">
                                        <span class="block text-[11px] text-stone-500">Biasa</span>
                                        <span class="block font-jp font-semibold wrap-anywhere text-stone-800" x-text="row.plain"></span>
                                    </div>
                                </div>
                            </li>
                        </template>
                    </ul>

                    <!-- Tampilan Tablet / Laptop: tabel -->
                    <div class="mt-2 hidden overflow-x-auto sm:block">
                        <table class="w-full min-w-[36rem] border-y border-stone-300 text-left text-sm">
                            <thead class="border-b border-stone-300 bg-[#fbf9f4] text-xs text-stone-500">
                                <tr>
                                    <th class="py-2 pr-3 pl-2 font-semibold">Bentuk</th>
                                    <th class="py-2 pr-3 font-semibold">Aturan</th>
                                    <th class="py-2 pr-3 font-semibold text-red-800">Bentuk Sopan</th>
                                    <th class="py-2 pr-3 font-semibold">Bentuk Biasa</th>
                                    <th class="py-2 pr-2 font-semibold">Arti</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-stone-200">
                                <template x-for="(row, rIdx) in adjectives[adjKey].rows" :key="rIdx">
                                    <tr class="hover:bg-[#fbf9f4]">
                                        <td class="py-2.5 pr-3 pl-2 font-semibold text-stone-900" x-text="row.form"></td>
                                        <td class="py-2.5 pr-3 font-jp text-xs text-stone-700" x-text="row.rule"></td>
                                        <td class="py-2.5 pr-3 font-jp font-semibold text-red-900" x-text="row.polite"></td>
                                        <td class="py-2.5 pr-3 font-jp text-stone-800" x-text="row.plain"></td>
                                        <td class="py-2.5 pr-2 text-xs text-stone-600" x-text="row.meaning"></td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Contoh Kata Sifat -->
                <div class="mt-6">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-stone-500">Contoh Perubahan Kata</h3>

                    <!-- Tampilan HP: grid 2x2 per kata -->
                    <ul class="mt-2 divide-y divide-stone-200 border-y border-stone-300 sm:hidden">
                        <template x-for="(ex, eIdx) in adjectives[adjKey].examples" :key="'me-' + eIdx">
                            <li class="min-w-0 py-3">
                                <div class="flex flex-wrap items-baseline justify-between gap-x-2 gap-y-0.5">
                                    <span class="font-jp text-base font-bold wrap-anywhere text-stone-900" x-text="ex.word"></span>
                                    <span class="text-xs text-stone-500" x-text="ex.meaning"></span>
                                </div>
                                <dl class="mt-2 grid grid-cols-2 gap-x-3 gap-y-2 bg-[#fbf9f4] p-2.5 text-xs">
                                    <div class="min-w-0">
                                        <dt class="text-[11px] text-stone-500">Negatif</dt>
                                        <dd class="font-jp font-semibold wrap-anywhere text-stone-800" x-text="ex.neg"></dd>
                                    </div>
                                    <div class="min-w-0">
                                        <dt class="text-[11px] text-stone-500">Lampau</dt>
                                        <dd class="font-jp font-semibold wrap-anywhere text-stone-800" x-text="ex.past"></dd>
                                    </div>
                                    <div class="min-w-0">
                                        <dt class="text-[11px] text-stone-500">Lampau Negatif</dt>
                                        <dd class="font-jp font-semibold wrap-anywhere text-stone-800" x-text="ex.past_neg"></dd>
                                    </div>
                                    <div class="min-w-0">
                                        <dt class="text-[11px] text-stone-500">Bentuk て</dt>
                                        <dd class="font-jp font-semibold wrap-anywhere text-red-900" x-text="ex.te"></dd>
                                    </div>
                                </dl>
                            </li>
                        </template>
                    </ul>

                    <!-- Tampilan Tablet / Laptop: tabel -->
                    <div class="mt-2 hidden overflow-x-auto sm:block">
                        <table class="w-full min-w-[36rem] border-y border-stone-300 text-left text-sm">
                            <thead class="border-b border-stone-300 bg-[#fbf9f4] text-xs text-stone-500">
                                <tr>
                                    <th class="py-2 pr-3 pl-2 font-semibold">Kata Dasar</th>
                                    <th class="py-2 pr-3 font-semibold">Arti</th>
                                    <th class="py-2 pr-3 font-semibold">Negatif</th>
                                    <th class="py-2 pr-3 font-semibold">Lampau</th>
                                    <th class="py-2 pr-3 font-semibold">Lampau Negatif</th>
                                    <th class="py-2 pr-2 font-semibold">Bentuk て</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-stone-200 font-jp">
                                <template x-for="(ex, eIdx) in adjectives[adjKey].examples" :key="eIdx">
                                    <tr class="hover:bg-[#fbf9f4]">
                                        <td class="py-2.5 pr-3 pl-2 font-bold text-stone-900" x-text="ex.word"></td>
                                        <td class="py-2.5 pr-3 font-sans text-xs text-stone-600" x-text="ex.meaning"></td>
                                        <td class="py-2.5 pr-3 text-stone-800" x-text="ex.neg"></td>
                                        <td class="py-2.5 pr-3 text-stone-800" x-text="ex.past"></td>
                                        <td class="py-2.5 pr-3 text-stone-800" x-text="ex.past_neg"></td>
                                        <td class="py-2.5 pr-2 font-semibold text-red-900" x-text="ex.te"></td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </div>
            </article>
        </template>
    </section>

    <!-- TAB 3: LATIHAN CEPAT -->
    <section x-show="activeTab === 'quiz'" x-cloak class="mx-auto mt-6 max-w-3xl">
        <!-- FASE 1: PENGATURAN LATIHAN -->
        <div x-show="quizPhase === 'setup'" class="min-w-0 border border-stone-300 bg-white p-4 sm:p-6">
            <div class="flex flex-col gap-3 border-b border-stone-200 pb-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="font-serif text-xl font-extrabold text-stone-900">Atur Latihan Perubahan Kata</h2>
                    <p class="mt-0.5 text-xs text-stone-600">Pilih bentuk perubahan yang ingin dilatih dan jumlah soalnya. Pilihan jawaban dibuat mengecoh dari akar kata yang sama.</p>
                </div>
                <div class="flex flex-wrap gap-1.5">
                    <button type="button" @click="selectAllQuizTopics()"
                            class="min-h-9 border border-stone-300 bg-[#fbf9f4] px-2.5 py-1 text-xs font-semibold text-stone-800 hover:border-stone-500">
                        Pilih Semua
                    </button>
                    <button type="button" @click="selectOnlyVerbs()"
                            class="min-h-9 border border-stone-300 bg-[#fbf9f4] px-2.5 py-1 text-xs font-semibold text-stone-800 hover:border-stone-500">
                        Hanya Kata Kerja
                    </button>
                    <button type="button" @click="selectOnlyAdjectives()"
                            class="min-h-9 border border-stone-300 bg-[#fbf9f4] px-2.5 py-1 text-xs font-semibold text-stone-800 hover:border-stone-500">
                        Hanya Kata Sifat
                    </button>
                    <button type="button" @click="clearQuizTopics()"
                            class="min-h-9 border border-stone-300 bg-white px-2.5 py-1 text-xs font-semibold text-stone-500 hover:text-stone-900">
                        Kosongkan
                    </button>
                </div>
            </div>

            <!-- Pilihan Bentuk Kata Kerja -->
            <div class="mt-5">
                <div class="flex items-baseline justify-between gap-2">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-stone-500">Bentuk Kata Kerja</h3>
                    <span class="text-xs text-stone-500" x-text="selectedQuizVerbSlugs.length + ' dipilih'"></span>
                </div>
                <div class="mt-2.5 grid grid-cols-1 gap-1.5 min-[420px]:grid-cols-2 sm:grid-cols-3">
                    <template x-for="form in verbForms" :key="'qf-' + form.slug">
                        <button type="button"
                                @click="toggleQuizVerbSlug(form.slug)"
                                :aria-pressed="selectedQuizVerbSlugs.includes(form.slug)"
                                :class="selectedQuizVerbSlugs.includes(form.slug)
                                    ? 'border-stone-900 bg-stone-900 text-white'
                                    : 'border-stone-300 bg-[#fbf9f4] text-stone-700 hover:border-stone-500'"
                                class="min-h-10 min-w-0 border px-3 py-2 text-left font-jp text-xs font-semibold wrap-anywhere transition"
                                x-text="form.name"></button>
                    </template>
                    <button type="button"
                            @click="quizIncludeSpecial = !quizIncludeSpecial"
                            :aria-pressed="quizIncludeSpecial"
                            :class="quizIncludeSpecial
                                ? 'border-red-800 bg-red-800 text-white'
                                : 'border-stone-300 bg-[#fbf9f4] text-stone-700 hover:border-stone-500'"
                            class="min-h-10 min-w-0 border px-3 py-2 text-left text-xs font-semibold transition">
                        Kata Kerja Spesial
                    </button>
                    <button type="button"
                            @click="quizIncludeArimasu = !quizIncludeArimasu"
                            :aria-pressed="quizIncludeArimasu"
                            :class="quizIncludeArimasu
                                ? 'border-red-800 bg-red-800 text-white'
                                : 'border-stone-300 bg-[#fbf9f4] text-stone-700 hover:border-stone-500'"
                            class="min-h-10 min-w-0 border px-3 py-2 text-left font-jp text-xs font-semibold transition">
                        あります・います
                    </button>
                </div>

                <!-- Filter Kelompok Kata Kerja -->
                <div x-show="selectedQuizVerbSlugs.length > 0" class="mt-4">
                    <span class="block text-xs font-bold uppercase tracking-wider text-stone-500">Kelompok Kata Kerja</span>
                    <div class="mt-2 grid grid-cols-2 gap-1.5 sm:flex sm:flex-wrap">
                        <button type="button"
                                @click="quizVerbGroup = 0"
                                :class="quizVerbGroup === 0 ? 'border-stone-900 bg-stone-900 text-white' : 'border-stone-300 bg-white text-stone-700'"
                                class="min-h-9 border px-3 py-1.5 text-xs font-semibold">
                            Semua Kelompok
                        </button>
                        <template x-for="gNum in [1, 2, 3]" :key="'qg-' + gNum">
                            <button type="button"
                                    @click="quizVerbGroup = gNum"
                                    :class="quizVerbGroup === gNum ? 'border-stone-900 bg-stone-900 text-white' : 'border-stone-300 bg-white text-stone-700'"
                                    class="min-h-9 border px-3 py-1.5 text-xs font-semibold"
                                    x-text="'Kelompok ' + gNum"></button>
                        </template>
                    </div>
                </div>
            </div>

            <!-- Pilihan Kata Sifat -->
            <div class="mt-5 border-t border-stone-200 pt-4">
                <h3 class="text-xs font-bold uppercase tracking-wider text-stone-500">Kata Sifat</h3>
                <div class="mt-2 grid grid-cols-2 gap-2 sm:flex sm:flex-wrap">
                    <button type="button"
                            @click="quizIncludeIAdj = !quizIncludeIAdj"
                            :aria-pressed="quizIncludeIAdj"
                            :class="quizIncludeIAdj
                                ? 'border-stone-900 bg-stone-900 text-white'
                                : 'border-stone-300 bg-[#fbf9f4] text-stone-700 hover:border-stone-500'"
                            class="min-h-10 border px-4 py-2 text-xs font-semibold transition">
                        Kata Sifat い
                    </button>
                    <button type="button"
                            @click="quizIncludeNaAdj = !quizIncludeNaAdj"
                            :aria-pressed="quizIncludeNaAdj"
                            :class="quizIncludeNaAdj
                                ? 'border-stone-900 bg-stone-900 text-white'
                                : 'border-stone-300 bg-[#fbf9f4] text-stone-700 hover:border-stone-500'"
                            class="min-h-10 border px-4 py-2 text-xs font-semibold transition">
                        Kata Sifat な
                    </button>
                </div>
            </div>

            <!-- Jumlah Soal -->
            <div class="mt-5 border-t border-stone-200 pt-4">
                <div class="flex flex-wrap items-baseline justify-between gap-2">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-stone-500">Jumlah Soal</h3>
                    <span class="text-xs tabular-nums text-stone-600">
                        Bank soal terpilih: <strong class="text-stone-900" x-text="availableQuizCount"></strong> soal
                    </span>
                </div>
                <div class="mt-2 grid grid-cols-3 gap-2 sm:flex sm:flex-wrap">
                    <template x-for="cnt in [5, 10, 15, 20, 30, 0]" :key="'qc-' + cnt">
                        <button type="button"
                                @click="quizLimit = cnt"
                                :class="quizLimit === cnt
                                    ? 'border-red-800 bg-red-800 text-white'
                                    : 'border-stone-300 bg-white text-stone-700 hover:bg-stone-100'"
                                class="min-h-10 border px-3.5 py-2 text-xs font-semibold tabular-nums transition"
                                x-text="cnt === 0 ? 'Semua' : (cnt + ' Soal')"></button>
                    </template>
                </div>
            </div>

            <!-- Tombol Mulai -->
            <div class="mt-6 flex flex-col gap-3 border-t border-stone-200 pt-4 sm:flex-row sm:items-center sm:justify-between">
                <p x-show="availableQuizCount === 0" class="text-xs font-semibold text-red-800">
                    Pilih minimal satu materi di atas untuk memulai latihan.
                </p>
                <p x-show="availableQuizCount > 0" class="text-xs text-stone-600">
                    Akan mengerjakan <strong class="text-stone-900" x-text="quizLimit === 0 ? availableQuizCount : Math.min(quizLimit, availableQuizCount)"></strong> soal acak.
                </p>
                <button type="button"
                        @click="startQuiz()"
                        :disabled="availableQuizCount === 0"
                        class="min-h-11 w-full bg-red-800 px-6 py-2.5 text-sm font-semibold text-white transition hover:bg-red-900 disabled:opacity-40 sm:w-auto">
                    Mulai Latihan &rarr;
                </button>
            </div>
        </div>

        <!-- FASE 2: MENGERJAKAN SOAL -->
        <div x-show="quizPhase === 'playing'" x-cloak class="min-w-0 border border-stone-300 bg-white p-4 sm:p-8">
            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-stone-200 pb-3">
                <div class="text-xs font-semibold tabular-nums text-stone-600">
                    Soal <strong class="text-stone-900" x-text="quizIndex + 1"></strong> / <span x-text="quizQuestions.length"></span>
                    <span class="mx-1.5 text-stone-300">|</span>
                    Benar: <strong class="text-red-800" x-text="quizScore"></strong>
                </div>
                <button type="button"
                        @click="quizPhase = 'setup'"
                        class="min-h-9 border border-stone-300 bg-[#fbf9f4] px-3 py-1 text-xs font-semibold text-stone-700 hover:text-stone-900">
                    Ubah Pengaturan
                </button>
            </div>

            <!-- Progress bar -->
            <div class="mt-3 h-1.5 w-full bg-stone-200">
                <div class="h-full bg-red-800 transition-all duration-200"
                     :style="'width: ' + (quizQuestions.length ? (((quizIndex + 1) / quizQuestions.length) * 100) : 0) + '%'"></div>
            </div>

            <template x-if="quizQuestion">
                <div class="mt-5 min-w-0">
                    <p class="text-xs font-semibold uppercase tracking-wider text-stone-500" x-text="quizQuestion.category"></p>
                    <div class="mt-2 font-jp text-2xl font-extrabold wrap-anywhere text-stone-900 sm:text-3xl" x-text="quizQuestion.prompt"></div>
                    <p class="mt-1.5 text-sm text-stone-600">
                        Ubah ke: <strong class="font-jp text-red-800" x-text="quizQuestion.targetForm"></strong>
                        <span class="text-stone-400">·</span>
                        <span x-text="quizQuestion.meaning"></span>
                    </p>

                    <div class="mt-6 grid grid-cols-1 gap-2.5 sm:grid-cols-2">
                        <template x-for="(opt, oIdx) in quizQuestion.options" :key="quizIndex + '-' + oIdx">
                            <button type="button"
                                    @click="answerQuiz(opt)"
                                    :disabled="quizSelected !== null"
                                    :class="quizOptionClass(opt)"
                                    class="min-h-12 min-w-0 border px-4 py-3 text-left font-jp text-sm font-semibold wrap-anywhere transition">
                                <span x-text="opt"></span>
                            </button>
                        </template>
                    </div>

                    <div x-show="quizSelected !== null" x-cloak class="mt-5 flex flex-col gap-3 border-t border-stone-200 pt-4 sm:flex-row sm:items-center sm:justify-between">
                        <p class="text-sm font-semibold wrap-anywhere"
                           :class="quizSelected === quizQuestion.answer ? 'text-emerald-800' : 'text-red-800'">
                            <span x-show="quizSelected === quizQuestion.answer">Benar!</span>
                            <span x-show="quizSelected !== quizQuestion.answer">
                                Kurang tepat. Jawaban benar: <span class="font-jp underline" x-text="quizQuestion.answer"></span>
                            </span>
                        </p>
                        <button type="button"
                                @click="nextQuizQuestion()"
                                class="min-h-11 w-full bg-red-800 px-5 py-2 text-xs font-semibold text-white hover:bg-red-900 sm:w-auto">
                            <span x-text="quizIndex + 1 >= quizQuestions.length ? 'Lihat Hasil →' : 'Soal Berikutnya →'"></span>
                        </button>
                    </div>
                </div>
            </template>
        </div>

        <!-- FASE 3: HASIL LATIHAN -->
        <div x-show="quizPhase === 'result'" x-cloak class="min-w-0 border border-stone-300 bg-white p-4 sm:p-8">
            <div class="border-b border-stone-200 pb-5 text-center">
                <p class="text-xs font-bold uppercase tracking-wider text-stone-500">Latihan Selesai</p>
                <div class="mt-2 font-serif text-4xl font-extrabold tabular-nums text-stone-900">
                    <span class="text-red-800" x-text="quizScore"></span> / <span x-text="quizQuestions.length"></span>
                </div>
                <p class="mt-1 text-sm text-stone-600">
                    Akurasi: <strong class="tabular-nums text-stone-900" x-text="quizQuestions.length ? Math.round((quizScore / quizQuestions.length) * 100) + '%' : '0%'"></strong>
                </p>
                <div class="mt-5 flex flex-col gap-2.5 sm:flex-row sm:justify-center">
                    <button type="button"
                            @click="startQuiz()"
                            class="min-h-11 bg-red-800 px-5 py-2 text-sm font-semibold text-white hover:bg-red-900">
                        Ulangi Latihan (Soal Acak Baru)
                    </button>
                    <button type="button"
                            @click="quizPhase = 'setup'"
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
                                <span class="font-jp text-xs font-semibold text-red-800" x-text="m.targetForm"></span>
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
function conjugationApp(data) {
    const allVerbSlugs = (data.verb_forms || []).map(f => f.slug);

    return {
        verbGroups: data.verb_groups || [],
        specialVerbs: data.special_verbs || [],
        arimasuImasu: data.arimasu_imasu || { rows: [] },
        verbForms: data.verb_forms || [],
        adjectives: data.adjectives || {},
        activeTab: 'verbs',
        showGroupGuide: false,
        showSpecialVerbs: false,
        selectedSlug: (data.verb_forms && data.verb_forms[0]) ? data.verb_forms[0].slug : '',
        selectedGroup: 0,
        hideAnswers: false,
        revealedRows: {},
        adjFilter: 'all',

        // Quiz settings & state
        quizPhase: 'setup',
        selectedQuizVerbSlugs: [...allVerbSlugs],
        quizIncludeSpecial: true,
        quizIncludeArimasu: true,
        quizVerbGroup: 0,
        quizIncludeIAdj: true,
        quizIncludeNaAdj: true,
        quizLimit: 10,
        quizQuestions: [],
        quizIndex: 0,
        quizSelected: null,
        quizScore: 0,
        quizMistakes: [],

        get currentFormIndex() {
            return this.verbForms.findIndex(f => f.slug === this.selectedSlug);
        },

        get currentForm() {
            return this.verbForms.find(f => f.slug === this.selectedSlug) || this.verbForms[0] || null;
        },

        get filteredFormGroups() {
            if (!this.currentForm) return [];
            if (this.selectedGroup === 0) return this.currentForm.groups;
            return this.currentForm.groups.filter(g => g.group === this.selectedGroup);
        },

        get visibleAdjKeys() {
            if (this.adjFilter === 'all') return ['i_adj', 'na_adj'];
            return [this.adjFilter];
        },

        get availableQuizCount() {
            return this.buildQuizPool().length;
        },

        get quizQuestion() {
            return this.quizQuestions[this.quizIndex] || null;
        },

        groupLabel(num) {
            const labels = {
                1: 'Kelompok 1 (Godan)',
                2: 'Kelompok 2 (Ichidan)',
                3: 'Kelompok 3 (Tidak Beraturan)',
            };
            return labels[num] || ('Kelompok ' + num);
        },

        selectForm(slug) {
            this.selectedSlug = slug;
            this.revealedRows = {};
        },

        moveForm(delta) {
            const next = this.currentFormIndex + delta;
            if (next >= 0 && next < this.verbForms.length) {
                this.selectForm(this.verbForms[next].slug);
            }
        },

        toggleHideAnswers() {
            this.hideAnswers = !this.hideAnswers;
            this.revealedRows = {};
        },

        revealRow(groupNum, idx) {
            this.revealedRows[groupNum + '-' + idx] = true;
        },

        isRevealed(groupNum, idx) {
            return Boolean(this.revealedRows[groupNum + '-' + idx]);
        },

        openQuiz() {
            this.activeTab = 'quiz';
        },

        toggleQuizVerbSlug(slug) {
            if (this.selectedQuizVerbSlugs.includes(slug)) {
                this.selectedQuizVerbSlugs = this.selectedQuizVerbSlugs.filter(s => s !== slug);
            } else {
                this.selectedQuizVerbSlugs = [...this.selectedQuizVerbSlugs, slug];
            }
        },

        selectAllQuizTopics() {
            this.selectedQuizVerbSlugs = this.verbForms.map(f => f.slug);
            this.quizIncludeSpecial = true;
            this.quizIncludeArimasu = true;
            this.quizVerbGroup = 0;
            this.quizIncludeIAdj = true;
            this.quizIncludeNaAdj = true;
        },

        selectOnlyVerbs() {
            this.selectedQuizVerbSlugs = this.verbForms.map(f => f.slug);
            this.quizIncludeSpecial = true;
            this.quizIncludeArimasu = true;
            this.quizIncludeIAdj = false;
            this.quizIncludeNaAdj = false;
        },

        selectOnlyAdjectives() {
            this.selectedQuizVerbSlugs = [];
            this.quizIncludeSpecial = false;
            this.quizIncludeArimasu = false;
            this.quizIncludeIAdj = true;
            this.quizIncludeNaAdj = true;
        },

        clearQuizTopics() {
            this.selectedQuizVerbSlugs = [];
            this.quizIncludeSpecial = false;
            this.quizIncludeArimasu = false;
            this.quizIncludeIAdj = false;
            this.quizIncludeNaAdj = false;
        },

        cleanQuizValue(raw) {
            return String(raw || '')
                .replace(/（[^）]*）/g, '')
                .replace(/\([^)]*\)/g, '')
                .split('/')[0]
                .trim();
        },

        shuffle(arr) {
            const copy = [...arr];
            for (let i = copy.length - 1; i > 0; i--) {
                const j = Math.floor(Math.random() * (i + 1));
                [copy[i], copy[j]] = [copy[j], copy[i]];
            }
            return copy;
        },

        buildAllVerbLookup() {
            const byDict = {};
            const addForm = (dict, val) => {
                const clean = this.cleanQuizValue(val);
                if (!dict || !clean) return;
                if (!byDict[dict]) byDict[dict] = new Set();
                byDict[dict].add(clean);
            };
            for (const form of this.verbForms) {
                for (const grp of form.groups) {
                    for (const ex of grp.examples) {
                        addForm(ex.dict, ex.result);
                        addForm(ex.dict, ex.dict);
                    }
                }
            }
            for (const sec of this.specialVerbs) {
                for (const item of sec.items) {
                    addForm(item.dict, item.dict);
                    addForm(item.dict, item.te);
                    addForm(item.dict, item.nai);
                }
            }
            for (const row of (this.arimasuImasu.rows || [])) {
                addForm('ある', row.arimasu);
                addForm('いる', row.imasu);
            }
            return byDict;
        },

        buildQuizPool() {
            const pool = [];

            // 1. 13 Bentuk Kata Kerja
            for (const form of this.verbForms) {
                if (!this.selectedQuizVerbSlugs.includes(form.slug)) continue;
                for (const grp of form.groups) {
                    if (this.quizVerbGroup !== 0 && grp.group !== this.quizVerbGroup) continue;
                    for (const ex of grp.examples) {
                        const answer = this.cleanQuizValue(ex.result);
                        if (!answer) continue;
                        pool.push({
                            type: 'verb',
                            formSlug: form.slug,
                            group: grp.group,
                            masu: ex.masu,
                            dict: ex.dict,
                            category: 'Kata Kerja · Kelompok ' + grp.group,
                            prompt: ex.masu + '（' + ex.dict + '）',
                            targetForm: form.name,
                            meaning: this.cleanQuizValue(ex.meaning) || ex.meaning,
                            answer,
                        });
                    }
                }
            }

            // 2. Kata Kerja Spesial
            if (this.quizIncludeSpecial) {
                for (const sec of this.specialVerbs) {
                    const groupGuess = sec.id === 'group2-i' ? 2 : 1;
                    for (const item of sec.items) {
                        const targets = [
                            { slug: 'kamus', label: 'Bentuk Kamus', val: item.dict },
                            { slug: 'te', label: 'Bentuk て', val: item.te },
                            { slug: 'nai', label: 'Bentuk ない', val: item.nai },
                        ];
                        for (const t of targets) {
                            const answer = this.cleanQuizValue(t.val);
                            if (!answer) continue;
                            pool.push({
                                type: 'verb',
                                formSlug: t.slug,
                                group: groupGuess,
                                masu: item.masu,
                                dict: item.dict,
                                category: 'Kata Kerja Spesial',
                                prompt: item.masu + '（' + item.kanji + '）',
                                targetForm: t.label,
                                meaning: this.cleanQuizValue(item.meaning) || item.meaning,
                                answer,
                            });
                        }
                    }
                }
            }

            // 3. あります & います
            if (this.quizIncludeArimasu && this.arimasuImasu.rows) {
                for (const row of this.arimasuImasu.rows) {
                    const aAns = this.cleanQuizValue(row.arimasu);
                    const iAns = this.cleanQuizValue(row.imasu);
                    if (aAns && aAns !== 'あります') {
                        pool.push({
                            type: 'arimasu',
                            formSlug: 'arimasu',
                            group: 1,
                            masu: 'あります',
                            dict: 'ある',
                            category: 'Khusus あります・います',
                            prompt: 'あります（benda mati）',
                            targetForm: row.form,
                            meaning: row.meaning,
                            answer: aAns,
                        });
                    }
                    if (iAns && iAns !== 'います') {
                        pool.push({
                            type: 'imasu',
                            formSlug: 'imasu',
                            group: 2,
                            masu: 'います',
                            dict: 'いる',
                            category: 'Khusus あります・います',
                            prompt: 'います（makhluk hidup）',
                            targetForm: row.form,
                            meaning: row.meaning,
                            answer: iAns,
                        });
                    }
                }
            }

            // 4. Kata Sifat い & な
            const adjForms = [
                { key: 'neg', label: 'Bentuk Negatif (Biasa)' },
                { key: 'past', label: 'Bentuk Lampau (Biasa)' },
                { key: 'past_neg', label: 'Bentuk Lampau Negatif (Biasa)' },
                { key: 'te', label: 'Bentuk て' },
            ];
            const enabledAdj = [];
            if (this.quizIncludeIAdj) enabledAdj.push('i_adj');
            if (this.quizIncludeNaAdj) enabledAdj.push('na_adj');

            for (const adjKey of enabledAdj) {
                const adj = this.adjectives[adjKey];
                if (!adj) continue;
                for (const ex of adj.examples) {
                    const cleanWord = this.cleanQuizValue(ex.word);
                    for (const f of adjForms) {
                        pool.push({
                            type: 'adj',
                            adjKey,
                            baseWord: cleanWord,
                            adjExample: ex,
                            formSlug: f.key,
                            category: adj.name,
                            prompt: cleanWord,
                            targetForm: f.label,
                            meaning: ex.meaning,
                            answer: this.cleanQuizValue(ex[f.key]),
                        });
                    }
                }
            }

            return pool;
        },

        generateTrickyDistractors(item, verbLookup, pool) {
            const answer = item.answer;
            const priority = [];
            const secondary = [];

            const pushUnique = (list, val) => {
                const v = this.cleanQuizValue(val);
                if (!v || v === answer) return;
                if (!priority.includes(v) && !secondary.includes(v)) {
                    list.push(v);
                }
            };

            if (item.type === 'arimasu' || item.type === 'imasu') {
                const traps = item.type === 'arimasu'
                    ? ['あらない', 'あらなかった', 'ありない', 'あいて', 'あいた', 'ない', 'なかった', 'ある', 'あって', 'あった', 'ありません', 'ありませんでした', 'いない', 'いなかった']
                    : ['いらない', 'いらなかった', 'いって', 'いった', 'いない', 'いなかった', 'いる', 'いて', 'いた', 'いません', 'いませんでした', 'ない', 'なかった'];
                for (const t of this.shuffle(traps)) pushUnique(priority, t);
            } else if (item.type === 'adj') {
                const w = item.baseWord;
                const ex = item.adjExample;
                // Bentuk lain dari kata sifat yang sama
                for (const k of ['neg', 'past', 'past_neg', 'te']) {
                    pushUnique(secondary, ex[k]);
                }
                if (w === 'いい') {
                    for (const t of this.shuffle(['いくない', 'いかった', 'いくなかった', 'いくて', 'いいじゃない', 'いいだった', 'いいで', 'よくない', 'よかった', 'よくなかった', 'よくて'])) {
                        pushUnique(priority, t);
                    }
                } else if (item.adjKey === 'i_adj') {
                    const stem = w.slice(0, -1);
                    const trapsByForm = {
                        neg: [w + 'じゃない', stem + 'かない', w + 'ない', stem + 'くなかった'],
                        past: [w + 'だった', stem + 'かいた', stem + 'くた', stem + 'くて'],
                        past_neg: [w + 'じゃなかった', stem + 'くないだった', stem + 'かなかった', stem + 'くない'],
                        te: [w + 'で', stem + 'いて', stem + 'って', stem + 'くって'],
                    };
                    for (const t of (trapsByForm[item.formSlug] || [])) pushUnique(priority, t);
                    for (const t of [w + 'じゃない', w + 'だった', stem + 'くない', stem + 'かった', stem + 'くて']) pushUnique(secondary, t);
                } else {
                    const stemNoI = w.endsWith('い') ? w.slice(0, -1) : w;
                    const trapsByForm = {
                        neg: [stemNoI + 'くない', w + 'くない', w + 'ない', w + 'じゃなかった'],
                        past: [stemNoI + 'かった', w + 'かった', w + 'だた', w + 'で'],
                        past_neg: [stemNoI + 'くなかった', w + 'くなかった', w + 'じゃないだった', w + 'じゃない'],
                        te: [stemNoI + 'くて', w + 'くて', w + 'て', w + 'だて'],
                    };
                    for (const t of (trapsByForm[item.formSlug] || [])) pushUnique(priority, t);
                    for (const t of [w + 'くない', w + 'かった', w + 'じゃない', w + 'だった', w + 'で']) pushUnique(secondary, t);
                }
            } else {
                // Kata kerja: buat pengecoh dari akar kata yang sama
                const masuStem = (item.masu || '').replace(/ます$/, '');
                const root = masuStem.length > 1 ? masuStem.slice(0, -1) : masuStem;
                const dict = item.dict || '';
                const dictRoot = dict.length > 1 ? dict.slice(0, -1) : dict;

                // Pengecoh jebakan khusus per kata / bentuk
                if (dict === 'いく') {
                    for (const t of ['いいて', 'いいた', 'いきない', 'いけろ', 'いける', 'いこう', 'いかせる', 'いかれる']) pushUnique(priority, t);
                } else if (dict === 'ある') {
                    for (const t of ['あらない', 'ありない', 'あいて', 'あいた', 'あらなかった', 'あって', 'あった']) pushUnique(priority, t);
                } else if (dict.endsWith('する')) {
                    const prefix = dict.slice(0, -2);
                    for (const t of [prefix + 'しられる', prefix + 'すれる', prefix + 'すない', prefix + 'すろう', prefix + 'すろ', prefix + 'しない', prefix + 'して', prefix + 'した', prefix + 'される', prefix + 'させる', prefix + 'できる']) {
                        pushUnique(priority, t);
                    }
                } else if (dict === 'くる') {
                    for (const t of ['きない', 'きられる', 'きよう', 'きろ', 'くろ', 'きさせる', 'こない', 'こられる', 'こよう', 'こい', 'きて', 'きた']) {
                        pushUnique(priority, t);
                    }
                } else {
                    const byForm = {
                        te: [root + 'って', root + 'んで', root + 'いて', root + 'いで', root + 'して', masuStem + 'て', dictRoot + 'て', dictRoot + 'って'],
                        ta: [root + 'った', root + 'んだ', root + 'いた', root + 'いだ', root + 'した', masuStem + 'た', dictRoot + 'た', dictRoot + 'った'],
                        nai: [masuStem + 'ない', root + 'らない', root + 'わない', root + 'あない', dict + 'ない', dictRoot + 'ない', dictRoot + 'らない'],
                        kamus: [masuStem + 'る', root + 'う', root + 'く', root + 'す', root + 'つ', root + 'む', root + 'ぶ', root + 'る'],
                        kanou: [masuStem + 'られる', masuStem + 'れる', root + 'られる', root + 'れる', root + 'える', root + 'ける', root + 'せる', dictRoot + 'れる'],
                        ikou: [masuStem + 'よう', root + 'ろう', root + 'おう', root + 'こう', root + 'もう', dictRoot + 'よう', dictRoot + 'ろう'],
                        meirei: [masuStem + 'ろ', root + 'れ', root + 'え', root + 'け', root + 'め', dictRoot + 'ろ', dictRoot + 'れ'],
                        kinshi: [masuStem + 'な', root + 'るな', dictRoot + 'な', masuStem + 'るな', root + 'うな'],
                        jouken: [masuStem + 'れば', masuStem + 'ば', root + 'れば', root + 'えば', root + 'けば', dictRoot + 'ば', dictRoot + 'れば'],
                        ukemi: [masuStem + 'られる', root + 'られる', root + 'れる', root + 'される', dictRoot + 'られる', dictRoot + 'れる'],
                        shieki: [masuStem + 'させる', masuStem + 'せる', root + 'させる', root + 'せる', root + 'わせる', dictRoot + 'させる'],
                        'shieki-ukemi': [masuStem + 'させられる', root + 'させられる', root + 'せられる', root + 'される', root + 'らされる', root + 'わされる'],
                        kenjougo: ['お' + masuStem + 'します', 'ご' + masuStem + 'します', 'お' + masuStem + 'いたします', masuStem + 'まいります', masuStem + 'もうします'],
                    };
                    for (const t of this.shuffle(byForm[item.formSlug] || [])) {
                        pushUnique(priority, t);
                    }
                }

                // Bentuk lain yang valid dari kata kerja yang sama
                if (verbLookup[dict]) {
                    for (const v of this.shuffle([...verbLookup[dict]])) {
                        pushUnique(secondary, v);
                    }
                }
            }

            const distractors = [];
            for (const c of priority) {
                if (distractors.length >= 3) break;
                distractors.push(c);
            }
            for (const c of secondary) {
                if (distractors.length >= 3) break;
                distractors.push(c);
            }
            // Fallback terakhir jika masih kurang dari 3
            if (distractors.length < 3) {
                const sameForm = this.shuffle(
                    pool.filter(p => p.formSlug === item.formSlug && p.answer !== answer).map(p => p.answer)
                );
                for (const c of sameForm) {
                    if (distractors.length >= 3) break;
                    if (!distractors.includes(c)) distractors.push(c);
                }
            }

            return distractors.slice(0, 3);
        },

        startQuiz() {
            const pool = this.buildQuizPool();
            if (pool.length === 0) return;

            const verbLookup = this.buildAllVerbLookup();
            const shuffled = this.shuffle(pool);
            const targetCount = this.quizLimit === 0 ? shuffled.length : Math.min(this.quizLimit, shuffled.length);

            this.quizQuestions = shuffled.slice(0, targetCount).map(item => {
                const distractors = this.generateTrickyDistractors(item, verbLookup, pool);
                const options = this.shuffle([item.answer, ...distractors]);
                return { ...item, options };
            });

            this.quizIndex = 0;
            this.quizSelected = null;
            this.quizScore = 0;
            this.quizMistakes = [];
            this.quizPhase = 'playing';
        },

        answerQuiz(opt) {
            if (this.quizSelected !== null || !this.quizQuestion) return;
            this.quizSelected = opt;
            if (opt === this.quizQuestion.answer) {
                this.quizScore++;
            } else {
                this.quizMistakes.push({
                    prompt: this.quizQuestion.prompt,
                    targetForm: this.quizQuestion.targetForm,
                    chosen: opt,
                    answer: this.quizQuestion.answer,
                });
            }
        },

        nextQuizQuestion() {
            if (this.quizIndex + 1 >= this.quizQuestions.length) {
                this.quizPhase = 'result';
                return;
            }
            this.quizIndex++;
            this.quizSelected = null;
        },

        quizOptionClass(opt) {
            if (this.quizSelected === null) {
                return 'border-stone-300 bg-[#fbf9f4] text-stone-900 hover:border-red-800 hover:bg-white';
            }
            if (opt === this.quizQuestion.answer) {
                return 'border-emerald-700 bg-emerald-50 text-emerald-900';
            }
            if (opt === this.quizSelected) {
                return 'border-red-800 bg-red-50 text-red-900';
            }
            return 'border-stone-200 bg-stone-50 text-stone-400';
        }
    };
}
</script>
@endsection
