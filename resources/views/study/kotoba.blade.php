@extends('layouts.app')

@section('title', 'List Kosakata (Kotoba) — JFT-Basic')

@section('content')
<div class="mx-auto max-w-6xl px-4 pt-6 sm:px-6 sm:pt-10 lg:px-8">
    <div class="border-b border-stone-300 pb-5">
        <div class="flex items-center gap-2 text-xs font-semibold text-stone-500">
            <a href="{{ route('home') }}" class="hover:text-red-800 hover:underline">Beranda</a>
            <span>/</span>
            <span class="text-red-800">Kotoba</span>
        </div>
        <h1 class="mt-2 text-2xl font-extrabold text-stone-900 sm:text-3xl">Kosakata JFT-Basic (Kotoba)</h1>
        <p class="mt-1 max-w-2xl text-sm text-stone-600">
            Pelajari kosakata buku JFT per hari atau jelajahi daftar kosakata lengkap dengan filter topik dan mode hafalan.
        </p>

        <nav aria-label="Materi kosakata" class="mt-5 -mb-5 flex flex-wrap gap-x-6 gap-y-1">
            <a href="{{ route('study.kotoba') }}" @if (isset($bookDays)) aria-current="page" @endif
               @class(['inline-flex min-h-11 items-center border-b-2 px-1 text-sm font-semibold transition', 'border-red-800 text-stone-900' => isset($bookDays), 'border-transparent text-stone-500 hover:text-stone-900' => !isset($bookDays)])>
                Kotoba Buku JFT
            </a>
            <a href="{{ route('study.kotoba', ['mode' => 'regular']) }}" @if (!isset($bookDays)) aria-current="page" @endif
               @class(['inline-flex min-h-11 items-center border-b-2 px-1 text-sm font-semibold transition', 'border-red-800 text-stone-900' => !isset($bookDays), 'border-transparent text-stone-500 hover:text-stone-900' => isset($bookDays)])>
                Kosakata JFT-Basic
            </a>
        </nav>
    </div>
</div>

@isset($bookDays)
    @include('study.kotoba-book')
@else
<div class="mx-auto max-w-6xl px-4 py-6 sm:px-6 lg:px-8"
     x-data="kotobaApp({{ \Illuminate\Support\Js::from($kotobaList) }})">

    <!-- Toolbar Toggle -->
    <div class="mb-4 flex flex-col items-stretch justify-between gap-2.5 sm:flex-row sm:flex-wrap sm:items-center">
        <button @click="toggleHideMeaning()" type="button"
                :aria-pressed="hideMeaning"
                :class="hideMeaning ? 'border-red-800 bg-red-800 text-white' : 'border-stone-300 bg-white text-stone-800 hover:border-stone-500'"
                class="min-h-11 border px-4 py-2 text-xs font-semibold transition sm:text-sm">
            <span x-text="hideMeaning ? 'Tampilkan Semua Arti' : 'Sembunyikan Arti (Hafalan)'"></span>
        </button>

        <!-- View Mode Toggle -->
        <div class="grid grid-cols-2 gap-1 sm:inline-flex">
            <button @click="viewMode = 'table'" type="button"
                    :class="viewMode === 'table' ? 'border-stone-900 bg-stone-900 text-white' : 'border-stone-300 bg-white text-stone-700 hover:border-stone-500'"
                    class="min-h-10 border px-4 py-1.5 text-xs font-semibold transition">
                Tabel
            </button>
            <button @click="viewMode = 'grid'" type="button"
                    :class="viewMode === 'grid' ? 'border-stone-900 bg-stone-900 text-white' : 'border-stone-300 bg-white text-stone-700 hover:border-stone-500'"
                    class="min-h-10 border px-4 py-1.5 text-xs font-semibold transition">
                Kartu
            </button>
        </div>
    </div>

    <!-- Search & Filter Panel -->
    <div class="mb-6 border border-stone-300 bg-[#fbf9f4] p-3.5 sm:p-4">
        <div class="grid grid-cols-1 gap-2.5 md:grid-cols-12">
            <div class="min-w-0 md:col-span-6">
                <input x-model.debounce.150ms="search" type="text"
                       placeholder="Cari kata Jepang, hiragana, romaji, atau arti..."
                       class="min-h-11 w-full border border-stone-300 bg-white px-3.5 py-2 text-sm text-stone-900 placeholder:text-stone-400 focus:border-red-800 focus:outline-none">
            </div>

            <div class="min-w-0 md:col-span-3">
                <select x-model="selectedCategory"
                        class="min-h-11 w-full border border-stone-300 bg-white px-3 py-2 text-sm text-stone-900 focus:border-red-800 focus:outline-none">
                    <option value="">Semua Jenis Kata</option>
                    @foreach($categories as $category)
                        <option value="{{ $category }}">{{ $category }}</option>
                    @endforeach
                </select>
            </div>

            <div class="min-w-0 md:col-span-3">
                <select x-model="selectedTopic"
                        class="min-h-11 w-full border border-stone-300 bg-white px-3 py-2 text-sm text-stone-900 focus:border-red-800 focus:outline-none">
                    <option value="">Semua Topik</option>
                    @foreach($topics as $topic)
                        <option value="{{ $topic }}">{{ $topic }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="mt-3 flex flex-wrap items-center justify-between gap-2 text-xs text-stone-600">
            <span>Ditemukan <strong class="text-stone-900" x-text="filteredItems.length"></strong> dari <span x-text="items.length"></span> kosakata</span>
            <button x-show="search || selectedCategory || selectedTopic" x-cloak @click="resetFilters()" type="button"
                    class="font-semibold text-red-800 hover:underline">
                Reset Filter
            </button>
        </div>
    </div>

    <!-- TABLE VIEW -->
    <div x-show="viewMode === 'table' && filteredItems.length > 0" x-cloak
         x-ref="vocabularyTable" class="scroll-mt-4 overflow-hidden border border-stone-300 bg-white">
        <div class="overflow-x-auto">
            <table role="table" class="block w-full divide-y divide-stone-200 text-sm lg:table">
                <thead role="rowgroup" class="sr-only border-b border-stone-300 bg-[#fbf9f4] text-left text-xs font-semibold uppercase tracking-wider text-stone-500 lg:not-sr-only lg:table-header-group">
                    <tr role="row">
                        <th class="px-4 py-3">Kosakata</th>
                        <th class="px-4 py-3">Cara Baca</th>
                        <th class="px-4 py-3">Arti (Indonesia)</th>
                        <th class="px-4 py-3">Kategori / Topik</th>
                        <th class="px-4 py-3">Contoh Kalimat</th>
                    </tr>
                </thead>
                <tbody role="rowgroup" class="block divide-y divide-stone-200 lg:table-row-group">
                    <template x-for="item in pageItems" :key="item.id">
                        <tr role="row" class="grid grid-cols-2 items-start gap-x-3 gap-y-2 px-3 py-3 transition hover:bg-[#fbf9f4] lg:table-row lg:p-0">
                            <td role="cell" class="min-w-0 font-jp text-lg font-bold wrap-anywhere text-stone-900 lg:px-4 lg:py-3.5">
                                <div class="flex items-center gap-2">
                                    <button type="button" @click="speakJp(item.reading || item.word)"
                                            aria-label="Dengarkan kosakata"
                                            class="inline-flex h-7 w-7 shrink-0 items-center justify-center border border-stone-300 bg-white text-stone-600 transition hover:border-red-800 hover:text-red-800">
                                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M11 5L6 9H2v6h4l5 4V5zm4.54 3.46a5 5 0 010 7.07" />
                                        </svg>
                                    </button>
                                    <span x-text="item.word"></span>
                                </div>
                            </td>
                            <td role="cell" class="min-w-0 wrap-anywhere lg:px-4 lg:py-3.5">
                                <div class="font-jp font-medium text-stone-800" x-text="item.reading"></div>
                                <div class="text-xs text-stone-500" x-text="item.romaji"></div>
                            </td>
                            <td role="cell" class="col-span-2 min-w-0 wrap-anywhere lg:px-4 lg:py-3.5">
                                <button @click="togglePeek(item.id)" type="button" class="text-left">
                                    <span x-show="!hideMeaning || peekedIds.includes(item.id)"
                                          class="font-semibold text-red-800" x-text="item.meaning"></span>
                                    <span x-show="hideMeaning && !peekedIds.includes(item.id)" x-cloak
                                          class="inline-flex min-h-10 items-center border border-dashed border-stone-400 bg-[#fbf9f4] px-3 py-1 text-xs font-semibold text-stone-600 hover:border-red-800 hover:text-red-800 lg:min-h-0">
                                        Ketuk untuk intip arti
                                    </span>
                                </button>
                            </td>
                            <td role="cell" class="col-span-2 flex flex-wrap gap-1 lg:table-cell lg:px-4 lg:py-3.5">
                                <span class="inline-block border border-stone-300 bg-[#fbf9f4] px-2 py-0.5 text-[11px] font-semibold text-stone-700" x-text="item.category"></span>
                                <span class="inline-block border border-stone-200 bg-stone-50 px-2 py-0.5 text-[11px] font-medium text-stone-600" x-text="item.topic"></span>
                            </td>
                            <td role="cell" class="col-span-2 min-w-0 wrap-anywhere lg:px-4 lg:py-3.5">
                                <div class="font-jp text-stone-800" x-text="item.example_jp"></div>
                                <div x-show="!hideMeaning || peekedIds.includes(item.id)" class="mt-0.5 text-xs text-stone-500" x-text="item.example_id"></div>
                            </td>
                        </tr>
                    </template>
                </tbody>
            </table>
        </div>
        <nav x-show="totalPages > 1" aria-label="Halaman tabel kosakata"
             class="flex flex-wrap items-center justify-between gap-3 border-t border-stone-300 bg-[#fbf9f4] px-4 py-3 text-xs">
            <span class="tabular-nums text-stone-600" aria-live="polite"
                  x-text="`${pageOffset + 1}–${pageOffset + pageItems.length} dari ${filteredItems.length} kosakata`"></span>
            <div class="grid w-full grid-cols-2 items-center gap-2 text-center sm:flex sm:w-auto">
                <button type="button" @click="changePage(page - 1)" :disabled="page === 1"
                        class="min-h-10 border border-stone-300 bg-white px-3 py-1.5 font-semibold text-stone-800 hover:bg-stone-100 disabled:opacity-40">
                    &larr; Sebelumnya
                </button>
                <span class="col-span-2 row-start-1 tabular-nums text-stone-600" x-text="`Halaman ${page} dari ${totalPages}`"></span>
                <button type="button" @click="changePage(page + 1)" :disabled="page >= totalPages"
                        class="min-h-10 border border-stone-300 bg-white px-3 py-1.5 font-semibold text-stone-800 hover:bg-stone-100 disabled:opacity-40">
                    Berikutnya &rarr;
                </button>
            </div>
        </nav>
    </div>

    <!-- GRID VIEW -->
    <template x-if="viewMode === 'grid'">
        <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3">
            <template x-for="item in filteredItems" :key="item.id">
                <div class="flex min-w-0 flex-col justify-between border border-stone-300 bg-white p-4 sm:p-5">
                    <div>
                        <div class="flex flex-wrap items-start justify-between gap-2">
                            <div class="flex min-w-0 items-start gap-2">
                                <button type="button" @click="speakJp(item.reading || item.word)"
                                        aria-label="Dengarkan kosakata"
                                        class="mt-0.5 inline-flex h-7 w-7 shrink-0 items-center justify-center border border-stone-300 bg-[#fbf9f4] text-stone-600 transition hover:border-red-800 hover:text-red-800">
                                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 5L6 9H2v6h4l5 4V5zm4.54 3.46a5 5 0 010 7.07" />
                                    </svg>
                                </button>
                                <div class="min-w-0 wrap-anywhere">
                                    <div class="font-jp text-xl font-bold text-stone-900 sm:text-2xl" x-text="item.word"></div>
                                    <div class="mt-0.5 text-xs">
                                        <span class="font-jp font-semibold text-stone-700" x-text="item.reading"></span>
                                        <span class="ml-1 text-stone-400" x-text="'(' + item.romaji + ')'"></span>
                                    </div>
                                </div>
                            </div>
                            <span class="border border-stone-300 bg-[#fbf9f4] px-2 py-0.5 text-[11px] font-semibold text-stone-600" x-text="item.topic"></span>
                        </div>

                        <div class="mt-3.5">
                            <button @click="togglePeek(item.id)" type="button" class="w-full text-left">
                                <div x-show="!hideMeaning || peekedIds.includes(item.id)"
                                     class="border-l-2 border-red-800 bg-[#f6f2ea] px-3 py-2 text-sm font-bold text-stone-900"
                                     x-text="item.meaning"></div>
                                <div x-show="hideMeaning && !peekedIds.includes(item.id)" x-cloak
                                     class="border border-dashed border-stone-400 bg-[#fbf9f4] px-3 py-2 text-center text-xs font-semibold text-stone-600">
                                    Ketuk untuk melihat arti
                                </div>
                            </button>
                        </div>
                    </div>

                    <div class="mt-3.5 border-t border-stone-200 pt-3 text-xs">
                        <div class="font-jp leading-relaxed wrap-anywhere text-stone-800" x-text="item.example_jp"></div>
                        <div x-show="!hideMeaning || peekedIds.includes(item.id)" class="mt-1 text-stone-500" x-text="item.example_id"></div>
                    </div>
                </div>
            </template>
        </div>
    </template>

    <!-- Empty State -->
    <div x-show="filteredItems.length === 0" x-cloak class="mt-6 border border-dashed border-stone-400 bg-white p-8 text-center">
        <p class="text-sm font-semibold text-stone-700">Tidak ada kosakata yang cocok dengan pencarian Anda.</p>
        <button @click="resetFilters()" type="button" class="mt-3 min-h-10 border border-stone-300 bg-[#fbf9f4] px-4 py-1.5 text-xs font-semibold text-stone-800 hover:border-stone-500">
            Tampilkan semua kosakata
        </button>
    </div>
</div>

<script>
function kotobaApp(items) {
    return {
        items: items,
        search: '',
        selectedCategory: '',
        selectedTopic: '',
        hideMeaning: false,
        peekedIds: [],
        viewMode: 'table',
        page: 1,
        pageSize: 25,

        init() {
            for (const field of ['search', 'selectedCategory', 'selectedTopic']) {
                this.$watch(field, () => this.page = 1);
            }
        },

        get filteredItems() {
            const q = this.search.trim().toLowerCase();
            return this.items.filter(item => {
                if (this.selectedCategory && item.category !== this.selectedCategory) return false;
                if (this.selectedTopic && item.topic !== this.selectedTopic) return false;
                if (!q) return true;
                return (
                    item.word.toLowerCase().includes(q) ||
                    item.reading.toLowerCase().includes(q) ||
                    item.romaji.toLowerCase().includes(q) ||
                    item.meaning.toLowerCase().includes(q)
                );
            });
        },

        get totalPages() {
            return Math.ceil(this.filteredItems.length / this.pageSize);
        },

        get pageOffset() {
            return (this.page - 1) * this.pageSize;
        },

        get pageItems() {
            return this.filteredItems.slice(this.pageOffset, this.pageOffset + this.pageSize);
        },

        changePage(page) {
            if (page < 1 || page > this.totalPages) return;

            this.page = page;
            this.$nextTick(() => this.$refs.vocabularyTable.scrollIntoView({ block: 'start' }));
        },

        toggleHideMeaning() {
            this.hideMeaning = !this.hideMeaning;
            this.peekedIds = [];
        },

        togglePeek(id) {
            if (!this.hideMeaning) return;
            if (this.peekedIds.includes(id)) {
                this.peekedIds = this.peekedIds.filter(x => x !== id);
            } else {
                this.peekedIds.push(id);
            }
        },

        resetFilters() {
            this.search = '';
            this.selectedCategory = '';
            this.selectedTopic = '';
        }
    };
}
</script>
@endisset
@endsection
