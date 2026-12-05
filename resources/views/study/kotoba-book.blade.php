<section class="mx-auto max-w-7xl px-4 py-4 sm:px-6 sm:py-6 lg:px-8"
         x-data="kotobaBook({{ Illuminate\Support\Js::from($selectedBookDay['words']) }})">
    <div class="rounded-2xl border border-stone-200 bg-white p-4 shadow-sm sm:p-6">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <h1 class="text-2xl font-extrabold text-slate-900">Kotoba Buku JFT</h1>
                <p class="mt-1 text-sm text-slate-600">
                    Day {{ sprintf('%02d', $selectedBookDay['day']) }} · {{ count($selectedBookDay['words']) }} kosakata
                </p>
            </div>
            <form x-show="bookMode !== 'quiz'" method="GET" action="{{ route('study.kotoba') }}" class="flex w-full items-end gap-2 sm:w-auto">
                <input type="hidden" name="mode" value="book">
                <label class="min-w-0 flex-1 text-sm font-semibold text-slate-700">
                    Pilih hari
                    <select name="day" class="mt-1 block min-h-11 w-full rounded-lg border border-stone-300 bg-white px-3 py-2 text-base sm:text-sm">
                        @foreach ($bookDays as $day)
                            <option value="{{ $day['day'] }}" @selected($selectedBookDay['day'] === $day['day'])>
                                Day {{ sprintf('%02d', $day['day']) }}
                            </option>
                        @endforeach
                    </select>
                </label>
                <button type="submit" class="min-h-11 rounded-lg bg-slate-900 px-4 py-2 text-sm font-semibold text-white">Tampilkan</button>
            </form>
        </div>

        <div class="mt-5 flex flex-wrap gap-2 max-sm:[&>button]:flex-1" aria-label="Mode Kotoba Buku JFT">
            @foreach (['table' => 'Tabel', 'flashcard' => 'Flashcard', 'quiz' => 'Kuis'] as $mode => $label)
                <button type="button" @click="bookMode = '{{ $mode }}'" :aria-pressed="bookMode === '{{ $mode }}'"
                        :class="bookMode === '{{ $mode }}' ? 'bg-slate-900 text-white' : 'text-slate-700 hover:bg-stone-100'"
                        class="min-h-11 rounded-lg border border-stone-200 px-2 py-2 text-sm sm:px-4 font-semibold">{{ $label }}</button>
            @endforeach
        </div>

        @if ($selectedBookDay['words'] === [])
            <p x-show="bookMode !== 'quiz'" class="mt-5 text-sm text-slate-600">Kosakata untuk hari ini belum tersedia.</p>
        @else
            @include('study.book-jft-table', ['columnLabel' => 'Kosakata', 'wordField' => 'word', 'bookLabel' => 'Kotoba Buku JFT'])

            <div x-show="bookMode === 'flashcard'" x-cloak class="mx-auto mt-6 max-w-lg text-center">
                <p class="text-sm text-slate-600" x-text="'Kartu ' + (cardIndex + 1) + ' dari ' + words.length"></p>
                <button type="button" @click="revealed = !revealed" :aria-pressed="revealed"
                        class="mt-3 flex min-h-44 w-full flex-col items-center justify-center gap-2 rounded-2xl border border-indigo-200 bg-indigo-50 p-5">
                    <span lang="ja" class="font-jp text-2xl font-bold text-slate-900 wrap-anywhere sm:text-3xl" x-text="words[cardIndex].word"></span>
                    <span lang="ja" class="font-jp font-semibold text-indigo-800 wrap-anywhere" x-text="words[cardIndex].reading"></span>
                    <span x-show="revealed" class="text-slate-700" x-text="words[cardIndex].meaning"></span>
                    <span x-show="!revealed" class="text-sm text-indigo-700">Klik untuk melihat arti</span>
                </button>
                <div class="mt-3 flex justify-between gap-2 text-sm font-semibold">
                    <button type="button" @click="moveCard(-1)" :disabled="cardIndex === 0" class="min-h-11 rounded-lg border border-stone-200 px-3 py-2 disabled:opacity-40">Sebelumnya</button>
                    <button type="button" @click="moveCard(1)" :disabled="cardIndex === words.length - 1" class="min-h-11 rounded-lg border border-stone-200 px-3 py-2 disabled:opacity-40">Berikutnya</button>
                </div>
            </div>

        @endif

        @include('study.book-jft-quiz')
    </div>
</section>

<script>
function kotobaBook(words) {
    return {
        words,
        bookMode: 'table',
        page: 1,
        pageSize: 25,
        cardIndex: 0,
        revealed: false,

        get pageCount() {
            return Math.ceil(this.words.length / this.pageSize);
        },
        get pageWords() {
            const start = (this.page - 1) * this.pageSize;
            return this.words.slice(start, start + this.pageSize);
        },
        moveCard(step) {
            const next = this.cardIndex + step;
            if (next >= 0 && next < this.words.length) {
                this.cardIndex = next;
                this.revealed = false;
            }
        },
    };
}
</script>
