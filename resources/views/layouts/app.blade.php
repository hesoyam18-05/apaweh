<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'JFT-Basic Simulasi & Belajar')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+JP:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col bg-stone-50 text-slate-800 antialiased selection:bg-rose-100 selection:text-rose-900">
    <!-- Top Navigation -->
    <header x-data="{ mobileOpen: false }" @keydown.escape="if (mobileOpen) { mobileOpen = false; $refs.mobileToggle.focus() }"
            class="sticky top-0 z-40 border-b border-stone-200/80 bg-white/90 backdrop-blur-md">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex h-16 items-center justify-between gap-2">
                <a href="{{ route('home') }}" class="group flex min-w-0 items-center gap-2 sm:gap-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-rose-600 to-rose-700 text-white shadow-sm shadow-rose-600/20 transition group-hover:scale-105">
                        <span class="font-jp text-lg font-bold leading-none">日</span>
                    </div>
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="text-base font-bold tracking-tight text-slate-900">JFT-Basic</span>
                            <span class="rounded-full bg-slate-100 px-2 py-0.5 text-[11px] font-semibold text-slate-600">CEFR A2</span>
                        </div>
                        <p class="text-[11px] text-slate-500 font-jp">日本語基礎テスト 学習・模擬試験</p>
                    </div>
                </a>

                <!-- Desktop Nav -->
                <nav class="hidden md:flex items-center gap-1">
                    <a href="{{ route('home') }}"
                       class="px-3.5 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('home') ? 'bg-slate-900 text-white' : 'text-slate-600 hover:bg-stone-100 hover:text-slate-900' }}">
                        Beranda
                    </a>
                    <a href="{{ route('study.kanji') }}"
                       class="px-3.5 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('study.kanji') ? 'bg-slate-900 text-white' : 'text-slate-600 hover:bg-stone-100 hover:text-slate-900' }}">
                        Kanji
                    </a>
                    <a href="{{ route('study.kotoba') }}"
                       class="px-3.5 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('study.kotoba') ? 'bg-slate-900 text-white' : 'text-slate-600 hover:bg-stone-100 hover:text-slate-900' }}">
                        Kotoba
                    </a>
                    <a href="{{ route('study.bunpou') }}"
                       class="px-3.5 py-2 rounded-lg text-sm font-medium transition {{ request()->routeIs('study.bunpou') ? 'bg-slate-900 text-white' : 'text-slate-600 hover:bg-stone-100 hover:text-slate-900' }}">
                        Bunpou
                    </a>
                    <a href="{{ route('exam.index') }}"
                       class="ml-2 inline-flex items-center gap-2 rounded-lg bg-rose-600 px-4 py-2 text-sm font-semibold text-white shadow-sm shadow-rose-600/20 transition hover:bg-rose-700">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Simulasi Ujian
                    </a>
                </nav>

                <!-- Mobile Menu Toggle -->
                <button @click="mobileOpen = !mobileOpen" type="button" x-ref="mobileToggle"
                        class="inline-flex size-11 shrink-0 items-center justify-center rounded-lg text-slate-600 hover:bg-stone-100 hover:text-slate-900 md:hidden"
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
             class="max-h-[calc(100dvh-4rem)] space-y-1 overflow-y-auto overscroll-contain border-t border-stone-200 bg-white px-4 py-3 md:hidden
                    [&>a]:flex [&>a]:min-h-11 [&>a]:items-center">
            <a href="{{ route('home') }}" class="block rounded-lg px-3 py-2 text-sm font-medium {{ request()->routeIs('home') ? 'bg-slate-900 text-white' : 'text-slate-700 hover:bg-stone-100' }}">Beranda</a>
            <a href="{{ route('study.kanji') }}" class="block rounded-lg px-3 py-2 text-sm font-medium {{ request()->routeIs('study.kanji') ? 'bg-slate-900 text-white' : 'text-slate-700 hover:bg-stone-100' }}">Latihan Kanji</a>
            <a href="{{ route('study.kotoba') }}" class="block rounded-lg px-3 py-2 text-sm font-medium {{ request()->routeIs('study.kotoba') ? 'bg-slate-900 text-white' : 'text-slate-700 hover:bg-stone-100' }}">List Kosakata (Kotoba)</a>
            <a href="{{ route('study.bunpou') }}" class="block rounded-lg px-3 py-2 text-sm font-medium {{ request()->routeIs('study.bunpou') ? 'bg-slate-900 text-white' : 'text-slate-700 hover:bg-stone-100' }}">List Bunpou (Tata Bahasa)</a>
            <a href="{{ route('exam.index') }}" class="block rounded-lg bg-rose-600 px-3 py-2.5 text-center text-sm font-semibold text-white">Simulasi Ujian JFT-Basic</a>
        </nav>
    </header>

    <!-- Main Content -->
    <main class="flex-1">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="border-t border-stone-200 bg-white py-6 mt-12">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-slate-500">
            <p>
                <span class="font-semibold text-slate-700">JFT-Basic Simulasi & Belajar</span> — Persiapan Japan Foundation Test for Basic Japanese (CEFR A2).
            </p>
            <p>Stateless JSON Architecture • Tanpa Database</p>
        </div>
    </footer>
</body>
</html>
