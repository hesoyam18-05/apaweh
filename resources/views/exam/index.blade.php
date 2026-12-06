@extends('layouts.app')

@section('title', 'Pilih Paket & Instruksi Simulasi Ujian — JFT-Basic')

@section('content')
<div class="mx-auto max-w-6xl px-4 pt-6 pb-[calc(6rem+env(safe-area-inset-bottom))] sm:px-6 sm:py-10 lg:px-8"
     x-data="examIndexApp({{ \Illuminate\Support\Js::from(array_merge([$randomPackage], $packages)) }})">

    @if(session('status'))
        <div class="mb-5 border-l-2 border-red-800 bg-[#fbf9f4] px-4 py-3 text-sm font-medium text-stone-800">
            {{ session('status') }}
        </div>
    @endif

    <!-- Header Editorial (Ringkas, tanpa banner gelap) -->
    <div class="border-b border-stone-300 pb-5">
        <div class="flex items-center gap-2 text-xs font-semibold text-stone-500">
            <a href="{{ route('home') }}" class="hover:text-red-800 hover:underline">Beranda</a>
            <span>/</span>
            <span class="text-red-800">Simulasi Ujian</span>
        </div>
        <div class="mt-2 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h1 class="text-2xl font-extrabold text-stone-900 sm:text-3xl">Pilih Paket Soal Ujian</h1>
                <p class="mt-1 text-sm text-stone-600">
                    Tersedia {{ count($packages) }} paket soal ({{ $summary['metadata']['level'] ?? 'CEFR A2' }}). Soal ditampilkan berurutan sesuai paket asli.
                </p>
            </div>
            <div class="flex items-center gap-4 text-xs font-semibold tabular-nums text-stone-600">
                <span>Durasi: <strong class="text-stone-900" x-text="(selectedPackage?.duration_minutes ?? 60) + ' menit'">60 menit</strong></span>
                <span class="text-stone-300">|</span>
                <span>Lulus A2: <strong class="text-stone-900">200–250 (80%)</strong></span>
            </div>
        </div>

        @if($hasActiveExam)
            <div class="mt-4 flex flex-wrap items-center justify-between gap-3 border border-stone-300 bg-[#fbf9f4] px-4 py-3">
                <p class="text-sm text-stone-700">
                    Ada sesi ujian yang sedang berjalan: <strong class="font-jp text-stone-900">{{ $activePackageName ?? 'Ujian Berjalan' }}</strong>
                </p>
                <a href="{{ route('exam.cbt') }}"
                   class="inline-flex min-h-10 items-center bg-stone-900 px-4 py-2 text-xs font-semibold text-white transition hover:bg-stone-800">
                    Lanjutkan Ujian &rarr;
                </a>
            </div>
        @endif

        <!-- Tab Utama Halaman Simulasi -->
        <div class="mt-5 -mb-5 grid grid-cols-3 gap-1 sm:flex sm:flex-wrap sm:gap-x-6 sm:gap-y-1">
            <button type="button" @click="examTab = 'packages'"
                    :class="examTab === 'packages' ? 'border-red-800 text-stone-900' : 'border-transparent text-stone-500 hover:text-stone-900'"
                    class="min-h-11 border-b-2 px-1 text-center text-xs font-semibold transition sm:text-left sm:text-sm">
                Paket Soal
            </button>
            <button type="button" @click="examTab = 'history'"
                    :class="examTab === 'history' ? 'border-red-800 text-stone-900' : 'border-transparent text-stone-500 hover:text-stone-900'"
                    class="min-h-11 border-b-2 px-1 text-center text-xs font-semibold transition sm:text-left sm:text-sm">
                Riwayat Skor (<span x-text="history.length"></span>)
            </button>
            <button type="button" @click="examTab = 'wrong'"
                    :class="examTab === 'wrong' ? 'border-red-800 text-stone-900' : 'border-transparent text-stone-500 hover:text-stone-900'"
                    class="min-h-11 border-b-2 px-1 text-center text-xs font-semibold transition sm:text-left sm:text-sm">
                Soal Salah (<span x-text="wrongBank.length"></span>)
            </button>
        </div>
    </div>

    <!-- TAB 1: PILIH PAKET SOAL -->
    <!-- Layout 2 Kolom di Laptop: Kiri daftar paket, Kanan panel mulai (sticky, tanpa scroll) -->
    <div x-show="examTab === 'packages'" class="mt-6 grid min-w-0 gap-6 lg:grid-cols-[1fr_340px] lg:items-start">
        <!-- KOLOM KIRI: DAFTAR PAKET -->
        <div class="min-w-0 space-y-6">
            <!-- KARTU KHUSUS: ACAK SOAL SESUAI PEDOMAN JFT-BASIC -->
            <button type="button"
                    @click="selectedSlug = '{{ $randomPackage['slug'] }}'"
                    :aria-pressed="selectedSlug === '{{ $randomPackage['slug'] }}'"
                    :class="selectedSlug === '{{ $randomPackage['slug'] }}'
                        ? 'border-red-800 bg-white ring-1 ring-red-800'
                        : 'border-stone-400 bg-[#fbf9f4] hover:border-red-800 hover:bg-white'"
                    class="w-full cursor-pointer border-2 p-4 text-left transition">
                <div class="flex flex-wrap items-start justify-between gap-2">
                    <div class="min-w-0">
                        <span class="inline-block border border-red-800 px-1.5 py-0.5 text-[10px] font-bold uppercase tracking-wider text-red-800">
                            Mode Acak · Pedoman Resmi JFT-Basic
                        </span>
                        <h2 class="mt-1.5 font-serif text-lg font-extrabold text-stone-900">
                            {{ $randomPackage['name'] }}
                        </h2>
                        <p class="mt-0.5 text-xs leading-relaxed text-stone-600">
                            Format resmi JFT-Basic: <strong>50 soal · 60 menit · skor 10–250</strong> (Level A2: 200–250). Pembagian 4 bagian: Huruf &amp; Kosakata {{ $randomPackage['counts']['moji_goi'] }}, Percakapan &amp; Ungkapan {{ $randomPackage['counts']['kaiwa_hyougen'] }}, <strong>Pendengaran (Choukai) {{ $randomPackage['counts']['choukai'] ?? 0 }}</strong> (acak dari {{ $randomPackage['choukai_bank_count'] ?? 0 }} soal audio 2&times; + gambar resmi), dan Pemahaman Bacaan {{ $randomPackage['counts']['dokkai'] }}.
                        </p>
                    </div>
                    <span :class="selectedSlug === '{{ $randomPackage['slug'] }}' ? 'bg-red-800 text-white' : 'border border-stone-300 bg-white text-stone-700'"
                          class="shrink-0 px-2.5 py-1 text-xs font-bold tabular-nums">
                        {{ $randomPackage['counts']['total'] }} soal
                    </span>
                </div>
                <div class="mt-3 flex flex-wrap items-center justify-between gap-2 border-t border-stone-200 pt-2.5 text-[11px] font-semibold tabular-nums text-stone-600">
                    <div class="flex flex-wrap gap-x-3 gap-y-0.5 font-jp">
                        <span>もじ {{ $randomPackage['counts']['moji_goi'] }}</span>
                        <span>かいわ {{ $randomPackage['counts']['kaiwa_hyougen'] }}</span>
                        @if(!empty($randomPackage['counts']['choukai']))
                            <span class="font-bold text-red-800">ちょうかい {{ $randomPackage['counts']['choukai'] }}</span>
                        @endif
                        <span>どっかい {{ $randomPackage['counts']['dokkai'] }}</span>
                    </div>
                    <span class="text-red-800">Maks {{ $randomPackage['max_score'] }} poin</span>
                </div>
            </button>

            <div class="grid grid-cols-1 gap-2.5 sm:grid-cols-2">
                @foreach($packages as $pkg)
                    <button type="button"
                            @click="selectedSlug = '{{ $pkg['slug'] }}'"
                            :aria-pressed="selectedSlug === '{{ $pkg['slug'] }}'"
                            :class="selectedSlug === '{{ $pkg['slug'] }}'
                                ? 'border-red-800 bg-white ring-1 ring-red-800'
                                : 'border-stone-300 bg-[#fbf9f4] hover:border-stone-500 hover:bg-white'"
                            class="flex min-w-0 cursor-pointer flex-col justify-between border p-3.5 text-left transition sm:p-4">
                        <div class="min-w-0">
                            <div class="flex items-start justify-between gap-2">
                                <span class="min-w-0 font-jp text-sm font-bold wrap-anywhere text-stone-900 sm:text-base">{{ $pkg['name'] }}</span>
                                <span :class="selectedSlug === '{{ $pkg['slug'] }}' ? 'bg-red-800 text-white' : 'border border-stone-300 bg-white text-stone-600'"
                                      class="shrink-0 px-2 py-0.5 text-[11px] font-semibold tabular-nums">
                                    {{ $pkg['counts']['total'] ?? 0 }} soal
                                </span>
                            </div>
                            <p class="mt-1 hidden truncate text-[11px] text-stone-500 sm:block">{{ $pkg['source_file'] }}</p>
                            <template x-if="bestForPackage('{{ $pkg['slug'] }}', '{{ addslashes($pkg['name']) }}')">
                                <p class="mt-1.5 text-[11px] font-semibold tabular-nums"
                                   :class="bestForPackage('{{ $pkg['slug'] }}', '{{ addslashes($pkg['name']) }}').passed ? 'text-emerald-800' : 'text-red-800'"
                                   x-text="(bestForPackage('{{ $pkg['slug'] }}', '{{ addslashes($pkg['name']) }}').passed ? '✓ Lulus · ' : 'Terbaik: ') + bestForPackage('{{ $pkg['slug'] }}', '{{ addslashes($pkg['name']) }}').percentage + '%'"></p>
                            </template>
                        </div>

                        <div class="mt-3 flex flex-wrap items-center justify-between gap-x-2 gap-y-1 border-t border-stone-200 pt-2.5 text-[11px] font-medium tabular-nums text-stone-600">
                            <div class="flex flex-wrap gap-x-2.5 gap-y-0.5 font-jp">
                                <span>もじ {{ $pkg['counts']['moji_goi'] ?? 0 }}</span>
                                <span>かいわ {{ $pkg['counts']['kaiwa_hyougen'] ?? 0 }}</span>
                                <span>どっかい {{ $pkg['counts']['dokkai'] ?? 0 }}</span>
                            </div>
                            <span class="font-semibold text-red-800">Maks {{ $pkg['max_score'] }}</span>
                        </div>
                    </button>
                @endforeach
            </div>

            <!-- Rincian Sub-kategori (collapsible agar halaman tetap ringkas) -->
            <div class="border border-stone-300 bg-[#fbf9f4]">
                <button type="button"
                        @click="showDetails = !showDetails"
                        :aria-expanded="showDetails"
                        class="flex min-h-11 w-full items-center justify-between gap-3 px-4 py-3 text-left text-sm font-semibold text-stone-900 hover:bg-stone-200/40">
                    <span>Rincian Struktur Soal &amp; Bobot Penilaian</span>
                    <span class="shrink-0 text-xs font-medium text-red-800" x-text="showDetails ? 'Tutup' : 'Lihat rincian'"></span>
                </button>

                <div x-show="showDetails" x-cloak class="border-t border-stone-300 bg-white">
                    <div class="divide-y divide-stone-200">
                        @foreach($summary['sections'] as $section)
                            @php($isChoukaiSec = $section['key'] === 'choukai')
                            <div class="p-4"
                                 :class="{{ $isChoukaiSec ? '!(selectedPackage && selectedPackage.choukai_included)' : ($section['enabled'] ? 'false' : 'true') }} ? 'bg-stone-50/70 text-stone-400' : ''">
                                <div class="flex items-start justify-between gap-3">
                                    <div class="min-w-0">
                                        <div class="text-sm font-bold"
                                             :class="{{ $isChoukaiSec ? '!(selectedPackage && selectedPackage.choukai_included)' : ($section['enabled'] ? 'false' : 'true') }} ? 'line-through text-stone-500' : 'text-stone-900'">
                                            {{ $section['title'] }}
                                        </div>
                                        @if($isChoukaiSec)
                                            <p class="mt-0.5 text-xs text-stone-600" x-show="selectedPackage && selectedPackage.choukai_included">
                                                Aktif di Mode Acak · Audio asli maksimal 2&times; putar &amp; pilihan gambar (sumber resmi Japan Foundation)
                                            </p>
                                            <p class="mt-0.5 text-xs text-stone-500" x-show="!selectedPackage || !selectedPackage.choukai_included" x-cloak>
                                                Tidak disertakan di paket PDF (pilih Mode Acak 50 soal untuk menyertakan Choukai)
                                            </p>
                                        @elseif($section['enabled'] && !empty($section['subcategories']))
                                            <p class="mt-1 text-xs leading-relaxed text-stone-600">
                                                {{ implode(' · ', array_column($section['subcategories'], 'label')) }}
                                            </p>
                                        @endif
                                    </div>
                                    <div class="shrink-0 text-right text-xs tabular-nums">
                                        <div class="font-bold text-stone-900">
                                            @if($isChoukaiSec)
                                                <span x-text="(selectedPackage && selectedPackage.choukai_included) ? ((selectedPackage.counts.choukai || 13) + ' soal') : '0 soal'"></span>
                                            @else
                                                <span x-text="selectedPackage ? ((selectedPackage.counts['{{ $section['key'] }}'] ?? {{ $section['question_count'] }}) + ' soal') : '{{ $section['question_count'] }} soal'"></span>
                                            @endif
                                        </div>
                                        <div class="text-stone-500">{{ $section['points_per_question'] }} poin/soal</div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <!-- KOLOM KANAN (LAPTOP): PANEL MULAI STICKY — LANGSUNG KLIK TANPA SCROLL -->
        <aside class="hidden border border-stone-300 bg-white p-5 lg:sticky lg:top-24 lg:block">
            <p class="text-xs font-bold uppercase tracking-wider text-stone-500">Paket Terpilih</p>
            <h2 class="mt-1 font-jp text-xl font-extrabold wrap-anywhere text-stone-900"
                x-text="selectedPackage ? selectedPackage.name : 'Belum tersedia'"></h2>
            <p class="mt-0.5 truncate text-xs text-stone-500" x-text="selectedPackage?.source_file ?? ''"></p>

            <dl class="mt-4 divide-y divide-stone-200 border-y border-stone-300 text-sm tabular-nums">
                <div class="flex items-center justify-between py-2.5">
                    <dt class="text-stone-600">Jumlah soal</dt>
                    <dd class="font-bold text-stone-900" x-text="selectedPackage ? (selectedPackage.counts.total + ' soal') : '-'"></dd>
                </div>
                <div class="flex items-center justify-between py-2.5">
                    <dt class="text-stone-600">Durasi ujian</dt>
                    <dd class="font-bold text-stone-900" x-text="(selectedPackage?.duration_minutes ?? {{ $summary['metadata']['duration_minutes'] ?? 45 }}) + ' menit'"></dd>
                </div>
                <div class="flex items-center justify-between py-2.5">
                    <dt class="text-stone-600">Skor maks (+{{ $summary['base_score'] }} dasar)</dt>
                    <dd class="font-bold text-red-800" x-text="selectedPackage ? (selectedPackage.max_score + ' poin') : '-'"></dd>
                </div>
            </dl>

            <!-- Ringkasan singkat 4 bagian ujian (berurutan 1–4) -->
            <div class="mt-4 space-y-1.5 text-xs text-stone-600 tabular-nums">
                @foreach($summary['sections'] as $section)
                    @if($section['key'] === 'choukai')
                        <template x-if="selectedPackage && selectedPackage.choukai_included">
                            <div class="flex items-center justify-between font-semibold text-red-800">
                                <span>{{ $section['short_title'] ?? '3. ちょうかい' }} (Audio 2&times;)</span>
                                <span x-text="(selectedPackage.counts.choukai || 13) + ' × {{ $section['points_per_question'] }} poin'"></span>
                            </div>
                        </template>
                        <template x-if="!selectedPackage || !selectedPackage.choukai_included">
                            <div class="flex items-center justify-between text-stone-400">
                                <span class="line-through">{{ $section['short_title'] ?? '3. ちょうかい' }}</span>
                                <span>khusus Mode Acak</span>
                            </div>
                        </template>
                    @elseif($section['enabled'])
                        <div class="flex items-center justify-between">
                            <span>{{ $section['short_title'] ?? $section['title'] }}</span>
                            <span class="font-semibold text-stone-800"
                                  x-text="selectedPackage ? ((selectedPackage.counts['{{ $section['key'] }}'] ?? {{ $section['question_count'] }}) + ' × {{ $section['points_per_question'] }} poin') : '-'"></span>
                        </div>
                    @endif
                @endforeach
            </div>

            <form action="{{ route('exam.start') }}" method="POST" class="mt-5">
                @csrf
                <input type="hidden" name="package" :value="selectedSlug">
                <button type="submit" :disabled="!selectedPackage"
                        class="flex min-h-12 w-full cursor-pointer items-center justify-center gap-2 bg-red-800 px-5 py-3 text-sm font-semibold text-white transition hover:bg-red-900 disabled:opacity-40">
                    Mulai Simulasi Ujian &rarr;
                </button>
            </form>

            <a href="{{ route('home') }}"
               class="mt-3 block text-center text-xs font-semibold text-stone-600 hover:text-stone-900 hover:underline">
                &larr; Kembali ke Beranda
            </a>
        </aside>
    </div>

    <!-- TAB 2: RIWAYAT SKOR -->
    <section x-show="examTab === 'history'" x-cloak class="mt-6">
        <div class="border border-stone-300 bg-white p-4 sm:p-6">
            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-stone-200 pb-3">
                <div>
                    <h2 class="font-serif text-xl font-extrabold text-stone-900">Riwayat Skor Simulasi</h2>
                    <p class="mt-0.5 text-xs text-stone-600">Tersimpan otomatis di browser perangkat ini setiap kali Anda menyelesaikan simulasi ujian.</p>
                </div>
                <button x-show="history.length > 0" type="button" @click="clearHistory()"
                        class="min-h-9 border border-stone-300 bg-[#fbf9f4] px-3 py-1 text-xs font-semibold text-stone-600 hover:text-red-800">
                    Hapus Riwayat
                </button>
            </div>

            <template x-if="history.length === 0">
                <div class="py-8 text-center">
                    <p class="text-sm text-stone-600">Belum ada riwayat simulasi ujian tersimpan di perangkat ini.</p>
                    <button type="button" @click="examTab = 'packages'"
                            class="mt-4 min-h-10 bg-red-800 px-5 py-2 text-xs font-semibold text-white hover:bg-red-900">
                        Pilih Paket &amp; Mulai Ujian &rarr;
                    </button>
                </div>
            </template>

            <template x-if="history.length > 0">
                <ul class="mt-2 divide-y divide-stone-200 text-sm">
                    <template x-for="h in history" :key="h.key">
                        <li class="flex flex-wrap items-center justify-between gap-2 py-3">
                            <div class="min-w-0">
                                <div class="font-jp text-sm font-bold wrap-anywhere text-stone-900" x-text="h.package_name"></div>
                                <div class="text-xs text-stone-500" x-text="h.date + ' · Benar ' + h.total_correct + '/' + h.total_questions + ' soal'"></div>
                            </div>
                            <div class="shrink-0 text-right tabular-nums">
                                <span class="text-sm font-extrabold" :class="h.passed ? 'text-emerald-800' : 'text-red-800'"
                                      x-text="h.total_score + '/' + h.max_score + ' (' + h.percentage + '%)'"></span>
                                <span class="block text-[11px] font-semibold" :class="h.passed ? 'text-emerald-700' : 'text-stone-500'"
                                      x-text="h.passed ? 'LULUS' : 'BELUM LULUS'"></span>
                            </div>
                        </li>
                    </template>
                </ul>
            </template>
        </div>
    </section>

    <!-- TAB 3: BANK SOAL SALAH -->
    <section x-show="examTab === 'wrong'" x-cloak class="mt-6">
        <div class="border border-stone-300 bg-white p-4 sm:p-6">
            <div class="border-b border-stone-200 pb-3">
                <h2 class="font-serif text-xl font-extrabold text-stone-900">Bank Soal Salah</h2>
                <p class="mt-0.5 text-xs text-stone-600">Soal yang dijawab salah atau kosong saat simulasi otomatis dikumpulkan di sini untuk dilatih ulang.</p>
            </div>

            <template x-if="wrongBank.length === 0">
                <div class="py-8 text-center">
                    <p class="text-sm text-stone-600">Belum ada soal salah tersimpan.</p>
                    <button type="button" @click="examTab = 'packages'"
                            class="mt-4 min-h-10 bg-red-800 px-5 py-2 text-xs font-semibold text-white hover:bg-red-900">
                        Kerjakan Simulasi Ujian &rarr;
                    </button>
                </div>
            </template>

            <template x-if="wrongBank.length > 0 && !drillActive">
                <div class="mt-4 space-y-4">
                    <p class="text-sm text-stone-700">
                        Tersimpan <strong class="text-stone-900" x-text="wrongBank.length"></strong> soal untuk dilatih ulang. Jika berhasil dijawab benar, soal otomatis terhapus dari daftar ini.
                    </p>
                    <div class="flex flex-wrap gap-2">
                        <button type="button" @click="startWrongDrill()"
                                class="min-h-11 bg-red-800 px-5 py-2 text-xs font-semibold text-white transition hover:bg-red-900 sm:text-sm">
                            Latihan Ulang Soal Salah &rarr;
                        </button>
                        <button type="button" @click="clearWrongBank()"
                                class="min-h-11 border border-stone-300 bg-white px-4 py-2 text-xs font-semibold text-stone-600 hover:text-red-800">
                            Kosongkan Daftar
                        </button>
                    </div>
                </div>
            </template>

            <template x-if="drillActive && currentDrill">
                <div class="mt-4 min-w-0 space-y-4">
                    <div class="flex items-center justify-between gap-2 border-b border-stone-200 pb-2 text-xs text-stone-600">
                        <span class="tabular-nums">Soal <strong class="text-stone-900" x-text="drillIndex + 1"></strong> / <span x-text="drillList.length"></span> · <span x-text="currentDrill.section_short_title"></span></span>
                        <button type="button" @click="drillActive = false" class="font-semibold text-stone-500 hover:text-stone-900">Tutup</button>
                    </div>

                    <div x-show="currentDrill.passage" class="border border-stone-200 bg-[#fbf9f4] p-3 font-jp text-xs leading-relaxed whitespace-pre-line wrap-anywhere text-stone-800" x-html="currentDrill.passage"></div>
                    <div x-show="currentDrill.image" class="border border-stone-200 bg-[#fbf9f4] p-2">
                        <img :src="currentDrill.image" alt="Gambar soal" class="mx-auto max-h-48 w-auto object-contain">
                    </div>
                    <div class="font-jp text-sm font-bold leading-relaxed whitespace-pre-line wrap-anywhere text-stone-900 sm:text-base" x-html="currentDrill.question"></div>

                    <div class="grid grid-cols-1 gap-2 sm:grid-cols-2">
                        <template x-for="(opt, oIdx) in currentDrill.options" :key="drillIndex + '-' + oIdx">
                            <button type="button" @click="answerDrill(oIdx)" :disabled="drillSelected !== null"
                                    :class="drillOptionClass(oIdx)"
                                    class="min-h-11 min-w-0 border px-3 py-2.5 text-left font-jp text-xs font-semibold wrap-anywhere transition sm:text-sm">
                                <span x-html="opt"></span>
                            </button>
                        </template>
                    </div>

                    <div x-show="drillSelected !== null" x-cloak class="flex flex-col gap-2.5 border-t border-stone-200 pt-3 sm:flex-row sm:items-center sm:justify-between">
                        <div class="min-w-0 space-y-1 text-xs">
                            <p class="font-bold" :class="drillSelected === currentDrill.correct_index ? 'text-emerald-800' : 'text-red-800'"
                               x-text="drillSelected === currentDrill.correct_index ? 'Benar! Soal ini dihapus dari daftar salah.' : 'Masih kurang tepat, soal tetap disimpan untuk diulang.'"></p>
                            <p x-show="currentDrill.explanation" class="text-stone-600" x-text="currentDrill.explanation"></p>
                        </div>
                        <button type="button" @click="nextDrill()"
                                class="min-h-10 shrink-0 bg-red-800 px-4 py-2 text-xs font-semibold text-white hover:bg-red-900">
                            <span x-text="drillIndex + 1 >= drillList.length ? 'Selesai' : 'Berikutnya →'"></span>
                        </button>
                    </div>
                </div>
            </template>
        </div>
    </section>

    <!-- BAR MULAI TETAP DI BAWAH (HP & TABLET < lg) -->
    <form x-show="examTab === 'packages'" action="{{ route('exam.start') }}" method="POST"
          class="fixed inset-x-0 bottom-0 z-30 flex items-center justify-between gap-3 border-t border-stone-300 bg-[#f6f2ea] px-4 pt-2.5 pb-[calc(0.625rem+env(safe-area-inset-bottom))] lg:hidden">
        @csrf
        <input type="hidden" name="package" :value="selectedSlug">
        <div class="min-w-0" aria-live="polite">
            <p class="text-[11px] font-medium text-stone-500">
                Paket terpilih · <span x-text="selectedPackage ? (selectedPackage.counts.total + ' soal') : ''"></span>
            </p>
            <p class="truncate font-jp text-sm font-bold text-stone-900" x-text="selectedPackage?.name ?? 'Belum tersedia'"></p>
        </div>
        <button type="submit" :disabled="!selectedPackage"
                class="inline-flex min-h-11 shrink-0 cursor-pointer items-center justify-center bg-red-800 px-4 py-2 text-sm font-semibold text-white transition hover:bg-red-900 disabled:opacity-40">
            Mulai Ujian &rarr;
        </button>
    </form>
</div>

<script>
function examIndexApp(packages) {
    return {
        packages,
        examTab: 'packages',
        selectedSlug: (packages && packages[0]) ? packages[0].slug : '',
        showDetails: false,
        history: JSON.parse(localStorage.getItem('jft_exam_history') || '[]'),
        wrongBank: JSON.parse(localStorage.getItem('jft_exam_wrong_bank') || '[]'),
        drillActive: false,
        drillList: [],
        drillIndex: 0,
        drillSelected: null,

        get selectedPackage() {
            return this.packages.find(p => p.slug === this.selectedSlug) || this.packages[0] || null;
        },

        get currentDrill() {
            return this.drillList[this.drillIndex] || null;
        },

        bestForPackage(slug, name) {
            const matches = this.history.filter(h => h.package_slug === slug || h.package_name === name);
            if (matches.length === 0) return null;
            return matches.reduce((best, cur) => (cur.percentage > best.percentage ? cur : best), matches[0]);
        },

        clearHistory() {
            this.history = [];
            localStorage.removeItem('jft_exam_history');
        },

        clearWrongBank() {
            this.wrongBank = [];
            this.drillActive = false;
            localStorage.removeItem('jft_exam_wrong_bank');
        },

        startWrongDrill() {
            if (this.wrongBank.length === 0) return;
            this.drillList = [...this.wrongBank];
            this.drillIndex = 0;
            this.drillSelected = null;
            this.drillActive = true;
        },

        answerDrill(idx) {
            if (this.drillSelected !== null || !this.currentDrill) return;
            this.drillSelected = idx;
            if (idx === this.currentDrill.correct_index) {
                this.wrongBank = this.wrongBank.filter(item => item.id !== this.currentDrill.id);
                localStorage.setItem('jft_exam_wrong_bank', JSON.stringify(this.wrongBank));
            }
        },

        nextDrill() {
            if (this.drillIndex + 1 >= this.drillList.length) {
                this.drillActive = false;
                return;
            }
            this.drillIndex++;
            this.drillSelected = null;
        },

        drillOptionClass(idx) {
            if (this.drillSelected === null) {
                return 'border-stone-300 bg-[#fbf9f4] text-stone-900 hover:border-red-800 hover:bg-white';
            }
            if (idx === this.currentDrill.correct_index) {
                return 'border-emerald-700 bg-emerald-50 text-emerald-900';
            }
            if (idx === this.drillSelected) {
                return 'border-red-800 bg-red-50 text-red-900';
            }
            return 'border-stone-200 bg-stone-50 text-stone-400';
        }
    };
}
</script>
@endsection
