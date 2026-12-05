@extends('layouts.app')

@section('title', 'Beranda — Simulasi & Belajar JFT-Basic')

@section('content')
<div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-5 sm:py-12">
    <!-- Hero Banner -->
    <section class="relative overflow-hidden rounded-3xl bg-slate-900 px-4 py-7 sm:px-12 sm:py-14 text-white shadow-xl">
        <div class="pointer-events-none absolute -right-12 -top-12 h-72 w-72 rounded-full bg-rose-600/20 blur-3xl"></div>
        <div class="pointer-events-none absolute right-10 bottom-4 font-jp text-[120px] sm:text-[180px] font-bold leading-none text-white/[0.04] select-none">
            合格
        </div>

        <div class="relative z-10 max-w-3xl">
            <div class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-3.5 py-1 text-xs font-medium text-rose-200 backdrop-blur">
                <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
                Standar CEFR A2 • Prometric CBT Interface
            </div>

            <h1 class="mt-4 text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight leading-tight">
                Simulasi & Belajar <span class="text-rose-400">JFT-Basic</span>
            </h1>

            <p class="mt-4 text-sm sm:text-base text-slate-300 leading-relaxed">
                Platform persiapan lengkap <strong>Japan Foundation Test for Basic Japanese</strong>. Pelajari Kanji, Kosakata (Kotoba), dan Tata Bahasa (Bunpou) secara interaktif, lalu uji kesiapan Anda melalui antarmuka simulasi CBT resmi dengan sistem penilaian akurat.
            </p>

            <div class="mt-5 grid gap-3 sm:mt-7 sm:flex sm:flex-wrap sm:items-center [&>a]:justify-center">
                <a href="{{ route('exam.index') }}"
                   class="inline-flex items-center gap-2 rounded-xl bg-rose-600 px-6 py-3 text-sm font-semibold text-white shadow-lg shadow-rose-600/30 transition hover:bg-rose-500">
                    Mulai Simulasi Ujian
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                    </svg>
                </a>
                <a href="{{ route('study.kanji') }}"
                   class="inline-flex items-center gap-2 rounded-xl border border-white/20 bg-white/10 px-5 py-3 text-sm font-semibold text-white transition hover:bg-white/20">
                    Mulai Belajar Materi
                </a>
            </div>
        </div>
    </section>

    <!-- 4 Kartu Navigasi Utama -->
    <section class="mt-10">
        <div class="flex items-end justify-between mb-4 sm:mb-6">
            <div>
                <h2 class="text-xl font-bold text-slate-900">Menu Utama Pembelajaran & Ujian</h2>
                <p class="text-sm text-slate-500 mt-0.5">Pilih modul belajar atau langsung masuk ke mode simulasi ujian.</p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-3 sm:gap-5">
            <!-- Card 1: Latihan Kanji -->
            <a href="{{ route('study.kanji') }}"
               class="group relative flex flex-col justify-between rounded-2xl border border-stone-200 bg-white p-4 shadow-sm sm:p-6 transition duration-200 hover:-translate-y-1 hover:border-rose-300 hover:shadow-md">
                <div>
                    <div class="flex items-center justify-between">
                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-rose-50 text-rose-600 font-jp text-2xl font-bold group-hover:bg-rose-600 group-hover:text-white transition">
                            漢
                        </div>
                        <span class="rounded-full bg-stone-100 px-2.5 py-1 text-xs font-semibold text-slate-600">
                            {{ $stats['kanji_count'] }} Kanji
                        </span>
                    </div>
                    <h3 class="mt-5 text-lg font-bold text-slate-900 group-hover:text-rose-600 transition">
                        Latihan Kanji
                    </h3>
                    <p class="mt-2 text-sm text-slate-600 leading-relaxed">
                        Flashcard interaktif lengkap dengan Onyomi, Kunyomi, kata contoh, serta kuis cara baca dan arti Kanji.
                    </p>
                </div>
                <div class="mt-6 flex items-center text-sm font-semibold text-rose-600">
                    Buka Flashcard & Kuis
                    <svg class="ml-1.5 h-4 w-4 transition-transform group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                    </svg>
                </div>
            </a>

            <!-- Card 2: List Kosakata (Kotoba) -->
            <a href="{{ route('study.kotoba') }}"
               class="group relative flex flex-col justify-between rounded-2xl border border-stone-200 bg-white p-4 shadow-sm sm:p-6 transition duration-200 hover:-translate-y-1 hover:border-indigo-300 hover:shadow-md">
                <div>
                    <div class="flex items-center justify-between">
                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600 font-jp text-2xl font-bold group-hover:bg-indigo-600 group-hover:text-white transition">
                            語
                        </div>
                        <span class="rounded-full bg-stone-100 px-2.5 py-1 text-xs font-semibold text-slate-600">
                            {{ $stats['kotoba_count'] }} Kosakata
                        </span>
                    </div>
                    <h3 class="mt-5 text-lg font-bold text-slate-900 group-hover:text-indigo-600 transition">
                        List Kosakata (Kotoba)
                    </h3>
                    <p class="mt-2 text-sm text-slate-600 leading-relaxed">
                        Daftar kosakata penting dengan pencarian cepat, filter topik/jenis kata, dan mode sembunyikan arti untuk hafalan.
                    </p>
                </div>
                <div class="mt-6 flex items-center text-sm font-semibold text-indigo-600">
                    Jelajahi Kosakata
                    <svg class="ml-1.5 h-4 w-4 transition-transform group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                    </svg>
                </div>
            </a>

            <!-- Card 3: List Bunpou (Tata Bahasa) -->
            <a href="{{ route('study.bunpou') }}"
               class="group relative flex flex-col justify-between rounded-2xl border border-stone-200 bg-white p-4 shadow-sm sm:p-6 transition duration-200 hover:-translate-y-1 hover:border-amber-300 hover:shadow-md">
                <div>
                    <div class="flex items-center justify-between">
                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-amber-50 text-amber-600 font-jp text-2xl font-bold group-hover:bg-amber-600 group-hover:text-white transition">
                            文
                        </div>
                        <span class="rounded-full bg-stone-100 px-2.5 py-1 text-xs font-semibold text-slate-600">
                            {{ $stats['bunpou_count'] }} Pola
                        </span>
                    </div>
                    <h3 class="mt-5 text-lg font-bold text-slate-900 group-hover:text-amber-600 transition">
                        List Bunpou (Tata Bahasa)
                    </h3>
                    <p class="mt-2 text-sm text-slate-600 leading-relaxed">
                        Pola kalimat level A2 lengkap dengan rumus pembentukan, penjelasan fungsi, dan contoh kalimat ber-furigana.
                    </p>
                </div>
                <div class="mt-6 flex items-center text-sm font-semibold text-amber-600">
                    Pelajari Pola Kalimat
                    <svg class="ml-1.5 h-4 w-4 transition-transform group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                    </svg>
                </div>
            </a>

            <!-- Card 4: Simulasi Ujian JFT-Basic -->
            <a href="{{ route('exam.index') }}"
               class="group relative flex flex-col justify-between rounded-2xl border-2 border-slate-900 bg-slate-900 p-4 text-white sm:p-6 shadow-md transition duration-200 hover:-translate-y-1 hover:bg-slate-800">
                <div>
                    <div class="flex items-center justify-between">
                        <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-rose-600 text-white font-jp text-2xl font-bold">
                            試
                        </div>
                        <span class="rounded-full bg-white/15 px-2.5 py-1 text-xs font-semibold text-rose-200">
                            {{ $stats['exam_question_total'] }} Soal • {{ $stats['exam_duration'] }}m
                        </span>
                    </div>
                    <h3 class="mt-5 text-lg font-bold text-white">
                        Simulasi Ujian JFT-Basic
                    </h3>
                    <p class="mt-2 text-sm text-slate-300 leading-relaxed">
                        Simulasi mode CBT Prometric lengkap dengan timer, flag ragu-ragu, random sampling soal, dan sertifikat hasil skor.
                    </p>
                </div>
                <div class="mt-6 flex items-center text-sm font-semibold text-rose-400">
                    Masuk Ruang Ujian
                    <svg class="ml-1.5 h-4 w-4 transition-transform group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                    </svg>
                </div>
            </a>
        </div>
    </section>

    <!-- Ringkasan Struktur Penilaian -->
    <section class="mt-10 rounded-2xl border border-stone-200 bg-white p-4 sm:p-8 shadow-sm">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-5 border-b border-stone-100">
            <div>
                <h2 class="text-lg font-bold text-slate-900">Struktur Penilaian Resmi JFT-Basic</h2>
                <p class="text-sm text-slate-500">Formula skor: Total 3 sesi aktif + Base Score 10 (Sesi Choukai dilewati sementara).</p>
            </div>
            <span class="inline-flex items-center rounded-lg bg-emerald-50 px-3 py-1.5 text-xs font-semibold text-emerald-700">
                Standar Lulus: ≥ 80% (atau ≥ 200 / 250)
            </span>
        </div>

        <div class="mt-5 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="rounded-xl bg-stone-50 p-4 border border-stone-200/70">
                <div class="text-xs font-semibold uppercase tracking-wider text-slate-500">Section 1</div>
                <div class="mt-1 font-bold text-slate-900">Moji to Goi</div>
                <div class="text-xs text-slate-500 mt-0.5">Script & Vocabulary</div>
                <div class="mt-3 text-sm font-semibold text-slate-800">13 Soal × 3 Poin = <span class="text-rose-600">39</span></div>
            </div>
            <div class="rounded-xl bg-stone-50 p-4 border border-stone-200/70">
                <div class="text-xs font-semibold uppercase tracking-wider text-slate-500">Section 2</div>
                <div class="mt-1 font-bold text-slate-900">Kaiwa to Hyougen</div>
                <div class="text-xs text-slate-500 mt-0.5">Conversation & Expression</div>
                <div class="mt-3 text-sm font-semibold text-slate-800">15 Soal × 4 Poin = <span class="text-rose-600">60</span></div>
            </div>
            <div class="rounded-xl bg-stone-100/80 p-4 border border-dashed border-stone-300 opacity-75">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Section 3</span>
                    <span class="rounded bg-slate-200 px-1.5 py-0.5 text-[10px] font-bold text-slate-600">SKIPPED</span>
                </div>
                <div class="mt-1 font-bold text-slate-700">Choukai (Listening)</div>
                <div class="text-xs text-slate-500 mt-0.5">Belum disertakan</div>
                <div class="mt-3 text-sm font-medium text-slate-500">Slot standar: 15 × 4 = 60</div>
            </div>
            <div class="rounded-xl bg-stone-50 p-4 border border-stone-200/70">
                <div class="text-xs font-semibold uppercase tracking-wider text-slate-500">Section 4</div>
                <div class="mt-1 font-bold text-slate-900">Dokkai</div>
                <div class="text-xs text-slate-500 mt-0.5">Reading Comprehension</div>
                <div class="mt-3 text-sm font-semibold text-slate-800">15 Soal × 5 Poin = <span class="text-rose-600">75</span></div>
            </div>
        </div>
    </section>
</div>
@endsection
