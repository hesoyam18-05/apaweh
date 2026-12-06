@extends('layouts.app')

@section('title', 'Tanggal, Bulan, Tahun & Satuan — JFT-Basic')

@section('content')
<div class="mx-auto max-w-6xl px-4 py-6 sm:px-6 sm:py-10 lg:px-8"
     x-data="countersApp({{ \Illuminate\Support\Js::from($countersData) }})">

    <!-- Header -->
    <div class="border-b border-stone-300 pb-6">
        <div class="flex items-center gap-2 text-xs font-semibold text-stone-500">
            <a href="{{ route('home') }}" class="hover:text-red-800 hover:underline">Beranda</a>
            <span>/</span>
            <span class="text-red-800">Tanggal &amp; Satuan</span>
        </div>
        <div class="mt-2 flex flex-col gap-3 md:flex-row md:items-end md:justify-between">
            <div>
                <h1 class="text-2xl font-extrabold text-stone-900 sm:text-3xl">Tanggal, Bulan, Tahun &amp; Satuan</h1>
                <p class="mt-1 max-w-2xl text-sm text-stone-600">
                    Cara membaca tanggal (1–31), bulan, tahun, hari, serta satuan benda (lembar, buah, lantai, orang, batang, dan lainnya).
                </p>
            </div>
            <div class="text-xs font-medium tabular-nums text-stone-500">
                Kalender lengkap · <span x-text="counters.length"></span> satuan (助数詞)
            </div>
        </div>

        <!-- Main Tabs -->
        <div class="mt-5 -mb-6 grid grid-cols-3 gap-1 sm:flex sm:flex-wrap sm:gap-x-6 sm:gap-y-1" role="tablist" aria-label="Kategori tanggal dan satuan">
            <button type="button" role="tab"
                    @click="activeTab = 'calendar'"
                    :aria-selected="activeTab === 'calendar'"
                    :class="activeTab === 'calendar' ? 'border-red-800 text-stone-900' : 'border-transparent text-stone-500 hover:text-stone-900'"
                    class="min-h-11 border-b-2 px-1 text-center text-xs font-semibold transition sm:text-left sm:text-sm">
                <span class="sm:hidden">Tanggal &amp; Bulan</span>
                <span class="hidden sm:inline">Tanggal, Bulan &amp; Tahun</span>
            </button>
            <button type="button" role="tab"
                    @click="activeTab = 'counters'"
                    :aria-selected="activeTab === 'counters'"
                    :class="activeTab === 'counters' ? 'border-red-800 text-stone-900' : 'border-transparent text-stone-500 hover:text-stone-900'"
                    class="min-h-11 border-b-2 px-1 text-center text-xs font-semibold transition sm:text-left sm:text-sm">
                <span class="sm:hidden">Satuan (助数詞)</span>
                <span class="hidden sm:inline">Satuan Benda (助数詞)</span>
            </button>
            <button type="button" role="tab"
                    @click="activeTab = 'quiz'"
                    :aria-selected="activeTab === 'quiz'"
                    :class="activeTab === 'quiz' ? 'border-red-800 text-stone-900' : 'border-transparent text-stone-500 hover:text-stone-900'"
                    class="min-h-11 border-b-2 px-1 text-center text-xs font-semibold transition sm:text-left sm:text-sm">
                Kuis Cepat
            </button>
        </div>
    </div>

    <!-- TAB 1: TANGGAL, BULAN, TAHUN & HARI -->
    <section x-show="activeTab === 'calendar'" class="mt-6 space-y-5">
        <div class="flex flex-col gap-3 border border-stone-300 bg-[#fbf9f4] p-3.5 sm:flex-row sm:items-center sm:justify-between">
            <div class="grid grid-cols-2 gap-1.5 min-[440px]:grid-cols-3 sm:flex sm:flex-wrap">
                <template x-for="tab in [{k:'all',l:'Semua'},{k:'relative_time',l:'Hari/Bulan/Tahun Ini'},{k:'dates',l:'Tanggal'},{k:'months',l:'Bulan'},{k:'years',l:'Tahun'},{k:'weekdays',l:'Hari'},{k:'hours',l:'Jam'},{k:'minutes',l:'Menit'},{k:'durations',l:'Durasi'}]" :key="tab.k">
                    <button type="button"
                            @click="calFilter = tab.k"
                            :class="calFilter === tab.k ? 'border-stone-900 bg-stone-900 text-white' : 'border-stone-300 bg-white text-stone-700 hover:border-stone-500'"
                            class="min-h-9 border px-3 py-1.5 text-xs font-semibold transition"
                            x-text="tab.l"></button>
                </template>
            </div>
            <div class="grid grid-cols-2 gap-2 sm:flex sm:items-center">
                <button type="button"
                        @click="onlySpecialCal = !onlySpecialCal"
                        :aria-pressed="onlySpecialCal"
                        :class="onlySpecialCal ? 'border-red-800 bg-red-800 text-white' : 'border-stone-300 bg-white text-stone-700'"
                        class="min-h-9 border px-3 py-1.5 text-xs font-semibold transition">
                    Hanya Bacaan Khusus
                </button>
                <button type="button"
                        @click="toggleHideReading()"
                        :aria-pressed="hideReading"
                        :class="hideReading ? 'border-red-800 bg-red-800 text-white' : 'border-stone-300 bg-white text-stone-700'"
                        class="min-h-9 border px-3 py-1.5 text-xs font-semibold transition">
                    <span x-text="hideReading ? 'Tampilkan Bacaan' : 'Sembunyikan Bacaan'"></span>
                </button>
            </div>
        </div>

        <template x-for="calKey in visibleCalKeys" :key="calKey">
            <article class="min-w-0 border border-stone-300 bg-white p-4 sm:p-6">
                <div class="flex flex-col gap-1 border-b border-stone-200 pb-3 sm:flex-row sm:items-baseline sm:justify-between">
                    <div>
                        <p class="font-jp text-xs font-semibold text-red-800" x-text="calendar[calKey].jp"></p>
                        <h2 class="mt-0.5 text-xl font-extrabold text-stone-900 sm:text-2xl" x-text="calendar[calKey].title"></h2>
                    </div>
                    <span class="font-jp text-xs font-semibold text-stone-600" x-text="calendar[calKey].question"></span>
                </div>

                <div class="mt-3 border-l-2 border-red-800 bg-[#f6f2ea] px-3.5 py-2.5 text-xs leading-relaxed text-stone-800"
                     x-text="calendar[calKey].note"></div>

                <div class="mt-4 grid grid-cols-2 gap-2 sm:grid-cols-3 lg:grid-cols-4">
                    <template x-for="(item, idx) in filteredCalItems(calKey)" :key="calKey + '-' + idx">
                        <div class="min-w-0 border border-stone-200 bg-[#fbf9f4] p-3"
                             :class="item.special ? 'border-l-2 border-l-red-800 bg-white' : ''">
                            <div class="flex items-start justify-between gap-1">
                                <div class="flex flex-wrap items-baseline gap-1.5">
                                    <span class="font-jp text-lg font-extrabold text-stone-900" x-text="item.num"></span>
                                    <span x-show="item.special" class="text-[10px] font-bold uppercase tracking-wider text-red-800">Khusus</span>
                                </div>
                                <button type="button" @click="speakJp(item.reading)"
                                        aria-label="Dengarkan pengucapan"
                                        title="Dengarkan pengucapan"
                                        class="inline-flex h-7 w-7 shrink-0 items-center justify-center border border-stone-300 bg-white text-stone-600 transition hover:border-red-800 hover:text-red-800">
                                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 5L6 9H2v6h4l5 4V5zm4.54 3.46a5 5 0 010 7.07" />
                                    </svg>
                                </button>
                            </div>
                            <div class="mt-1">
                                <button type="button"
                                        x-show="hideReading && !isRevealed(calKey + '-' + idx)"
                                        @click="reveal(calKey + '-' + idx)"
                                        class="min-h-8 border border-dashed border-stone-400 px-2 py-0.5 text-[11px] font-medium text-stone-600">
                                    Ketuk lihat
                                </button>
                                <div x-show="!hideReading || isRevealed(calKey + '-' + idx)"
                                     class="font-jp text-sm font-bold wrap-anywhere"
                                     :class="item.special ? 'text-red-900' : 'text-stone-800'"
                                     x-text="item.reading"></div>
                            </div>
                            <div class="mt-0.5 text-xs text-stone-500 wrap-anywhere" x-text="item.meaning"></div>
                        </div>
                    </template>
                </div>
            </article>
        </template>
    </section>

    <!-- TAB 2: SATUAN (JOSUUSHI) -->
    <section x-show="activeTab === 'counters'" x-cloak class="mt-6">
        <div class="grid min-w-0 gap-5 lg:grid-cols-[260px_1fr] lg:items-start lg:gap-6">
            <!-- Pemilih Satuan di HP -->
            <div class="min-w-0 border border-stone-300 bg-[#fbf9f4] p-3 lg:hidden">
                <label for="mobile-counter-select" class="block text-xs font-bold uppercase tracking-wider text-stone-500">
                    Pilih Satuan (<span x-text="(currentCounterIndex + 1) + '/' + counters.length"></span>)
                </label>
                <div class="mt-2 flex min-w-0 items-stretch gap-2">
                    <button type="button" @click="moveCounter(-1)" :disabled="currentCounterIndex <= 0"
                            aria-label="Satuan sebelumnya"
                            class="inline-flex min-h-11 w-10 shrink-0 items-center justify-center border border-stone-300 bg-white text-base font-bold text-stone-800 disabled:opacity-35">
                        &larr;
                    </button>
                    <select id="mobile-counter-select" :value="selectedCounterSlug" @change="selectCounter($event.target.value)"
                            class="min-h-11 w-full min-w-0 max-w-full flex-1 truncate border border-stone-300 bg-white px-2.5 py-2 font-jp text-sm font-semibold text-stone-900 focus:border-red-800 focus:outline-none">
                        <template x-for="(c, idx) in counters" :key="c.slug">
                            <option :value="c.slug" x-text="String(idx + 1).padStart(2, '0') + '. ' + c.name"></option>
                        </template>
                    </select>
                    <button type="button" @click="moveCounter(1)" :disabled="currentCounterIndex >= counters.length - 1"
                            aria-label="Satuan berikutnya"
                            class="inline-flex min-h-11 w-10 shrink-0 items-center justify-center border border-stone-300 bg-white text-base font-bold text-stone-800 disabled:opacity-35">
                        &rarr;
                    </button>
                </div>
            </div>

            <!-- Sidebar Satuan di Laptop -->
            <aside class="hidden border border-stone-300 bg-[#fbf9f4] lg:block">
                <div class="border-b border-stone-300 px-4 py-2.5 text-xs font-bold uppercase tracking-wider text-stone-500">
                    Daftar Satuan (助数詞)
                </div>
                <nav class="divide-y divide-stone-200" aria-label="Daftar satuan benda">
                    <template x-for="(c, idx) in counters" :key="c.slug">
                        <button type="button"
                                @click="selectCounter(c.slug)"
                                :aria-current="selectedCounterSlug === c.slug ? 'true' : 'false'"
                                :class="selectedCounterSlug === c.slug
                                    ? 'bg-stone-900 text-white'
                                    : 'text-stone-700 hover:bg-stone-200/60 hover:text-stone-900'"
                                class="flex w-full items-baseline gap-2.5 px-4 py-2.5 text-left text-sm transition">
                            <span class="w-5 shrink-0 text-xs tabular-nums opacity-60" x-text="String(idx + 1).padStart(2, '0')"></span>
                            <span class="min-w-0 flex-1 font-jp font-semibold" x-text="c.name"></span>
                        </button>
                    </template>
                </nav>
            </aside>

            <!-- Detail Satuan Terpilih -->
            <div x-show="currentCounter" class="min-w-0">
                <div class="min-w-0 border border-stone-300 bg-white p-4 sm:p-6">
                    <div class="flex flex-col gap-3 border-b border-stone-200 pb-4 sm:flex-row sm:items-start sm:justify-between">
                        <div class="min-w-0">
                            <p class="font-jp text-xs font-semibold text-red-800">
                                Kata tanya: <span x-text="currentCounter.question"></span>
                            </p>
                            <h2 class="mt-1 font-jp text-xl font-extrabold text-stone-900 sm:text-2xl" x-text="currentCounter.name"></h2>
                            <p class="mt-1.5 text-sm leading-relaxed text-stone-600" x-text="currentCounter.usage"></p>
                        </div>
                        <button type="button"
                                @click="toggleHideReading()"
                                :aria-pressed="hideReading"
                                :class="hideReading ? 'border-red-800 bg-red-800 text-white' : 'border-stone-300 bg-[#fbf9f4] text-stone-800 hover:border-stone-500'"
                                class="min-h-10 w-full shrink-0 border px-3.5 py-2 text-xs font-semibold transition sm:w-auto sm:self-start">
                            <span x-text="hideReading ? 'Tampilkan Bacaan' : 'Sembunyikan Bacaan'"></span>
                        </button>
                    </div>

                    <div class="mt-4 border-l-2 border-red-800 bg-[#f6f2ea] px-3.5 py-2.5 font-jp text-xs leading-relaxed text-stone-800 sm:text-sm"
                         x-text="currentCounter.note"></div>

                    <!-- Grid Angka 1-10 -->
                    <div class="mt-5 grid grid-cols-2 gap-2.5 sm:grid-cols-2 md:grid-cols-3">
                        <template x-for="(item, idx) in currentCounter.items" :key="currentCounter.slug + '-' + idx">
                            <div class="min-w-0 border border-stone-200 bg-[#fbf9f4] p-3"
                                 :class="item.special ? 'border-l-2 border-l-red-800 bg-white' : ''">
                                <div class="flex items-start justify-between gap-1">
                                    <div class="flex flex-wrap items-baseline gap-1.5">
                                        <span class="font-jp text-lg font-extrabold text-stone-900" x-text="item.num"></span>
                                        <span x-show="item.special" class="text-[10px] font-bold uppercase tracking-wider text-red-800">Berubah</span>
                                    </div>
                                    <button type="button" @click="speakJp(item.reading)"
                                            aria-label="Dengarkan pengucapan"
                                            title="Dengarkan pengucapan"
                                            class="inline-flex h-7 w-7 shrink-0 items-center justify-center border border-stone-300 bg-white text-stone-600 transition hover:border-red-800 hover:text-red-800">
                                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M11 5L6 9H2v6h4l5 4V5zm4.54 3.46a5 5 0 010 7.07" />
                                        </svg>
                                    </button>
                                </div>
                                <div class="mt-1">
                                    <button type="button"
                                            x-show="hideReading && !isRevealed(currentCounter.slug + '-' + idx)"
                                            @click="reveal(currentCounter.slug + '-' + idx)"
                                            class="min-h-8 border border-dashed border-stone-400 px-2 py-0.5 text-[11px] font-medium text-stone-600">
                                        Ketuk lihat
                                    </button>
                                    <div x-show="!hideReading || isRevealed(currentCounter.slug + '-' + idx)"
                                         class="font-jp text-sm font-bold wrap-anywhere"
                                         :class="item.special ? 'text-red-900' : 'text-stone-800'"
                                         x-text="item.reading"></div>
                                </div>
                                <div class="mt-0.5 text-xs text-stone-500" x-text="item.meaning"></div>
                            </div>
                        </template>
                    </div>

                    <!-- Navigasi Sebelumnya / Berikutnya -->
                    <div class="mt-6 flex items-center justify-between gap-2 border-t border-stone-200 pt-4">
                        <button type="button" @click="moveCounter(-1)" :disabled="currentCounterIndex <= 0"
                                class="min-h-11 border border-stone-300 bg-white px-3 py-2 text-xs font-semibold text-stone-800 hover:bg-stone-100 disabled:opacity-40 sm:px-4">
                            &larr; Sebelumnya
                        </button>
                        <span class="text-xs tabular-nums text-stone-500"
                              x-text="(currentCounterIndex + 1) + ' / ' + counters.length"></span>
                        <button type="button" @click="moveCounter(1)" :disabled="currentCounterIndex >= counters.length - 1"
                                class="min-h-11 border border-stone-300 bg-white px-3 py-2 text-xs font-semibold text-stone-800 hover:bg-stone-100 disabled:opacity-40 sm:px-4">
                            Berikutnya &rarr;
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- TAB 3: KUIS CEPAT -->
    <section x-show="activeTab === 'quiz'" x-cloak class="mx-auto mt-6 max-w-3xl">
        <!-- FASE 1: PENGATURAN -->
        <div x-show="quizPhase === 'setup'" class="min-w-0 border border-stone-300 bg-white p-4 sm:p-6">
            <div class="flex flex-col gap-3 border-b border-stone-200 pb-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="font-serif text-xl font-extrabold text-stone-900">Atur Kuis Tanggal &amp; Satuan</h2>
                    <p class="mt-0.5 text-xs text-stone-600">Pilih materi yang ingin diuji dan jumlah soal. Pilihan pengecoh dibuat mirip secara bunyi (rendaku &amp; bacaan khusus).</p>
                </div>
                <div class="flex flex-wrap gap-1.5">
                    <button type="button" @click="selectAllQuiz()"
                            class="min-h-9 border border-stone-300 bg-[#fbf9f4] px-2.5 py-1 text-xs font-semibold text-stone-800 hover:border-stone-500">
                        Pilih Semua
                    </button>
                    <button type="button" @click="selectOnlyCalendar()"
                            class="min-h-9 border border-stone-300 bg-[#fbf9f4] px-2.5 py-1 text-xs font-semibold text-stone-800 hover:border-stone-500">
                        Hanya Kalender
                    </button>
                    <button type="button" @click="selectOnlyCounters()"
                            class="min-h-9 border border-stone-300 bg-[#fbf9f4] px-2.5 py-1 text-xs font-semibold text-stone-800 hover:border-stone-500">
                        Hanya Satuan
                    </button>
                    <button type="button" @click="clearQuiz()"
                            class="min-h-9 border border-stone-300 bg-white px-2.5 py-1 text-xs font-semibold text-stone-500 hover:text-stone-900">
                        Kosongkan
                    </button>
                </div>
            </div>

            <!-- Kalender & Waktu -->
            <div class="mt-5">
                <span class="block text-xs font-bold uppercase tracking-wider text-stone-500">Tanggal, Bulan, Tahun, Hari, Jam &amp; Menit</span>
                <div class="mt-2 grid grid-cols-2 gap-1.5 sm:grid-cols-4">
                    <template x-for="cal in [{k:'relative_time',l:'Hari/Bulan/Tahun Ini'},{k:'dates',l:'Tanggal (1–31)'},{k:'months',l:'Bulan (1–12)'},{k:'years',l:'Tahun (〜年)'},{k:'weekdays',l:'Hari (〜曜日)'},{k:'hours',l:'Jam (〜時)'},{k:'minutes',l:'Menit (〜分)'},{k:'durations',l:'Durasi (〜時間)'}]" :key="cal.k">
                        <button type="button" @click="toggleQuizCal(cal.k)"
                                :aria-pressed="selectedQuizCal.includes(cal.k)"
                                :class="selectedQuizCal.includes(cal.k) ? 'border-stone-900 bg-stone-900 text-white' : 'border-stone-300 bg-[#fbf9f4] text-stone-700 hover:border-stone-500'"
                                class="min-h-10 border px-3 py-2 text-left text-xs font-semibold transition"
                                x-text="cal.l"></button>
                    </template>
                </div>
            </div>

            <!-- Satuan -->
            <div class="mt-5 border-t border-stone-200 pt-4">
                <div class="flex items-baseline justify-between gap-2">
                    <span class="text-xs font-bold uppercase tracking-wider text-stone-500">Satuan Benda (助数詞)</span>
                    <span class="text-xs text-stone-500" x-text="selectedQuizCounters.length + ' dipilih'"></span>
                </div>
                <div class="mt-2 grid grid-cols-1 gap-1.5 min-[420px]:grid-cols-2 sm:grid-cols-3">
                    <template x-for="c in counters" :key="'qc-' + c.slug">
                        <button type="button" @click="toggleQuizCounter(c.slug)"
                                :aria-pressed="selectedQuizCounters.includes(c.slug)"
                                :class="selectedQuizCounters.includes(c.slug) ? 'border-stone-900 bg-stone-900 text-white' : 'border-stone-300 bg-[#fbf9f4] text-stone-700 hover:border-stone-500'"
                                class="min-h-10 min-w-0 border px-3 py-2 text-left font-jp text-xs font-semibold wrap-anywhere transition"
                                x-text="c.name"></button>
                    </template>
                </div>
            </div>

            <!-- Filter Khusus & Jumlah Soal -->
            <div class="mt-5 border-t border-stone-200 pt-4 space-y-4">
                <div>
                    <button type="button" @click="quizOnlySpecial = !quizOnlySpecial"
                            :aria-pressed="quizOnlySpecial"
                            :class="quizOnlySpecial ? 'border-red-800 bg-red-800 text-white' : 'border-stone-300 bg-[#fbf9f4] text-stone-700'"
                            class="min-h-10 border px-3.5 py-2 text-xs font-semibold transition">
                        <span x-text="quizOnlySpecial ? '✓ Fokus Bacaan Khusus / Berubah Saja' : 'Fokus Bacaan Khusus / Berubah Saja'"></span>
                    </button>
                </div>

                <div>
                    <div class="flex flex-wrap items-baseline justify-between gap-2">
                        <span class="text-xs font-bold uppercase tracking-wider text-stone-500">Jumlah Soal</span>
                        <span class="text-xs tabular-nums text-stone-600">
                            Bank soal: <strong class="text-stone-900" x-text="quizPool.length"></strong> soal
                        </span>
                    </div>
                    <div class="mt-2 grid grid-cols-3 gap-2 sm:flex sm:flex-wrap">
                        <template x-for="cnt in [5, 10, 15, 20, 30, 0]" :key="'cqc-' + cnt">
                            <button type="button" @click="quizLimit = cnt"
                                    :class="quizLimit === cnt ? 'border-red-800 bg-red-800 text-white' : 'border-stone-300 bg-white text-stone-700 hover:bg-stone-100'"
                                    class="min-h-10 border px-3.5 py-2 text-xs font-semibold tabular-nums transition"
                                    x-text="cnt === 0 ? 'Semua' : (cnt + ' Soal')"></button>
                        </template>
                    </div>
                </div>
            </div>

            <div class="mt-6 flex flex-col gap-3 border-t border-stone-200 pt-4 sm:flex-row sm:items-center sm:justify-between">
                <p x-show="quizPool.length === 0" class="text-xs font-semibold text-red-800">
                    Pilih minimal satu materi di atas untuk memulai kuis.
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
                    <p class="text-xs font-semibold uppercase tracking-wider text-stone-500" x-text="currentQuiz.category"></p>
                    <div class="mt-2 font-jp text-3xl font-extrabold wrap-anywhere text-stone-900 sm:text-4xl" x-text="currentQuiz.prompt"></div>
                    <p class="mt-1.5 text-sm text-stone-600">
                        Pilih cara baca yang tepat · <strong class="text-stone-800" x-text="currentQuiz.meaning"></strong>
                    </p>

                    <div class="mt-6 grid grid-cols-1 gap-2.5 sm:grid-cols-2">
                        <template x-for="(opt, idx) in currentQuiz.options" :key="quizIndex + '-' + idx">
                            <button type="button" @click="answerQuiz(idx)" :disabled="quizSelected !== null"
                                    :class="quizOptionClass(idx)"
                                    class="min-h-12 min-w-0 border px-4 py-3 text-left font-jp text-sm font-semibold wrap-anywhere transition">
                                <span x-text="opt"></span>
                            </button>
                        </template>
                    </div>

                    <div x-show="quizSelected !== null" x-cloak class="mt-5 flex flex-col gap-3 border-t border-stone-200 pt-4 sm:flex-row sm:items-center sm:justify-between">
                        <p class="text-sm font-semibold wrap-anywhere"
                           :class="quizSelected === currentQuiz.correctIndex ? 'text-emerald-800' : 'text-red-800'">
                            <span x-show="quizSelected === currentQuiz.correctIndex">Benar!</span>
                            <span x-show="quizSelected !== currentQuiz.correctIndex">
                                Kurang tepat. Jawaban benar: <span class="font-jp underline" x-text="currentQuiz.options[currentQuiz.correctIndex]"></span>
                            </span>
                        </p>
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
                                <span class="font-jp font-bold wrap-anywhere text-stone-900" x-text="m.prompt + ' (' + m.meaning + ')'"></span>
                                <span class="text-xs font-semibold text-red-800" x-text="m.category"></span>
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
function countersApp(data) {
    const allCounterSlugs = (data.counters || []).map(c => c.slug);

    return {
        calendar: data.calendar || {},
        counters: data.counters || [],
        activeTab: 'calendar',
        calFilter: 'all',
        onlySpecialCal: false,
        hideReading: false,
        revealedKeys: {},
        selectedCounterSlug: allCounterSlugs[0] || '',

        // Quiz state
        quizPhase: 'setup',
        selectedQuizCal: ['relative_time', 'dates', 'months', 'years', 'weekdays', 'hours', 'minutes', 'durations'],
        selectedQuizCounters: [...allCounterSlugs],
        quizOnlySpecial: false,
        quizLimit: 10,
        quizQuestions: [],
        quizIndex: 0,
        quizScore: 0,
        quizSelected: null,
        quizMistakes: [],

        get visibleCalKeys() {
            const keys = ['relative_time', 'dates', 'months', 'years', 'weekdays', 'hours', 'minutes', 'durations'];
            return this.calFilter === 'all' ? keys : [this.calFilter];
        },

        get currentCounterIndex() {
            return this.counters.findIndex(c => c.slug === this.selectedCounterSlug);
        },

        get currentCounter() {
            return this.counters.find(c => c.slug === this.selectedCounterSlug) || this.counters[0] || null;
        },

        get currentQuiz() {
            return this.quizQuestions[this.quizIndex] || null;
        },

        get quizPool() {
            const pool = [];
            for (const key of this.selectedQuizCal) {
                const sec = this.calendar[key];
                if (!sec) continue;
                for (const item of sec.items) {
                    if (this.quizOnlySpecial && !item.special) continue;
                    pool.push({
                        groupKey: key,
                        category: sec.title,
                        prompt: item.num,
                        meaning: item.meaning,
                        answer: item.reading,
                        special: item.special,
                    });
                }
            }
            for (const c of this.counters) {
                if (!this.selectedQuizCounters.includes(c.slug)) continue;
                for (const item of c.items) {
                    if (this.quizOnlySpecial && !item.special) continue;
                    pool.push({
                        groupKey: c.slug,
                        category: c.name,
                        prompt: item.num,
                        meaning: item.meaning,
                        answer: item.reading,
                        special: item.special,
                    });
                }
            }
            return pool;
        },

        filteredCalItems(calKey) {
            const list = (this.calendar[calKey] && this.calendar[calKey].items) ? this.calendar[calKey].items : [];
            if (!this.onlySpecialCal) return list;
            return list.filter(i => i.special);
        },

        toggleHideReading() {
            this.hideReading = !this.hideReading;
            this.revealedKeys = {};
        },

        reveal(k) {
            this.revealedKeys[k] = true;
        },

        isRevealed(k) {
            return Boolean(this.revealedKeys[k]);
        },

        selectCounter(slug) {
            this.selectedCounterSlug = slug;
            this.revealedKeys = {};
        },

        moveCounter(delta) {
            const next = this.currentCounterIndex + delta;
            if (next >= 0 && next < this.counters.length) {
                this.selectCounter(this.counters[next].slug);
            }
        },

        toggleQuizCal(k) {
            if (this.selectedQuizCal.includes(k)) {
                this.selectedQuizCal = this.selectedQuizCal.filter(x => x !== k);
            } else {
                this.selectedQuizCal = [...this.selectedQuizCal, k];
            }
        },

        toggleQuizCounter(slug) {
            if (this.selectedQuizCounters.includes(slug)) {
                this.selectedQuizCounters = this.selectedQuizCounters.filter(x => x !== slug);
            } else {
                this.selectedQuizCounters = [...this.selectedQuizCounters, slug];
            }
        },

        selectAllQuiz() {
            this.selectedQuizCal = ['relative_time', 'dates', 'months', 'years', 'weekdays', 'hours', 'minutes', 'durations'];
            this.selectedQuizCounters = this.counters.map(c => c.slug);
        },

        selectOnlyCalendar() {
            this.selectedQuizCal = ['relative_time', 'dates', 'months', 'years', 'weekdays', 'hours', 'minutes', 'durations'];
            this.selectedQuizCounters = [];
        },

        selectOnlyCounters() {
            this.selectedQuizCal = [];
            this.selectedQuizCounters = this.counters.map(c => c.slug);
        },

        clearQuiz() {
            this.selectedQuizCal = [];
            this.selectedQuizCounters = [];
        },

        shuffle(arr) {
            const copy = [...arr];
            for (let i = copy.length - 1; i > 0; i--) {
                const j = Math.floor(Math.random() * (i + 1));
                [copy[i], copy[j]] = [copy[j], copy[i]];
            }
            return copy;
        },

        generateTrickyDistractors(item, allPool) {
            const ans = item.answer;
            const candidates = [];
            const push = v => {
                if (v && v !== ans && !candidates.includes(v)) candidates.push(v);
            };

            // Jebakan khusus yang paling sering salah
            const exactTraps = {
                'ついたち': ['いちにち', 'いっか', 'ふつか'],
                'ふつか': ['ににち', 'ふっつ', 'みっか'],
                'みっか': ['さんにち', 'みっつ', 'むいか'],
                'よっか': ['よんにち', 'しにち', 'ようか'],
                'いつか': ['ごにち', 'いつつ', 'むいか'],
                'むいか': ['ろくにち', 'みっか', 'むっつ'],
                'なのか': ['ななにち', 'しちにち', 'ようか'],
                'ようか': ['はちにち', 'よっか', 'やっつ'],
                'ここのか': ['きゅうにち', 'くにち', 'ここのつ'],
                'とおか': ['じゅうにち', 'とお', 'とうか'],
                'じゅうよっか': ['じゅうよんにち', 'じゅうしにち', 'にじゅうよっか'],
                'はつか': ['にじゅうにち', 'はたち', 'ふつか'],
                'にじゅうよっか': ['にじゅうよんにち', 'じゅうよっか', 'にじゅうようか'],
                'しがつ': ['よんがつ', 'よがつ', 'しちがつ'],
                'しちがつ': ['なながつ', 'しがつ', 'くがつ'],
                'くがつ': ['きゅうがつ', 'ごがつ', 'しちがつ'],
                'よねん': ['しねん', 'よんねん', 'ろくねん'],
                'ことし': ['こんねん', 'きょねん', 'らいねん'],
                'きょねん': ['さきねん', 'ことし', 'らいねん'],
                'おととい': ['おととし', 'きのう', 'あさって'],
                'おととし': ['おととい', 'きょねん', 'さらいねん'],
                'きのう': ['きょう', 'おととい', 'あした'],
                'きょう': ['きのう', 'あした', 'こんにち'],
                'あした': ['あさって', 'きのう', 'みょうにち'],
                'あさって': ['あした', 'おととい', 'しあさって'],
                'まいつき': ['まいげつ', 'こんげつ', 'らいげつ'],
                'まいとし': ['まいねん', 'ことし', 'らいねん'],
                'よじ': ['よんじ', 'しじ', 'ごじ'],
                'しちじ': ['ななじ', 'しじ', 'くじ'],
                'くじ': ['きゅうじ', 'ろくじ', 'ごじ'],
                'いっぷん': ['いちふん', 'いっふん', 'にふん'],
                'さんぷん': ['さんふん', 'さんぶん', 'よんぷん'],
                'よんぷん': ['よんふん', 'しふん', 'よぷん'],
                'ろっぷん': ['ろくふん', 'ろくぷん', 'はっぷん'],
                'はっぷん': ['はちふん', 'はちぷん', 'ろっぷん'],
                'じゅっぷん': ['じゅうふん', 'じゅうぷん', 'じっふん'],
                'よじかん': ['よんじかん', 'しじかん', 'ごじかん'],
                'くじかん': ['きゅうじかん', 'ろくじかん', 'しちじかん'],
                'いっしゅうかん': ['いちしゅうかん', 'にしゅうかん', 'いっかげつ'],
                'いっかげつ': ['いちかげつ', 'いっしゅうかん', 'ろっかげつ'],
                'ろっかげつ': ['ろくかげつ', 'さんかげつ', 'いっかげつ'],
                'ひとり': ['いちにん', 'いっにん', 'ふたり'],
                'ふたり': ['ににん', 'ひとり', 'よにん'],
                'よにん': ['よんにん', 'しにん', 'ごにん'],
                'はたち': ['にじゅっさい', 'にじゅうさい', 'はつか'],
            };

            if (exactTraps[ans]) {
                for (const t of this.shuffle(exactTraps[ans])) push(t);
            }

            // Jebakan perubahan bunyi satuan (ほん/ぼん/ぽん, はい/ばい/ぱい, ひき/びき/ぴき, かい/がい, っ)
            const phoneticRules = [
                [/ぽん$/, ['ほん', 'ぼん']], [/ぼん$/, ['ほん', 'ぽん']], [/ほん$/, ['ぼん', 'ぽん']],
                [/ぱい$/, ['はい', 'ばい']], [/ばい$/, ['はい', 'ぱい']], [/はい$/, ['ばい', 'ぱい']],
                [/ぴき$/, ['ひき', 'びき']], [/びき$/, ['ひき', 'ぴき']], [/ひき$/, ['びき', 'ぴき']],
                [/がい$/, ['かい']], [/かい$/, ['がい']],
                [/^いっ/, ['いち']], [/^いち/, ['いっ']],
                [/^ろっ/, ['ろく']], [/^ろく/, ['ろっ']],
                [/^はっ/, ['はち']], [/^はち/, ['はっ']],
                [/^じゅっ/, ['じゅう']], [/^じゅう/, ['じゅっ']],
                [/^よん/, ['し', 'よ']], [/^なな/, ['しち']], [/^しち/, ['なな']], [/^きゅう/, ['く']],
            ];
            for (const [re, reps] of phoneticRules) {
                if (re.test(ans)) {
                    for (const rep of reps) push(ans.replace(re, rep));
                }
            }

            // Tambahkan item lain dari grup satuan / kalender yang sama
            const sameGroup = this.shuffle(
                allPool.filter(p => p.groupKey === item.groupKey && p.answer !== ans).map(p => p.answer)
            );
            for (const v of sameGroup) push(v);

            // Fallback dari seluruh pool
            if (candidates.length < 3) {
                for (const v of this.shuffle(allPool.map(p => p.answer))) push(v);
            }

            return candidates.slice(0, 3);
        },

        startQuiz() {
            const pool = this.shuffle(this.quizPool);
            if (pool.length === 0) return;

            const count = this.quizLimit === 0 ? pool.length : Math.min(this.quizLimit, pool.length);
            const selected = pool.slice(0, count);

            this.quizQuestions = selected.map(item => {
                const distractors = this.generateTrickyDistractors(item, pool);
                const options = this.shuffle([item.answer, ...distractors]);
                return {
                    ...item,
                    options,
                    correctIndex: options.indexOf(item.answer),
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
                    meaning: this.currentQuiz.meaning,
                    category: this.currentQuiz.category,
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
        }
    };
}
</script>
@endsection
