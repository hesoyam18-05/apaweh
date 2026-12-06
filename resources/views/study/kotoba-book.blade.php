<section class="mx-auto max-w-6xl px-4 py-6 sm:px-6 lg:px-8"
         x-data="kotobaBook({{ Illuminate\Support\Js::from($selectedBookDay['words']) }})">
    <div class="border border-stone-300 bg-white p-4 sm:p-6">
        <div class="flex flex-col gap-3 border-b border-stone-200 pb-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h2 class="font-serif text-xl font-extrabold text-stone-900">Kotoba Buku JFT</h2>
                <p class="mt-0.5 text-xs text-stone-600">
                    Day {{ sprintf('%02d', $selectedBookDay['day']) }} · {{ count($selectedBookDay['words']) }} kosakata
                </p>
            </div>
            <form x-show="bookMode !== 'quiz'" method="GET" action="{{ route('study.kotoba') }}" class="flex w-full items-end gap-2 sm:w-auto">
                <input type="hidden" name="mode" value="book">
                <label class="min-w-0 flex-1 text-xs font-bold uppercase tracking-wider text-stone-500">
                    Pilih hari
                    <select name="day" class="mt-1 block min-h-11 w-full border border-stone-300 bg-[#fbf9f4] px-3 py-2 text-sm font-semibold text-stone-900 focus:border-red-800 focus:bg-white focus:outline-none">
                        @foreach ($bookDays as $day)
                            <option value="{{ $day['day'] }}" @selected($selectedBookDay['day'] === $day['day'])>
                                Day {{ sprintf('%02d', $day['day']) }}
                            </option>
                        @endforeach
                    </select>
                </label>
                <button type="submit" class="min-h-11 bg-stone-900 px-4 py-2 text-xs font-semibold text-white transition hover:bg-stone-800 sm:text-sm">Tampilkan</button>
            </form>
        </div>

        <div class="mt-4 grid grid-cols-3 gap-2 sm:flex sm:flex-wrap" aria-label="Mode Kotoba Buku JFT">
            @foreach (['table' => 'Tabel', 'flashcard' => 'Flashcard', 'quiz' => 'Kuis'] as $mode => $label)
                <button type="button" @click="bookMode = '{{ $mode }}'" :aria-pressed="bookMode === '{{ $mode }}'"
                        :class="bookMode === '{{ $mode }}' ? 'border-stone-900 bg-stone-900 text-white' : 'border-stone-300 bg-[#fbf9f4] text-stone-700 hover:border-stone-500'"
                        class="min-h-10 border px-2 py-2 text-xs font-semibold transition sm:px-4 sm:text-sm">{{ $label }}</button>
            @endforeach
        </div>

        @if ($selectedBookDay['words'] === [])
            <p x-show="bookMode !== 'quiz'" class="mt-5 text-sm text-stone-600">Kosakata untuk hari ini belum tersedia.</p>
        @else
            @include('study.book-jft-table', ['columnLabel' => 'Kosakata', 'wordField' => 'word', 'bookLabel' => 'Kotoba Buku JFT'])

            <div x-show="bookMode === 'flashcard'" x-cloak class="mx-auto mt-6 max-w-xl text-center">
                <p class="mb-2 text-xs font-semibold tabular-nums text-stone-500" x-text="'Kartu ' + (cardIndex + 1) + ' dari ' + words.length"></p>
                <button type="button" @click="revealed = !revealed" :aria-pressed="revealed"
                        class="flex min-h-48 w-full cursor-pointer flex-col items-center justify-center gap-2 border border-stone-300 bg-[#fbf9f4] p-6 transition hover:border-stone-500">
                    <span lang="ja" class="font-jp text-2xl font-bold wrap-anywhere text-stone-900 sm:text-4xl" x-text="words[cardIndex].word"></span>
                    <span lang="ja" class="font-jp text-sm font-semibold wrap-anywhere text-stone-600" x-text="words[cardIndex].reading"></span>
                    <span x-show="revealed" class="mt-2 font-serif text-lg font-bold text-red-800 wrap-anywhere" x-text="words[cardIndex].meaning"></span>
                    <span x-show="!revealed" class="mt-2 text-xs font-semibold text-red-800">Ketuk untuk melihat arti</span>
                </button>
                <div class="mt-3 flex items-center justify-between gap-2 text-xs font-semibold sm:text-sm">
                    <button type="button" @click="moveCard(-1)" :disabled="cardIndex === 0" class="min-h-11 border border-stone-300 bg-white px-4 py-2 text-stone-800 hover:bg-stone-100 disabled:opacity-40">&larr; Sebelumnya</button>
                    <button type="button" @click="speakJp(words[cardIndex].reading)"
                            class="inline-flex min-h-11 items-center gap-1.5 border border-stone-300 bg-[#fbf9f4] px-3.5 py-2 text-stone-800 hover:border-red-800 hover:text-red-800">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M11 5L6 9H2v6h4l5 4V5zm4.54 3.46a5 5 0 010 7.07" />
                        </svg>
                        Dengar
                    </button>
                    <button type="button" @click="moveCard(1)" :disabled="cardIndex === words.length - 1" class="min-h-11 bg-stone-900 px-4 py-2 text-white hover:bg-stone-800 disabled:opacity-40">Berikutnya &rarr;</button>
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
