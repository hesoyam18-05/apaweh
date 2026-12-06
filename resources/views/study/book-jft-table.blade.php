<div x-show="bookMode === 'table'" class="mt-5 overflow-hidden border border-stone-300 bg-white">
    <div class="overflow-x-auto">
        <table role="table" class="block w-full divide-y divide-stone-200 text-left text-sm sm:table">
            <thead role="rowgroup" class="sr-only border-b border-stone-300 bg-[#fbf9f4] text-xs uppercase tracking-wider text-stone-500 sm:not-sr-only sm:table-header-group">
                <tr role="row">
                    <th scope="col" class="px-4 py-2.5 font-semibold">{{ $columnLabel }}</th>
                    <th scope="col" class="px-4 py-2.5 font-semibold">Cara Baca</th>
                    <th scope="col" class="px-4 py-2.5 font-semibold">Arti</th>
                </tr>
            </thead>
            <tbody role="rowgroup" class="block divide-y divide-stone-200 sm:table-row-group">
                <template x-for="(word, index) in pageWords" :key="page * pageSize + index">
                    <tr role="row" class="grid grid-cols-2 gap-x-3 px-3 py-3 hover:bg-[#fbf9f4] sm:table-row sm:p-0">
                        <td role="cell" lang="ja" class="min-w-0 font-jp text-base font-bold wrap-anywhere text-stone-900 sm:px-4 sm:py-3">
                            <div class="flex items-center gap-2">
                                <button type="button" @click="speakJp(word.reading)"
                                        aria-label="Dengarkan pengucapan"
                                        title="Dengarkan pengucapan"
                                        class="inline-flex h-7 w-7 shrink-0 items-center justify-center border border-stone-300 bg-white text-stone-600 transition hover:border-red-800 hover:text-red-800">
                                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 5L6 9H2v6h4l5 4V5zm4.54 3.46a5 5 0 010 7.07" />
                                    </svg>
                                </button>
                                <span x-text="word.{{ $wordField }}"></span>
                            </div>
                        </td>
                        <td role="cell" lang="ja" class="col-start-1 row-start-2 min-w-0 font-jp text-xs wrap-anywhere text-stone-600 sm:px-4 sm:py-3 sm:text-sm" x-text="word.reading"></td>
                        <td role="cell" class="col-start-2 row-span-2 row-start-1 min-w-0 self-center text-sm wrap-anywhere text-stone-800 sm:px-4 sm:py-3" x-text="word.meaning"></td>
                    </tr>
                </template>
            </tbody>
        </table>
    </div>
    <nav x-show="pageCount > 1" class="grid grid-cols-2 items-center gap-2 border-t border-stone-300 bg-[#fbf9f4] p-3 text-xs sm:flex sm:justify-between"
         aria-label="Halaman tabel {{ $bookLabel }}">
        <button type="button" @click="page--" :disabled="page === 1" class="min-h-10 border border-stone-300 bg-white px-3 py-2 font-semibold text-stone-800 hover:bg-stone-100 disabled:opacity-40">&larr; Sebelumnya</button>
        <span aria-live="polite" class="col-span-2 row-start-1 text-center font-medium tabular-nums text-stone-600 sm:order-none" x-text="'Halaman ' + page + ' dari ' + pageCount"></span>
        <button type="button" @click="page++" :disabled="page >= pageCount" class="min-h-10 border border-stone-300 bg-white px-3 py-2 font-semibold text-stone-800 hover:bg-stone-100 disabled:opacity-40">Berikutnya &rarr;</button>
    </nav>
</div>
