@extends('layouts.app')

@section('title', 'List Kosakata (Kotoba) — JFT-Basic')

@section('content')
<nav aria-label="Materi kosakata" class="mx-auto grid max-w-7xl grid-cols-2 gap-2 px-4 pt-5 sm:flex sm:px-6 sm:pt-8 lg:px-8
                                       [&>a]:flex [&>a]:min-h-11 [&>a]:items-center [&>a]:justify-center [&>a]:text-center">
    <a href="{{ route('study.kotoba') }}" @if (isset($bookDays)) aria-current="page" @endif
       @class(['rounded-xl px-4 py-2 text-sm font-semibold', 'bg-slate-900 text-white' => isset($bookDays), 'border border-stone-200 bg-white text-slate-700 hover:bg-stone-100' => !isset($bookDays)])>
        Kotoba Buku JFT
    </a>
    <a href="{{ route('study.kotoba', ['mode' => 'regular']) }}" @if (!isset($bookDays)) aria-current="page" @endif
       @class(['rounded-xl px-4 py-2 text-sm font-semibold', 'bg-slate-900 text-white' => !isset($bookDays), 'border border-stone-200 bg-white text-slate-700 hover:bg-stone-100' => isset($bookDays)])>
        Kosakata JFT-Basic
    </a>
</nav>

@isset($bookDays)
    @include('study.kotoba-book')
@else
<div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-5 sm:py-8"
     x-data="kotobaApp({{ \Illuminate\Support\Js::from($kotobaList) }})">

    <!-- Header -->
    <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-4 mb-6">
        <div>
            <div class="flex items-center gap-2 text-xs font-semibold text-indigo-600 uppercase tracking-wider">
                <a href="{{ route('home') }}" class="hover:underline">Beranda</a>
                <span>/</span>
                <span>List Kosakata</span>
            </div>
            <h1 class="mt-1 text-2xl sm:text-3xl font-extrabold text-slate-900">Kosakata JFT-Basic (Kotoba)</h1>
            <p class="text-sm text-slate-500 mt-1">Cari kata, filter berdasarkan topik atau jenis kata, dan aktifkan mode sembunyikan arti untuk latihan hafalan.</p>
        </div>

        <!-- Toolbar Toggle -->
        <div class="flex flex-col items-stretch gap-2.5 sm:flex-row sm:flex-wrap sm:items-center [&_button]:min-h-11">
            <!-- Toggle Hide Meaning -->
            <button @click="toggleHideMeaning()" type="button"
                    :class="hideMeaning ? 'bg-amber-500 text-white border-amber-500 shadow-sm' : 'bg-white text-slate-700 border-stone-200 hover:bg-stone-100'"
                    class="inline-flex items-center justify-center gap-2 rounded-xl border px-4 py-2.5 text-sm font-semibold transition">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path x-show="!hideMeaning" stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                    <path x-show="hideMeaning" x-cloak stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    <path x-show="hideMeaning" x-cloak stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                </svg>
                <span x-text="hideMeaning ? 'Tampilkan Semua Arti' : 'Sembunyikan Arti (Hafalan)'"></span>
            </button>

            <!-- View Mode Toggle -->
            <div class="grid grid-cols-2 rounded-xl border border-stone-200 bg-white p-1 sm:inline-flex">
                <button @click="viewMode = 'table'" type="button"
                        :class="viewMode === 'table' ? 'bg-slate-900 text-white' : 'text-slate-600 hover:text-slate-900'"
                        class="rounded-lg px-3 py-1.5 text-xs font-semibold transition">
                    Tabel
                </button>
                <button @click="viewMode = 'grid'" type="button"
                        :class="viewMode === 'grid' ? 'bg-slate-900 text-white' : 'text-slate-600 hover:text-slate-900'"
                        class="rounded-lg px-3 py-1.5 text-xs font-semibold transition">
                    Kartu
                </button>
            </div>
        </div>
    </div>

    <!-- Search & Filter Panel -->
    <div class="rounded-2xl border border-stone-200 bg-white p-4 shadow-sm mb-6">
        <div class="grid grid-cols-1 gap-3 md:grid-cols-12">
            <div class="md:col-span-6 relative">
                <svg class="pointer-events-none absolute left-3.5 top-3 h-5 w-5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
                <input x-model.debounce.150ms="search" type="text"
                       placeholder="Cari kata Jepang, hiragana, romaji, atau arti..."
                       class="min-h-11 w-full rounded-xl border border-stone-200 bg-stone-50 pl-10 pr-4 py-2.5 text-base text-slate-800 focus:border-indigo-500 focus:bg-white focus:outline-none sm:text-sm">
            </div>

            <div class="md:col-span-3">
                <select x-model="selectedCategory"
                        class="min-h-11 w-full rounded-xl border border-stone-200 bg-stone-50 px-3.5 py-2.5 text-base text-slate-800 focus:border-indigo-500 focus:bg-white focus:outline-none sm:text-sm">
                    <option value="">Semua Jenis Kata</option>
                    @foreach($categories as $category)
                        <option value="{{ $category }}">{{ $category }}</option>
                    @endforeach
                </select>
            </div>

            <div class="md:col-span-3">
                <select x-model="selectedTopic"
                        class="min-h-11 w-full rounded-xl border border-stone-200 bg-stone-50 px-3.5 py-2.5 text-base text-slate-800 focus:border-indigo-500 focus:bg-white focus:outline-none sm:text-sm">
                    <option value="">Semua Topik</option>
                    @foreach($topics as $topic)
                        <option value="{{ $topic }}">{{ $topic }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="mt-3 flex flex-wrap items-center justify-between gap-2 text-xs text-slate-500">
            <span>Ditemukan <strong class="text-slate-800" x-text="filteredItems.length"></strong> dari <span x-text="items.length"></span> kosakata</span>
            <button x-show="search || selectedCategory || selectedTopic" x-cloak @click="resetFilters()" type="button"
                    class="font-semibold text-rose-600 hover:underline">
                Reset Filter
            </button>
        </div>
    </div>

    <!-- TABLE VIEW -->
    <div x-show="viewMode === 'table' && filteredItems.length > 0" x-cloak
         x-ref="vocabularyTable" class="scroll-mt-4 overflow-hidden rounded-2xl border border-stone-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table role="table" class="block w-full divide-y divide-stone-200 text-sm lg:table">
                <thead role="rowgroup" class="sr-only bg-stone-50 text-left text-xs font-bold uppercase tracking-wider text-slate-500 lg:not-sr-only lg:table-header-group">
                    <tr role="row">
                        <th class="px-5 py-3.5">Kosakata</th>
                        <th class="px-5 py-3.5">Cara Baca</th>
                        <th class="px-5 py-3.5">Arti (Indonesia)</th>
                        <th class="px-5 py-3.5">Kategori / Topik</th>
                        <th class="px-5 py-3.5">Contoh Kalimat</th>
                    </tr>
                </thead>
                <tbody role="rowgroup" class="block divide-y divide-stone-100 lg:table-row-group">
                    <template x-for="item in pageItems" :key="item.id">
                        <tr role="row" class="grid grid-cols-2 items-start gap-x-3 gap-y-2 px-3 py-3 transition hover:bg-stone-50/80 lg:table-row lg:p-0">
                            <td role="cell" class="font-jp text-lg font-bold text-slate-900 wrap-anywhere lg:px-5 lg:py-4" x-text="item.word"></td>
                            <td role="cell" class="wrap-anywhere lg:px-5 lg:py-4">
                                <div class="font-jp font-medium text-indigo-700" x-text="item.reading"></div>
                                <div class="text-xs text-slate-400" x-text="item.romaji"></div>
                            </td>
                            <td role="cell" class="col-span-2 wrap-anywhere lg:px-5 lg:py-4">
                                <button @click="togglePeek(item.id)" type="button" class="text-left group">
                                    <span x-show="!hideMeaning || peekedIds.includes(item.id)"
                                          class="font-semibold text-slate-800" x-text="item.meaning"></span>
                                    <span x-show="hideMeaning && !peekedIds.includes(item.id)" x-cloak
                                          class="inline-flex min-h-11 items-center gap-1.5 rounded-lg bg-stone-200/80 px-3 py-1 text-xs font-semibold text-slate-600 group-hover:bg-amber-100 group-hover:text-amber-800 transition lg:min-h-0">
                                        Klik untuk intip arti
                                    </span>
                                </button>
                            </td>
                            <td role="cell" class="col-span-2 flex flex-wrap gap-1 lg:table-cell lg:px-5 lg:py-4">
                                <span class="inline-block rounded-md bg-indigo-50 px-2 py-0.5 text-xs font-semibold text-indigo-700" x-text="item.category"></span>
                                <span class="ml-1 inline-block rounded-md bg-stone-100 px-2 py-0.5 text-xs font-medium text-slate-600" x-text="item.topic"></span>
                            </td>
                            <td role="cell" class="col-span-2 wrap-anywhere lg:px-5 lg:py-4">
                                <div class="font-jp text-slate-800" x-text="item.example_jp"></div>
                                <div x-show="!hideMeaning || peekedIds.includes(item.id)" class="text-xs text-slate-500 mt-0.5" x-text="item.example_id"></div>
                            </td>
                        </tr>
                    </template>
                </tbody>
            </table>
        </div>
        <nav x-show="totalPages > 1" aria-label="Halaman tabel kosakata"
             class="flex flex-wrap items-center justify-between gap-3 border-t border-stone-200 px-5 py-3 text-sm">
            <span class="text-slate-600" aria-live="polite"
                  x-text="`${pageOffset + 1}–${pageOffset + pageItems.length} dari ${filteredItems.length} kosakata`"></span>
            <div class="grid w-full grid-cols-2 items-center gap-2 text-center sm:flex sm:w-auto">
                <button type="button" @click="changePage(page - 1)" :disabled="page === 1"
                        class="min-h-11 rounded-lg border border-stone-200 px-3 py-1.5 font-semibold text-slate-700 hover:bg-stone-100 disabled:opacity-40">
                    Sebelumnya
                </button>
                <span class="col-span-2 row-start-1 text-slate-600" x-text="`Halaman ${page} dari ${totalPages}`"></span>
                <button type="button" @click="changePage(page + 1)" :disabled="page >= totalPages"
                        class="min-h-11 rounded-lg border border-stone-200 px-3 py-1.5 font-semibold text-slate-700 hover:bg-stone-100 disabled:opacity-40">
                    Berikutnya
                </button>
            </div>
        </nav>
    </div>

    <!-- GRID VIEW -->
    <template x-if="viewMode === 'grid'">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            <template x-for="item in filteredItems" :key="item.id">
                <div class="rounded-2xl border border-stone-200 bg-white p-5 shadow-sm flex flex-col justify-between">
                    <div>
                        <div class="flex flex-wrap items-start justify-between gap-2">
                            <div class="min-w-0 wrap-anywhere">
                                <div class="font-jp text-2xl font-bold text-slate-900" x-text="item.word"></div>
                                <div class="text-xs mt-0.5">
                                    <span class="font-jp font-semibold text-indigo-700" x-text="item.reading"></span>
                                    <span class="text-slate-400 ml-1" x-text="'(' + item.romaji + ')'"></span>
                                </div>
                            </div>
                            <span class="rounded-full bg-stone-100 px-2.5 py-0.5 text-[11px] font-semibold text-slate-600" x-text="item.topic"></span>
                        </div>

                        <div class="mt-4">
                            <button @click="togglePeek(item.id)" type="button" class="w-full text-left">
                                <div x-show="!hideMeaning || peekedIds.includes(item.id)"
                                     class="rounded-xl bg-indigo-50/70 px-3.5 py-2 text-sm font-bold text-indigo-950"
                                     x-text="item.meaning"></div>
                                <div x-show="hideMeaning && !peekedIds.includes(item.id)" x-cloak
                                     class="rounded-xl border border-dashed border-amber-300 bg-amber-50 px-3.5 py-2 text-xs font-semibold text-amber-800 text-center">
                                    Klik untuk melihat arti
                                </div>
                            </button>
                        </div>
                    </div>

                    <div class="mt-4 pt-3 border-t border-stone-100 text-xs">
                        <div class="font-jp text-slate-800 leading-relaxed" x-text="item.example_jp"></div>
                        <div x-show="!hideMeaning || peekedIds.includes(item.id)" class="text-slate-500 mt-1" x-text="item.example_id"></div>
                    </div>
                </div>
            </template>
        </div>
    </template>

    <!-- Empty State -->
    <div x-show="filteredItems.length === 0" x-cloak class="mt-6 rounded-2xl border border-dashed border-stone-300 bg-white p-10 text-center">
        <p class="text-sm font-semibold text-slate-700">Tidak ada kosakata yang cocok dengan pencarian Anda.</p>
        <button @click="resetFilters()" type="button" class="mt-3 text-xs font-semibold text-indigo-600 hover:underline">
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
