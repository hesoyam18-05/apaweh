<div x-show="bookMode === 'table'" class="mt-5 overflow-hidden rounded-xl border border-stone-200">
    <div class="overflow-x-auto">
        <table role="table" class="block w-full divide-y divide-stone-200 text-left text-sm sm:table">
            <thead role="rowgroup" class="sr-only bg-stone-50 text-slate-700 sm:not-sr-only sm:table-header-group">
                <tr role="row">
                    <th scope="col" class="px-4 py-3">{{ $columnLabel }}</th>
                    <th scope="col" class="px-4 py-3">Cara Baca</th>
                    <th scope="col" class="px-4 py-3">Arti</th>
                </tr>
            </thead>
            <tbody role="rowgroup" class="block divide-y divide-stone-100 sm:table-row-group">
                <template x-for="(word, index) in pageWords" :key="page * pageSize + index">
                    <tr role="row" class="grid grid-cols-2 gap-x-3 px-3 py-3 sm:table-row sm:p-0">
                        <td role="cell" lang="ja" class="font-jp text-base font-bold wrap-anywhere sm:px-4 sm:py-3" x-text="word.{{ $wordField }}"></td>
                        <td role="cell" lang="ja" class="col-start-1 row-start-2 font-jp text-slate-600 wrap-anywhere sm:px-4 sm:py-3" x-text="word.reading"></td>
                        <td role="cell" class="col-start-2 row-span-2 row-start-1 self-center wrap-anywhere sm:px-4 sm:py-3" x-text="word.meaning"></td>
                    </tr>
                </template>
            </tbody>
        </table>
    </div>
    <nav x-show="pageCount > 1" class="grid grid-cols-2 items-center gap-2 border-t border-stone-200 p-3 text-sm sm:flex sm:justify-between"
         aria-label="Halaman tabel {{ $bookLabel }}">
        <button type="button" @click="page--" :disabled="page === 1" class="min-h-11 rounded-lg border border-stone-200 px-3 py-2 disabled:opacity-40">Sebelumnya</button>
        <span aria-live="polite" class="col-span-2 row-start-1 text-center sm:order-none" x-text="'Halaman ' + page + ' dari ' + pageCount"></span>
        <button type="button" @click="page++" :disabled="page >= pageCount" class="min-h-11 rounded-lg border border-stone-200 px-3 py-2 disabled:opacity-40">Berikutnya</button>
    </nav>
</div>
