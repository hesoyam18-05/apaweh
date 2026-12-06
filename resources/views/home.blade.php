@extends('layouts.app')

@section('title', 'Beranda — Simulasi & Belajar JFT-Basic')

@section('content')
<div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">
    <!-- Pembuka -->
    <section class="grid gap-6 border-b border-stone-300 py-7 sm:py-16 md:grid-cols-[1fr_auto] md:items-end">
        <div>
            <p class="text-xs text-stone-500 sm:text-sm">Persiapan Japan Foundation Test for Basic Japanese</p>
            <h1 class="mt-2.5 text-3xl font-extrabold leading-tight text-stone-900 sm:mt-3 sm:text-5xl">
                Belajar dan latihan<br>JFT-Basic, <span class="text-red-800">satu tempat.</span>
            </h1>
            <p class="mt-4 max-w-xl text-sm leading-relaxed text-stone-600 sm:mt-5 sm:text-base">
                Pelajari kanji, kosakata, dan pola kalimat level A2, lalu coba soal dalam tampilan ujian CBT dengan timer dan penilaian otomatis.
            </p>
            <div class="mt-6 flex flex-col items-stretch gap-3 sm:mt-7 sm:flex-row sm:flex-wrap sm:items-center sm:gap-x-6">
                <a href="{{ route('exam.index') }}"
                   class="inline-flex min-h-11 items-center justify-center gap-2 rounded-sm bg-red-800 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-red-900">
                    Mulai simulasi ujian
                </a>
                <a href="{{ route('study.kanji') }}"
                   class="inline-flex min-h-10 items-center justify-center text-sm font-semibold text-stone-800 underline decoration-red-800 decoration-2 underline-offset-4 hover:text-red-800 sm:justify-start">
                    atau mulai dari materi
                </a>
            </div>
        </div>
        <div class="hidden select-none font-jp text-8xl font-bold leading-none text-stone-300 md:block" aria-hidden="true"
             style="writing-mode: vertical-rl">日本語</div>
    </section>

    <!-- Daftar materi -->
    <section class="py-8 sm:py-12">
        <h2 class="text-xl font-extrabold text-stone-900">Isi situs</h2>

        <ol class="mt-4 divide-y divide-stone-300 border-y border-stone-300 sm:mt-5">
            <li>
                <a href="{{ route('study.kanji') }}" class="group flex items-start gap-3.5 py-4 sm:items-baseline sm:gap-6 sm:py-5">
                    <span class="w-9 shrink-0 text-center font-jp text-2xl font-bold text-stone-400 group-hover:text-red-800 sm:w-10 sm:text-3xl">漢</span>
                    <span class="min-w-0 flex-1">
                        <span class="flex flex-wrap items-baseline justify-between gap-x-2">
                            <span class="font-serif text-base font-bold text-stone-900 group-hover:text-red-800 sm:text-lg">Latihan Kanji</span>
                            <span class="text-xs tabular-nums text-stone-500 sm:hidden">{{ $stats['kanji_count'] }} kanji</span>
                        </span>
                        <span class="mt-1 block text-sm leading-relaxed text-stone-600">Flashcard dengan onyomi, kunyomi, dan kata contoh, plus kuis cara baca dan arti.</span>
                    </span>
                    <span class="hidden shrink-0 text-sm tabular-nums text-stone-500 sm:inline">{{ $stats['kanji_count'] }} kanji</span>
                </a>
            </li>
            <li>
                <a href="{{ route('study.kotoba') }}" class="group flex items-start gap-3.5 py-4 sm:items-baseline sm:gap-6 sm:py-5">
                    <span class="w-9 shrink-0 text-center font-jp text-2xl font-bold text-stone-400 group-hover:text-red-800 sm:w-10 sm:text-3xl">語</span>
                    <span class="min-w-0 flex-1">
                        <span class="flex flex-wrap items-baseline justify-between gap-x-2">
                            <span class="font-serif text-base font-bold text-stone-900 group-hover:text-red-800 sm:text-lg">Kosakata (Kotoba)</span>
                            <span class="text-xs tabular-nums text-stone-500 sm:hidden">{{ $stats['kotoba_count'] }} kata</span>
                        </span>
                        <span class="mt-1 block text-sm leading-relaxed text-stone-600">Cari kata, saring menurut topik atau jenis kata, dan sembunyikan arti untuk menghafal.</span>
                    </span>
                    <span class="hidden shrink-0 text-sm tabular-nums text-stone-500 sm:inline">{{ $stats['kotoba_count'] }} kata</span>
                </a>
            </li>
            <li>
                <a href="{{ route('study.bunpou') }}" class="group flex items-start gap-3.5 py-4 sm:items-baseline sm:gap-6 sm:py-5">
                    <span class="w-9 shrink-0 text-center font-jp text-2xl font-bold text-stone-400 group-hover:text-red-800 sm:w-10 sm:text-3xl">文</span>
                    <span class="min-w-0 flex-1">
                        <span class="flex flex-wrap items-baseline justify-between gap-x-2">
                            <span class="font-serif text-base font-bold text-stone-900 group-hover:text-red-800 sm:text-lg">Tata Bahasa (Bunpou)</span>
                            <span class="text-xs tabular-nums text-stone-500 sm:hidden">{{ $stats['bunpou_count'] }} pola</span>
                        </span>
                        <span class="mt-1 block text-sm leading-relaxed text-stone-600">Pola kalimat A2 dengan rumus, penjelasan, dan contoh kalimat berfurigana.</span>
                    </span>
                    <span class="hidden shrink-0 text-sm tabular-nums text-stone-500 sm:inline">{{ $stats['bunpou_count'] }} pola</span>
                </a>
            </li>
            <li>
                <a href="{{ route('study.particles') }}" class="group flex items-start gap-3.5 py-4 sm:items-baseline sm:gap-6 sm:py-5">
                    <span class="w-9 shrink-0 text-center font-jp text-2xl font-bold text-stone-400 group-hover:text-red-800 sm:w-10 sm:text-3xl">助</span>
                    <span class="min-w-0 flex-1">
                        <span class="flex flex-wrap items-baseline justify-between gap-x-2">
                            <span class="font-serif text-base font-bold text-stone-900 group-hover:text-red-800 sm:text-lg">Partikel (助詞)</span>
                            <span class="text-xs tabular-nums text-stone-500 sm:hidden">{{ $stats['particle_count'] }} partikel</span>
                        </span>
                        <span class="mt-1 block text-sm leading-relaxed text-stone-600">Fungsi は, が, に, で, を, へ, から, まで, と, や, も, の, perbandingan pasangan yang sering tertukar, dan kuis isian.</span>
                    </span>
                    <span class="hidden shrink-0 text-sm tabular-nums text-stone-500 sm:inline">{{ $stats['particle_count'] }} partikel</span>
                </a>
            </li>
            <li>
                <a href="{{ route('study.conjugation') }}" class="group flex items-start gap-3.5 py-4 sm:items-baseline sm:gap-6 sm:py-5">
                    <span class="w-9 shrink-0 text-center font-jp text-2xl font-bold text-stone-400 group-hover:text-red-800 sm:w-10 sm:text-3xl">変</span>
                    <span class="min-w-0 flex-1">
                        <span class="flex flex-wrap items-baseline justify-between gap-x-2">
                            <span class="font-serif text-base font-bold text-stone-900 group-hover:text-red-800 sm:text-lg">Perubahan Kata (Kerja &amp; Sifat)</span>
                            <span class="text-xs tabular-nums text-stone-500 sm:hidden">{{ $stats['verb_form_count'] }} bentuk · い/な</span>
                        </span>
                        <span class="mt-1 block text-sm leading-relaxed text-stone-600">Konjugasi kata kerja kelompok 1, 2, dan 3 (て, ない, た, kamus, かのうけい hingga けんじょうご) serta kata sifat い dan な.</span>
                    </span>
                    <span class="hidden shrink-0 text-sm tabular-nums text-stone-500 sm:inline">{{ $stats['verb_form_count'] }} bentuk · い/な</span>
                </a>
            </li>
            <li>
                <a href="{{ route('study.counters') }}" class="group flex items-start gap-3.5 py-4 sm:items-baseline sm:gap-6 sm:py-5">
                    <span class="w-9 shrink-0 text-center font-jp text-2xl font-bold text-stone-400 group-hover:text-red-800 sm:w-10 sm:text-3xl">暦</span>
                    <span class="min-w-0 flex-1">
                        <span class="flex flex-wrap items-baseline justify-between gap-x-2">
                            <span class="font-serif text-base font-bold text-stone-900 group-hover:text-red-800 sm:text-lg">Tanggal, Bulan, Tahun &amp; Satuan</span>
                            <span class="text-xs tabular-nums text-stone-500 sm:hidden">Kalender · {{ $stats['counter_count'] }} satuan</span>
                        </span>
                        <span class="mt-1 block text-sm leading-relaxed text-stone-600">Cara membaca tanggal 1–31, bulan, tahun, hari, dan satuan benda (lembar, buah, lantai, orang, batang, dll.) plus kuis.</span>
                    </span>
                    <span class="hidden shrink-0 text-sm tabular-nums text-stone-500 sm:inline">Kalender · {{ $stats['counter_count'] }} satuan</span>
                </a>
            </li>
            <li>
                <a href="{{ route('study.kaiwa') }}" class="group flex items-start gap-3.5 py-4 sm:items-baseline sm:gap-6 sm:py-5">
                    <span class="w-9 shrink-0 text-center font-jp text-2xl font-bold text-stone-400 group-hover:text-red-800 sm:w-10 sm:text-3xl">話</span>
                    <span class="min-w-0 flex-1">
                        <span class="flex flex-wrap items-baseline justify-between gap-x-2">
                            <span class="font-serif text-base font-bold text-stone-900 group-hover:text-red-800 sm:text-lg">Percakapan Harian (Kaiwa &amp; Aizuchi)</span>
                            <span class="text-xs tabular-nums text-stone-500 sm:hidden">{{ $stats['kaiwa_count'] }} situasi</span>
                        </span>
                        <span class="mt-1 block text-sm leading-relaxed text-stone-600">Ungkapan dan respons alami di tempat kerja, restoran, rumah sakit, bertamu, menolak halus, dan kuis respons situasional.</span>
                    </span>
                    <span class="hidden shrink-0 text-sm tabular-nums text-stone-500 sm:inline">{{ $stats['kaiwa_count'] }} situasi</span>
                </a>
            </li>
            <li>
                <a href="{{ route('study.kosoado') }}" class="group flex items-start gap-3.5 py-4 sm:items-baseline sm:gap-6 sm:py-5">
                    <span class="w-9 shrink-0 text-center font-jp text-2xl font-bold text-stone-400 group-hover:text-red-800 sm:w-10 sm:text-3xl">方</span>
                    <span class="min-w-0 flex-1">
                        <span class="flex flex-wrap items-baseline justify-between gap-x-2">
                            <span class="font-serif text-base font-bold text-stone-900 group-hover:text-red-800 sm:text-lg">Kata Tunjuk (こそあど) &amp; Arah/Posisi</span>
                            <span class="text-xs tabular-nums text-stone-500 sm:hidden">こそあど · 20 arah/posisi</span>
                        </span>
                        <span class="mt-1 block text-sm leading-relaxed text-stone-600">Ringkasan これ・この・ここ・こちら, posisi benda (上・下・前・隣・間), arah mata angin, penunjuk jalan, dan kuis cepat.</span>
                    </span>
                    <span class="hidden shrink-0 text-sm tabular-nums text-stone-500 sm:inline">こそあど · 20 arah/posisi</span>
                </a>
            </li>
            <li>
                <a href="{{ route('exam.index') }}" class="group flex items-start gap-3.5 py-4 sm:items-baseline sm:gap-6 sm:py-5">
                    <span class="w-9 shrink-0 text-center font-jp text-2xl font-bold text-red-800 sm:w-10 sm:text-3xl">試</span>
                    <span class="min-w-0 flex-1">
                        <span class="flex flex-wrap items-baseline justify-between gap-x-2">
                            <span class="font-serif text-base font-bold text-stone-900 group-hover:text-red-800 sm:text-lg">Simulasi Ujian</span>
                            <span class="text-xs tabular-nums text-stone-500 sm:hidden">{{ $stats['exam_question_total'] }} soal · {{ $stats['exam_duration'] }}m</span>
                        </span>
                        <span class="mt-1 block text-sm leading-relaxed text-stone-600">Tampilan ujian CBT dengan timer, penanda ragu-ragu, dan lembar hasil skor.</span>
                    </span>
                    <span class="hidden shrink-0 text-sm tabular-nums text-stone-500 sm:inline">{{ $stats['exam_question_total'] }} soal · {{ $stats['exam_duration'] }} menit</span>
                </a>
            </li>
        </ol>
    </section>

    <!-- Struktur penilaian -->
    <section class="pb-6">
        <h2 class="text-xl font-extrabold text-stone-900">Struktur penilaian</h2>
        <p class="mt-1 text-sm text-stone-600">
            Mode Acak Sesuai Pedoman JFT-Basic memuat <strong>4 bagian lengkap (50 soal · 60 menit)</strong> termasuk <strong>Choukai (audio 2&times; putar + gambar)</strong>. Skor total menggunakan skala resmi <strong>10–250 poin</strong>, dengan batas lulus Level A2 di <strong>200–250 poin</strong> (80%).
        </p>

        <!-- Tampilan HP: daftar ringkas tanpa scroll menyamping -->
        <dl class="mt-4 divide-y divide-stone-200 border-y border-stone-400 text-sm sm:hidden">
            <div class="flex items-baseline justify-between gap-3 py-3">
                <div>
                    <dt class="font-semibold text-stone-900">Moji to Goi</dt>
                    <dd class="text-xs text-stone-600">Huruf &amp; kosakata</dd>
                </div>
                <dd class="shrink-0 text-right tabular-nums">
                    <span class="font-semibold text-stone-900">12 soal</span>
                    <span class="block text-xs text-stone-500">3 poin/soal</span>
                </dd>
            </div>
            <div class="flex items-baseline justify-between gap-3 py-3">
                <div>
                    <dt class="font-semibold text-stone-900">Kaiwa to Hyougen</dt>
                    <dd class="text-xs text-stone-600">Percakapan &amp; ungkapan</dd>
                </div>
                <dd class="shrink-0 text-right tabular-nums">
                    <span class="font-semibold text-stone-900">12 soal</span>
                    <span class="block text-xs text-stone-500">4 poin/soal</span>
                </dd>
            </div>
            <div class="flex items-baseline justify-between gap-3 py-3">
                <div>
                    <dt class="font-semibold text-stone-900">Choukai (聴解)</dt>
                    <dd class="text-xs text-stone-600">Pendengaran · Audio 2&times; putar + gambar (Mode Acak)</dd>
                </div>
                <dd class="shrink-0 text-right tabular-nums">
                    <span class="font-semibold text-red-800">13 soal</span>
                    <span class="block text-xs text-stone-500">4 poin/soal</span>
                </dd>
            </div>
            <div class="flex items-baseline justify-between gap-3 py-3">
                <div>
                    <dt class="font-semibold text-stone-900">Dokkai</dt>
                    <dd class="text-xs text-stone-600">Pemahaman bacaan</dd>
                </div>
                <dd class="shrink-0 text-right tabular-nums">
                    <span class="font-semibold text-stone-900">13 soal</span>
                    <span class="block text-xs text-stone-500">5 poin/soal</span>
                </dd>
            </div>
        </dl>

        <!-- Tampilan Tablet / Laptop: tabel -->
        <div class="mt-5 hidden overflow-x-auto sm:block">
            <table class="w-full min-w-[32rem] border-y border-stone-400 text-left text-sm">
                <thead class="border-b border-stone-300 text-xs text-stone-500">
                    <tr>
                        <th class="py-2 pr-4 font-semibold">Bagian</th>
                        <th class="py-2 pr-4 font-semibold">Isi</th>
                        <th class="py-2 pr-4 text-right font-semibold">Jumlah Soal (Mode Acak)</th>
                        <th class="py-2 text-right font-semibold">Bobot / Soal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-200 tabular-nums">
                    <tr>
                        <td class="py-3 pr-4 font-semibold text-stone-900">Moji to Goi</td>
                        <td class="py-3 pr-4 text-stone-600">Huruf &amp; kosakata</td>
                        <td class="py-3 pr-4 text-right font-semibold text-stone-900">12 soal</td>
                        <td class="py-3 text-right text-stone-600">3 poin</td>
                    </tr>
                    <tr>
                        <td class="py-3 pr-4 font-semibold text-stone-900">Kaiwa to Hyougen</td>
                        <td class="py-3 pr-4 text-stone-600">Percakapan &amp; ungkapan</td>
                        <td class="py-3 pr-4 text-right font-semibold text-stone-900">12 soal</td>
                        <td class="py-3 text-right text-stone-600">4 poin</td>
                    </tr>
                    <tr>
                        <td class="py-3 pr-4 font-semibold text-stone-900">Choukai (聴解)</td>
                        <td class="py-3 pr-4 text-stone-600">Pendengaran · Audio 2&times; putar + gambar (Mode Acak)</td>
                        <td class="py-3 pr-4 text-right font-semibold text-red-800">13 soal</td>
                        <td class="py-3 text-right text-stone-600">4 poin</td>
                    </tr>
                    <tr>
                        <td class="py-3 pr-4 font-semibold text-stone-900">Dokkai</td>
                        <td class="py-3 pr-4 text-stone-600">Pemahaman bacaan</td>
                        <td class="py-3 pr-4 text-right font-semibold text-stone-900">13 soal</td>
                        <td class="py-3 text-right text-stone-600">5 poin</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection
