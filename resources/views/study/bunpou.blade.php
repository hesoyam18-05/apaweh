@extends('layouts.app')

@section('title', 'List Bunpou (Tata Bahasa) — JFT-Basic')

@section('content')
<div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-5 sm:py-8"
     x-data="bunpouApp({{ \Illuminate\Support\Js::from($bunpouList) }}, {{ \Illuminate\Support\Js::from($categories) }})">

    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-6">
        <div>
            <div class="flex items-center gap-2 text-xs font-semibold text-amber-600 uppercase tracking-wider">
                <a href="{{ route('home') }}" class="hover:underline">Beranda</a>
                <span>/</span>
                <span>List Bunpou</span>
            </div>
            <h1 class="mt-1 text-2xl sm:text-3xl font-extrabold text-slate-900">Tata Bahasa JFT-Basic (Bunpou)</h1>
            <p class="text-sm text-slate-500 mt-1">Pola kalimat inti CEFR A2 lengkap dengan rumus pembentukan, penjelasan, dan contoh penggunaan.</p>
        </div>

        <button @click="showFurigana = !showFurigana" type="button"
                :class="showFurigana ? 'bg-slate-900 text-white' : 'bg-white text-slate-700 border border-stone-200 hover:bg-stone-100'"
                class="min-h-11 self-start rounded-xl px-4 py-2.5 text-xs font-semibold transition">
            <span x-text="showFurigana ? '✓ Furigana Hiragana Aktif' : 'Tampilkan Furigana Hiragana'"></span>
        </button>
    </div>

    <!-- Search & Category Pills -->
    <div class="rounded-2xl border border-stone-200 bg-white p-4 shadow-sm mb-6 space-y-3">
        <input x-model.debounce.150ms="search" type="text"
               placeholder="Cari pola kalimat, arti, atau penjelasan..."
               class="min-h-11 w-full rounded-xl border border-stone-200 bg-stone-50 px-4 py-2.5 text-base sm:text-sm text-slate-800 focus:border-amber-500 focus:bg-white focus:outline-none">

        <div class="flex flex-wrap gap-2">
            <button @click="selectedCategory = 'ALL'" type="button"
                    :class="selectedCategory === 'ALL' ? 'bg-slate-900 text-white' : 'bg-stone-100 text-slate-600 hover:bg-stone-200'"
                    class="min-h-11 rounded-full px-3.5 py-1.5 text-xs font-semibold transition">
                Semua Pola (<span x-text="items.length"></span>)
            </button>
            <template x-for="cat in categories" :key="cat">
                <button @click="selectedCategory = cat" type="button"
                        :class="selectedCategory === cat ? 'bg-slate-900 text-white' : 'bg-stone-100 text-slate-600 hover:bg-stone-200'"
                        class="min-h-11 rounded-full px-3.5 py-1.5 text-xs font-semibold transition"
                        x-text="cat"></button>
            </template>
        </div>
    </div>

    <!-- Grammar Cards -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
        <template x-for="item in filteredItems" :key="item.id">
            <article class="rounded-2xl border border-stone-200 bg-white p-4 shadow-sm sm:p-6 hover:border-amber-300 transition flex flex-col justify-between">
                <div>
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0 wrap-anywhere">
                            <span class="inline-block rounded-md bg-amber-50 px-2.5 py-0.5 text-[11px] font-bold text-amber-700"
                                  x-text="item.category"></span>
                            <h2 class="mt-2 font-jp text-2xl font-bold text-slate-900" x-text="item.pattern"></h2>
                            <p class="mt-0.5 text-base font-bold text-rose-600" x-text="item.meaning"></p>
                        </div>
                        <span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-bold text-slate-600" x-text="item.level"></span>
                    </div>

                    <div class="mt-4 rounded-xl bg-stone-50 border border-stone-200/70 px-4 py-2.5 text-xs">
                        <span class="font-bold uppercase tracking-wider text-slate-400 block mb-0.5">Pembentukan (Setsuzoku)</span>
                        <span class="font-jp font-semibold text-slate-800 wrap-anywhere" x-text="item.formation"></span>
                    </div>

                    <p class="mt-3 text-sm text-slate-600 leading-relaxed" x-text="item.explanation"></p>
                </div>

                <div class="mt-5 pt-4 border-t border-stone-100 space-y-2.5">
                    <div class="text-xs font-bold uppercase tracking-wider text-slate-400">Contoh Kalimat</div>
                    <template x-for="(ex, i) in item.examples" :key="i">
                        <div class="rounded-xl bg-amber-50/40 border border-amber-100 px-4 py-3">
                            <div class="font-jp font-semibold text-slate-900 text-sm wrap-anywhere" x-text="ex.jp"></div>
                            <div x-show="showFurigana" class="font-jp text-xs text-amber-800 mt-0.5" x-text="ex.furigana"></div>
                            <div class="text-xs text-slate-600 mt-1" x-text="ex.id"></div>
                        </div>
                    </template>
                </div>
            </article>
        </template>
    </div>

    <div x-show="filteredItems.length === 0" x-cloak class="mt-6 rounded-2xl border border-dashed border-stone-300 bg-white p-10 text-center text-sm text-slate-500">
        Tidak ada pola tata bahasa yang cocok dengan filter Anda.
    </div>
</div>

<script>
function bunpouApp(items, categories) {
    return {
        items: items,
        categories: categories,
        selectedCategory: 'ALL',
        search: '',
        showFurigana: true,

        get filteredItems() {
            const q = this.search.trim().toLowerCase();
            return this.items.filter(item => {
                if (this.selectedCategory !== 'ALL' && item.category !== this.selectedCategory) return false;
                if (!q) return true;
                return (
                    item.pattern.toLowerCase().includes(q) ||
                    item.meaning.toLowerCase().includes(q) ||
                    item.explanation.toLowerCase().includes(q) ||
                    item.formation.toLowerCase().includes(q)
                );
            });
        }
    };
}
</script>
@endsection
