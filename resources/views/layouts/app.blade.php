<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'JFT-Basic Simulasi & Belajar')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+JP:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Shippori+Mincho:wght@500;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="site min-h-screen flex flex-col overflow-x-clip bg-[#f6f2ea] text-stone-800 antialiased selection:bg-red-100 selection:text-red-900">
    <!-- Top Navigation -->
    <header x-data="{ mobileOpen: false }" @keydown.escape="if (mobileOpen) { mobileOpen = false; $refs.mobileToggle.focus() }"
            class="sticky top-0 z-40 border-b border-stone-300 bg-[#f6f2ea]">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex h-16 items-center justify-between gap-2">
                <a href="{{ route('home') }}" class="group flex min-w-0 items-center gap-2 sm:gap-3">
                    <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-sm border-2 border-red-800 text-red-800">
                        <span class="font-serif text-lg font-extrabold leading-none">日</span>
                    </div>
                    <div class="min-w-0">
                        <div class="flex items-center gap-2">
                            <span class="truncate font-serif text-lg font-extrabold text-stone-900">JFT-Basic</span>
                            <span class="shrink-0 border border-stone-400 px-1.5 text-[11px] font-semibold text-stone-600">A2</span>
                        </div>
                        <p class="truncate text-[11px] text-slate-500 font-jp">日本語基礎テスト 学習・模擬試験</p>
                    </div>
                </a>

                <!-- Desktop Nav -->
                <nav class="hidden lg:flex items-center gap-0.5">
                    <a href="{{ route('home') }}"
                       class="whitespace-nowrap px-2.5 py-2 text-sm font-medium transition {{ request()->routeIs('home') ? 'border-b-2 border-red-800 text-stone-900 font-semibold' : 'text-stone-600 hover:text-stone-900' }}">
                        Beranda
                    </a>
                    <a href="{{ route('study.kanji') }}"
                       class="whitespace-nowrap px-2.5 py-2 text-sm font-medium transition {{ request()->routeIs('study.kanji') ? 'border-b-2 border-red-800 text-stone-900 font-semibold' : 'text-stone-600 hover:text-stone-900' }}">
                        Kanji
                    </a>
                    <a href="{{ route('study.kotoba') }}"
                       class="whitespace-nowrap px-2.5 py-2 text-sm font-medium transition {{ request()->routeIs('study.kotoba') ? 'border-b-2 border-red-800 text-stone-900 font-semibold' : 'text-stone-600 hover:text-stone-900' }}">
                        Kotoba
                    </a>
                    <a href="{{ route('study.bunpou') }}"
                       class="whitespace-nowrap px-2.5 py-2 text-sm font-medium transition {{ request()->routeIs('study.bunpou') ? 'border-b-2 border-red-800 text-stone-900 font-semibold' : 'text-stone-600 hover:text-stone-900' }}">
                        Bunpou
                    </a>
                    <a href="{{ route('study.particles') }}"
                       class="whitespace-nowrap px-2.5 py-2 text-sm font-medium transition {{ request()->routeIs('study.particles') ? 'border-b-2 border-red-800 text-stone-900 font-semibold' : 'text-stone-600 hover:text-stone-900' }}">
                        Partikel
                    </a>
                    <a href="{{ route('study.conjugation') }}"
                       class="whitespace-nowrap px-2.5 py-2 text-sm font-medium transition {{ request()->routeIs('study.conjugation') ? 'border-b-2 border-red-800 text-stone-900 font-semibold' : 'text-stone-600 hover:text-stone-900' }}">
                        Perubahan Kata
                    </a>
                    <a href="{{ route('study.counters') }}"
                       class="whitespace-nowrap px-2.5 py-2 text-sm font-medium transition {{ request()->routeIs('study.counters') ? 'border-b-2 border-red-800 text-stone-900 font-semibold' : 'text-stone-600 hover:text-stone-900' }}">
                        Tanggal &amp; Satuan
                    </a>
                    <a href="{{ route('study.kaiwa') }}"
                       class="whitespace-nowrap px-2 py-2 text-[13px] font-medium transition {{ request()->routeIs('study.kaiwa') ? 'border-b-2 border-red-800 text-stone-900 font-semibold' : 'text-stone-600 hover:text-stone-900' }}">
                        Kaiwa
                    </a>
                    <a href="{{ route('study.kosoado') }}"
                       class="whitespace-nowrap px-2 py-2 text-[13px] font-medium transition {{ request()->routeIs('study.kosoado') ? 'border-b-2 border-red-800 text-stone-900 font-semibold' : 'text-stone-600 hover:text-stone-900' }}">
                        こそあど
                    </a>
                    <a href="{{ route('exam.index') }}"
                       class="ml-2 inline-flex shrink-0 items-center gap-2 whitespace-nowrap rounded-sm bg-red-800 px-3.5 py-2 text-sm font-semibold text-white transition hover:bg-red-900">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Simulasi Ujian
                    </a>
                </nav>

                <!-- Mobile Menu Toggle -->
                <button @click="mobileOpen = !mobileOpen" type="button" x-ref="mobileToggle"
                        class="inline-flex size-11 shrink-0 items-center justify-center rounded-lg text-stone-600 hover:text-stone-900 lg:hidden"
                        :aria-expanded="mobileOpen" aria-controls="mobile-navigation" aria-label="Menu utama">
                    <svg x-show="!mobileOpen" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                    <svg x-show="mobileOpen" x-cloak class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>

        <!-- Mobile Menu -->
        <nav id="mobile-navigation" aria-label="Navigasi utama" x-show="mobileOpen" x-cloak x-transition
             class="max-h-[calc(100dvh-4rem)] space-y-1 overflow-y-auto overscroll-contain border-t border-stone-300 bg-[#f6f2ea] px-4 py-3 lg:hidden
                    [&>a]:flex [&>a]:min-h-11 [&>a]:items-center">
            <a href="{{ route('home') }}" class="block rounded-lg px-3 py-2 text-sm font-medium {{ request()->routeIs('home') ? 'border-b-2 border-red-800 text-stone-900 font-semibold' : 'text-stone-700 hover:bg-stone-200/60' }}">Beranda</a>
            <a href="{{ route('study.kanji') }}" class="block rounded-lg px-3 py-2 text-sm font-medium {{ request()->routeIs('study.kanji') ? 'border-b-2 border-red-800 text-stone-900 font-semibold' : 'text-stone-700 hover:bg-stone-200/60' }}">Latihan Kanji</a>
            <a href="{{ route('study.kotoba') }}" class="block rounded-lg px-3 py-2 text-sm font-medium {{ request()->routeIs('study.kotoba') ? 'border-b-2 border-red-800 text-stone-900 font-semibold' : 'text-stone-700 hover:bg-stone-200/60' }}">List Kosakata (Kotoba)</a>
            <a href="{{ route('study.bunpou') }}" class="block rounded-lg px-3 py-2 text-sm font-medium {{ request()->routeIs('study.bunpou') ? 'border-b-2 border-red-800 text-stone-900 font-semibold' : 'text-stone-700 hover:bg-stone-200/60' }}">List Bunpou (Tata Bahasa)</a>
            <a href="{{ route('study.particles') }}" class="block rounded-lg px-3 py-2 text-sm font-medium {{ request()->routeIs('study.particles') ? 'border-b-2 border-red-800 text-stone-900 font-semibold' : 'text-stone-700 hover:bg-stone-200/60' }}">Partikel (は・が・に・で・を)</a>
            <a href="{{ route('study.conjugation') }}" class="block rounded-lg px-3 py-2 text-sm font-medium {{ request()->routeIs('study.conjugation') ? 'border-b-2 border-red-800 text-stone-900 font-semibold' : 'text-stone-700 hover:bg-stone-200/60' }}">Perubahan Kata (Kerja &amp; Sifat)</a>
            <a href="{{ route('study.counters') }}" class="block rounded-lg px-3 py-2 text-sm font-medium {{ request()->routeIs('study.counters') ? 'border-b-2 border-red-800 text-stone-900 font-semibold' : 'text-stone-700 hover:bg-stone-200/60' }}">Tanggal, Bulan, Tahun &amp; Satuan</a>
            <a href="{{ route('study.kaiwa') }}" class="block rounded-lg px-3 py-2 text-sm font-medium {{ request()->routeIs('study.kaiwa') ? 'border-b-2 border-red-800 text-stone-900 font-semibold' : 'text-stone-700 hover:bg-stone-200/60' }}">Percakapan Harian (Kaiwa)</a>
            <a href="{{ route('study.kosoado') }}" class="block rounded-lg px-3 py-2 text-sm font-medium {{ request()->routeIs('study.kosoado') ? 'border-b-2 border-red-800 text-stone-900 font-semibold' : 'text-stone-700 hover:bg-stone-200/60' }}">Kata Tunjuk (こそあど) &amp; Posisi</a>
            <a href="{{ route('exam.index') }}" class="block rounded-sm bg-red-800 px-3 py-2.5 text-center text-sm font-semibold text-white">Simulasi Ujian JFT-Basic</a>
        </nav>
    </header>

    <!-- Main Content -->
    <main class="flex-1">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="mt-12 border-t border-stone-300 py-6">
        <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-3 px-4 text-xs text-slate-500 sm:flex-row sm:px-6 lg:px-8">
            <p>
                <span class="font-semibold text-stone-700">JFT-Basic Simulasi &amp; Belajar</span> — Persiapan Japan Foundation Test for Basic Japanese (CEFR A2).
            </p>
            <p>Dibuat untuk belajar mandiri</p>
        </div>
    </footer>
</body>
</html>

