<section x-show="mode === 'story'" x-cloak
         x-data="kanjiStoryApp({{ \Illuminate\Support\Js::from($kanjiStories) }}, {{ \Illuminate\Support\Js::from($bookCards) }})"
         class="mt-6 space-y-5">

    <!-- Panel Pengaturan Cerita -->
    <div class="min-w-0 border border-stone-300 bg-[#fbf9f4] p-4 sm:p-5">
        <div class="flex flex-col gap-3 border-b border-stone-300 pb-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="font-serif text-xl font-extrabold text-stone-900">Latihan Membaca Cerita Panjang</h2>
                <p class="mt-0.5 text-xs text-stone-600">
                    Pilih rentang Day kanji dan tingkat pola kalimat (hanya memakai pola bunpou di situs ini). Kanji di luar pilihan otomatis diubah ke hiragana.
                </p>
            </div>
            <button type="button" @click="generateNewStory()"
                    class="min-h-11 w-full shrink-0 bg-red-800 px-5 py-2 text-xs font-semibold text-white transition hover:bg-red-900 sm:w-auto sm:text-sm">
                Buat Cerita Baru (Acak) &rarr;
            </button>
        </div>

        <div class="mt-4 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <!-- Rentang Day Kanji -->
            <div class="min-w-0">
                <span class="block text-xs font-bold uppercase tracking-wider text-stone-500">Kanji yang Dipilih (Day)</span>
                <div class="mt-1.5 grid grid-cols-2 gap-2">
                    <label class="min-w-0 text-[11px] font-semibold text-stone-600">
                        Dari
                        <select x-model.number="startDay" @change="onSelectionChanged()"
                                class="mt-1 block min-h-10 w-full border border-stone-300 bg-white px-2.5 py-1.5 text-xs font-semibold text-stone-900 focus:border-red-800 focus:outline-none">
                            @foreach ($bookDays as $day)
                                <option value="{{ $day['day'] }}">Day {{ sprintf('%02d', $day['day']) }}</option>
                            @endforeach
                        </select>
                    </label>
                    <label class="min-w-0 text-[11px] font-semibold text-stone-600">
                        Sampai
                        <select x-model.number="endDay" @change="onSelectionChanged()"
                                class="mt-1 block min-h-10 w-full border border-stone-300 bg-white px-2.5 py-1.5 text-xs font-semibold text-stone-900 focus:border-red-800 focus:outline-none">
                            @foreach ($bookDays as $day)
                                <option value="{{ $day['day'] }}">Day {{ sprintf('%02d', $day['day']) }}</option>
                            @endforeach
                        </select>
                    </label>
                </div>
                <div class="mt-2 flex flex-wrap gap-1">
                    <button type="button" @click="setDayRange(1, 28)" class="border border-stone-300 bg-white px-2 py-1 text-[11px] font-semibold text-stone-700 hover:border-stone-500">Semua</button>
                    <button type="button" @click="setDayRange(1, 7)" class="border border-stone-300 bg-white px-2 py-1 text-[11px] font-semibold text-stone-700 hover:border-stone-500">1–7</button>
                    <button type="button" @click="setDayRange(8, 16)" class="border border-stone-300 bg-white px-2 py-1 text-[11px] font-semibold text-stone-700 hover:border-stone-500">8–16</button>
                    <button type="button" @click="setDayRange(18, 28)" class="border border-stone-300 bg-white px-2 py-1 text-[11px] font-semibold text-stone-700 hover:border-stone-500">18–28</button>
                </div>
            </div>

            <!-- Tingkat Pola Kalimat -->
            <div class="min-w-0">
                <span class="block text-xs font-bold uppercase tracking-wider text-stone-500">Tingkat Pola Kalimat</span>
                <div class="mt-2 grid grid-cols-3 gap-1.5">
                    <button type="button" @click="setDifficulty('mudah')"
                            :class="difficulty === 'mudah' ? 'border-stone-900 bg-stone-900 text-white' : 'border-stone-300 bg-white text-stone-700 hover:border-stone-500'"
                            class="min-h-10 border px-2 py-2 text-xs font-semibold transition">
                        Mudah
                    </button>
                    <button type="button" @click="setDifficulty('sedang')"
                            :class="difficulty === 'sedang' ? 'border-stone-900 bg-stone-900 text-white' : 'border-stone-300 bg-white text-stone-700 hover:border-stone-500'"
                            class="min-h-10 border px-2 py-2 text-xs font-semibold transition">
                        Sedang
                    </button>
                    <button type="button" @click="setDifficulty('sulit')"
                            :class="difficulty === 'sulit' ? 'border-stone-900 bg-stone-900 text-white' : 'border-stone-300 bg-white text-stone-700 hover:border-stone-500'"
                            class="min-h-10 border px-2 py-2 text-xs font-semibold transition">
                        Sulit
                    </button>
                </div>
                <p class="mt-2 text-[11px] text-stone-500" x-text="difficultyDesc"></p>
            </div>

            <!-- Kepanjangan Teks -->
            <div class="min-w-0">
                <span class="block text-xs font-bold uppercase tracking-wider text-stone-500">Kepanjangan Teks</span>
                <div class="mt-2 grid grid-cols-3 gap-1.5">
                    <button type="button" @click="setStoryLength(1)"
                            :class="storyLength === 1 ? 'border-red-800 bg-red-800 text-white' : 'border-stone-300 bg-white text-stone-700 hover:border-stone-500'"
                            class="min-h-10 border px-2 py-2 text-xs font-semibold transition">
                        Sedang
                    </button>
                    <button type="button" @click="setStoryLength(2)"
                            :class="storyLength === 2 ? 'border-red-800 bg-red-800 text-white' : 'border-stone-300 bg-white text-stone-700 hover:border-stone-500'"
                            class="min-h-10 border px-2 py-2 text-xs font-semibold transition">
                        Panjang
                    </button>
                    <button type="button" @click="setStoryLength(3)"
                            :class="storyLength === 3 ? 'border-red-800 bg-red-800 text-white' : 'border-stone-300 bg-white text-stone-700 hover:border-stone-500'"
                            class="min-h-10 border px-2 py-2 text-xs font-semibold transition">
                        Ekstra
                    </button>
                </div>
                <p class="mt-2 text-[11px] text-stone-500"
                   x-text="storyLength === 1 ? '1 bagian (4 paragraf)' : (storyLength === 2 ? '2 bagian (8 paragraf · lebih banyak kanji)' : '3 bagian (12 paragraf · sangat panjang)')"></p>
            </div>

            <!-- Pilih Tema -->
            <div class="min-w-0">
                <label for="story-theme-select" class="block text-xs font-bold uppercase tracking-wider text-stone-500">Tema Utama (<span x-text="stories.length"></span> tema)</label>
                <select id="story-theme-select" x-model="selectedThemeId" @change="onThemeSelect()"
                        class="mt-2 block min-h-10 w-full border border-stone-300 bg-white px-2.5 py-1.5 text-xs font-semibold text-stone-900 focus:border-red-800 focus:outline-none">
                    <option value="AUTO">Otomatis (Berganti Tema Setiap Klik)</option>
                    <template x-for="st in stories" :key="st.id">
                        <option :value="st.id" x-text="st.theme"></option>
                    </template>
                </select>
                <label class="mt-2.5 inline-flex items-center gap-2 text-xs text-stone-700">
                    <input type="checkbox" x-model="onlySelectedKanji" class="accent-red-800">
                    <span>Hanya kanji dari Day terpilih</span>
                </label>
            </div>
        </div>
    </div>

    <!-- Area Baca Cerita -->
    <template x-if="activeChapters.length > 0">
        <article class="min-w-0 border border-stone-300 bg-white p-4 sm:p-7">
            <!-- Header Cerita + Tombol Kontrol -->
            <div class="flex flex-col gap-3 border-b border-stone-200 pb-4 sm:flex-row sm:items-start sm:justify-between">
                <div class="min-w-0">
                    <div class="flex flex-wrap items-center gap-2 text-xs font-semibold">
                        <span class="border border-red-800 px-2 py-0.5 text-[11px] text-red-800" x-text="activeChapters.map(c => c.theme).join(' · ')"></span>
                        <span class="border border-stone-300 bg-[#fbf9f4] px-2 py-0.5 text-[11px] uppercase text-stone-700" x-text="difficulty"></span>
                        <span class="text-[11px] tabular-nums text-stone-500" x-text="totalParagraphCount + ' paragraf'"></span>
                    </div>
                    <h3 class="mt-2 font-jp text-xl font-extrabold wrap-anywhere text-stone-900 sm:text-2xl"
                        :class="showFurigana ? '' : 'hide-furigana'"
                        x-html="renderAnnotatedText(activeChapters[0].level.title)"></h3>
                </div>

                <!-- Tombol Furigana, Terjemahan, Audio -->
                <div class="grid grid-cols-2 gap-2 sm:flex sm:flex-wrap sm:items-center">
                    <button type="button" @click="showFurigana = !showFurigana"
                            :aria-pressed="showFurigana"
                            :class="showFurigana ? 'border-stone-900 bg-stone-900 text-white' : 'border-stone-300 bg-[#fbf9f4] text-stone-800 hover:border-stone-500'"
                            class="min-h-10 border px-3 py-1.5 text-xs font-semibold transition">
                        <span x-text="showFurigana ? '✓ Furigana: Aktif' : 'Nyalakan Furigana'"></span>
                    </button>
                    <button type="button" @click="showTranslation = !showTranslation"
                            :aria-pressed="showTranslation"
                            :class="showTranslation ? 'border-red-800 bg-red-800 text-white' : 'border-stone-300 bg-[#fbf9f4] text-stone-800 hover:border-stone-500'"
                            class="min-h-10 border px-3 py-1.5 text-xs font-semibold transition">
                        <span x-text="showTranslation ? 'Sembunyikan Terjemahan' : 'Lihat Terjemahan'"></span>
                    </button>
                    <button type="button" @click="speakFullStory()"
                            class="col-span-2 inline-flex min-h-10 items-center justify-center gap-1.5 border border-stone-300 bg-white px-3 py-1.5 text-xs font-semibold text-stone-800 transition hover:border-red-800 hover:text-red-800 sm:col-span-1">
                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M11 5L6 9H2v6h4l5 4V5zm4.54 3.46a5 5 0 010 7.07" />
                        </svg>
                        Dengar Cerita
                    </button>
                </div>
            </div>

            <!-- Pola Bunpou yang Dipakai -->
            <div class="mt-3 flex flex-wrap items-center gap-1.5 text-[11px]">
                <span class="font-bold uppercase tracking-wider text-stone-500">Pola kalimat dipakai:</span>
                <template x-for="g in combinedGrammar" :key="g">
                    <span class="border border-stone-200 bg-[#fbf9f4] px-2 py-0.5 font-jp font-semibold text-stone-700" x-text="g"></span>
                </template>
            </div>

            <!-- Bagian & Paragraf Cerita -->
            <div class="mt-6 space-y-7" :class="showFurigana ? '' : 'hide-furigana'">
                <template x-for="(chap, cIdx) in activeChapters" :key="chap.id + '-' + difficulty + '-' + cIdx">
                    <div class="space-y-4">
                        <div x-show="activeChapters.length > 1" class="flex items-baseline gap-2 border-b border-stone-300 pb-1.5">
                            <span class="text-xs font-bold uppercase tracking-wider text-red-800" x-text="'Bagian ' + (cIdx + 1)"></span>
                            <span class="font-jp text-sm font-bold text-stone-800" x-html="renderAnnotatedText(chap.level.title)"></span>
                        </div>
                        <template x-for="(p, pIdx) in chap.level.paragraphs" :key="chap.id + '-' + pIdx">
                            <div class="min-w-0 border-b border-stone-200 pb-4 last:border-b-0 last:pb-0">
                                <div class="flex items-start justify-between gap-3">
                                    <p class="min-w-0 font-jp text-base leading-[2.2] wrap-anywhere text-stone-900 sm:text-lg"
                                       x-html="renderAnnotatedText(p.jp)"></p>
                                    <button type="button" @click="speakJp(toPlainReading(p.jp))"
                                            aria-label="Dengarkan paragraf"
                                            title="Dengarkan paragraf ini"
                                            class="mt-1 inline-flex h-8 w-8 shrink-0 items-center justify-center border border-stone-300 bg-[#fbf9f4] text-stone-600 transition hover:border-red-800 hover:text-red-800">
                                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M11 5L6 9H2v6h4l5 4V5zm4.54 3.46a5 5 0 010 7.07" />
                                        </svg>
                                    </button>
                                </div>
                                <p x-show="showTranslation" x-cloak
                                   class="mt-2 border-l-2 border-red-800 bg-[#f6f2ea] px-3.5 py-2 text-xs leading-relaxed text-stone-700 sm:text-sm"
                                   x-text="p.id"></p>
                            </div>
                        </template>
                    </div>
                </template>
            </div>

            <!-- Daftar Kanji dari Day Terpilih yang Muncul di Cerita -->
            <div x-show="matchedSelectedCards.length > 0" class="mt-6 border-t border-stone-300 pt-4">
                <div class="text-xs font-bold uppercase tracking-wider text-stone-500">
                    Kanji dari Day Terpilih di Cerita Ini (<span x-text="matchedSelectedCards.length"></span>)
                </div>
                <div class="mt-2.5 grid grid-cols-2 gap-2 sm:grid-cols-3 lg:grid-cols-4">
                    <template x-for="(card, cIdx) in matchedSelectedCards" :key="cIdx">
                        <button type="button" @click="speakJp(card.reading)"
                                class="flex min-w-0 flex-col border border-stone-200 bg-[#fbf9f4] p-2.5 text-left transition hover:border-red-800">
                            <span class="font-jp text-base font-bold text-stone-900" x-text="card.kanji"></span>
                            <span class="font-jp text-xs text-red-800" x-text="card.reading"></span>
                            <span class="mt-0.5 text-[11px] text-stone-600 wrap-anywhere" x-text="card.meaning"></span>
                        </button>
                    </template>
                </div>
            </div>
        </article>
    </template>
</section>

<script>
function kanjiStoryApp(stories, bookCards) {
    return {
        stories: stories || [],
        bookCards: bookCards || [],
        startDay: 1,
        endDay: 28,
        difficulty: 'mudah',
        storyLength: 2,
        selectedThemeId: 'AUTO',
        onlySelectedKanji: true,
        showFurigana: false,
        showTranslation: false,
        activeChapterIds: [],
        seenStoryIds: [],

        init() {
            this.generateNewStory();
        },

        get difficultyDesc() {
            const map = {
                mudah: 'Pola dasar: 〜ています, 〜たい, 〜まえに, 〜てから, 〜ことができます, 〜つもりです.',
                sedang: 'Pola menengah: 〜たり〜たり, 〜たあとで, 〜なければなりません, 〜ながら, 〜てみます, 〜てしまいます.',
                sulit: 'Pola lanjutan A2: 〜のに, 〜ために, 〜ようにしています, 〜ようになる, 〜たばかり, 〜たほうがいい, 〜てあります.',
            };
            return map[this.difficulty] || '';
        },

        get selectedCards() {
            const low = Math.min(this.startDay, this.endDay);
            const high = Math.max(this.startDay, this.endDay);
            return this.bookCards.filter(c => c.day >= low && c.day <= high);
        },

        get selectedKanjiChars() {
            const set = new Set();
            for (const card of this.selectedCards) {
                for (const ch of Array.from(card.kanji || '')) {
                    if (/[\u4E00-\u9FFF]/.test(ch)) {
                        set.add(ch);
                    }
                }
            }
            return set;
        },

        get activeChapters() {
            return this.activeChapterIds
                .map(id => this.stories.find(s => s.id === id))
                .filter(Boolean)
                .map(st => ({
                    id: st.id,
                    theme: st.theme,
                    level: (st.levels && (st.levels[this.difficulty] || st.levels.mudah)) || null,
                }))
                .filter(c => c.level);
        },

        get totalParagraphCount() {
            return this.activeChapters.reduce((sum, c) => sum + (c.level.paragraphs || []).length, 0);
        },

        get combinedGrammar() {
            const set = new Set();
            for (const c of this.activeChapters) {
                for (const g of (c.level.grammar || [])) set.add(g);
            }
            return [...set];
        },

        get matchedSelectedCards() {
            if (this.activeChapters.length === 0) return [];
            const fullText = this.activeChapters
                .flatMap(c => [c.level.title, ...c.level.paragraphs.map(p => p.jp)])
                .join(' ');
            const tokens = [];
            const regex = /\[([^|\]]+)\|([^\]]+)\]/g;
            let match;
            while ((match = regex.exec(fullText)) !== null) {
                tokens.push(match[1]);
            }
            const tokenText = tokens.join('');
            const seen = new Set();
            const matched = [];
            for (const card of this.selectedCards) {
                if (seen.has(card.kanji)) continue;
                const kanjiChars = Array.from(card.kanji || '').filter(ch => /[\u4E00-\u9FFF]/.test(ch));
                if (kanjiChars.length === 0) continue;
                if (tokens.includes(card.kanji) || kanjiChars.every(ch => tokenText.includes(ch))) {
                    seen.add(card.kanji);
                    matched.push(card);
                    if (matched.length >= 48) break;
                }
            }
            return matched;
        },

        setDayRange(a, b) {
            this.startDay = a;
            this.endDay = b;
            this.onSelectionChanged();
        },

        setDifficulty(lvl) {
            this.difficulty = lvl;
            this.showTranslation = false;
        },

        setStoryLength(len) {
            this.storyLength = len;
            this.generateNewStory();
        },

        onThemeSelect() {
            this.generateNewStory();
        },

        onSelectionChanged() {
            if (this.selectedThemeId === 'AUTO') {
                this.generateNewStory();
            }
        },

        generateNewStory() {
            if (this.stories.length === 0) return;
            const low = Math.min(this.startDay, this.endDay);
            const high = Math.max(this.startDay, this.endDay);
            const count = Math.min(this.storyLength, this.stories.length);
            const chosenIds = [];

            if (this.selectedThemeId !== 'AUTO') {
                chosenIds.push(this.selectedThemeId);
            }

            let candidates = this.stories.filter(s => !chosenIds.includes(s.id) && !this.seenStoryIds.includes(s.id));
            if (candidates.length < (count - chosenIds.length)) {
                this.seenStoryIds = [...chosenIds];
                candidates = this.stories.filter(s => !chosenIds.includes(s.id));
            }

            const scored = candidates.map(s => {
                const overlap = (s.days || []).filter(d => d >= low && d <= high).length;
                return { story: s, score: overlap + Math.random() * 1.2 };
            }).sort((a, b) => b.score - a.score);

            for (const item of scored) {
                if (chosenIds.length >= count) break;
                chosenIds.push(item.story.id);
            }

            this.activeChapterIds = chosenIds;
            for (const id of chosenIds) {
                if (!this.seenStoryIds.includes(id)) {
                    this.seenStoryIds.push(id);
                }
            }
            this.showTranslation = false;
        },

        escapeHtml(str) {
            return String(str || '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;');
        },

        renderAnnotatedText(raw) {
            const selectedChars = this.selectedKanjiChars;
            const onlySelected = this.onlySelectedKanji;
            return this.escapeHtml(raw).replace(/\[([^|\]]+)\|([^\]]+)\]/g, (_, word, reading) => {
                const kanjiInWord = Array.from(word).filter(ch => /[\u4E00-\u9FFF]/.test(ch));
                const isSelected = kanjiInWord.length > 0 && kanjiInWord.some(ch => selectedChars.has(ch));

                if (onlySelected && !isSelected) {
                    return reading;
                }

                const highlight = isSelected ? ' class="border-b border-red-800/35"' : '';
                return `<ruby${highlight}>${word}<rt>${reading}</rt></ruby>`;
            });
        },

        toPlainReading(raw) {
            return String(raw || '').replace(/\[([^|\]]+)\|([^\]]+)\]/g, '$2');
        },

        speakFullStory() {
            if (this.activeChapters.length === 0) return;
            const allText = this.activeChapters
                .flatMap(c => c.level.paragraphs.map(p => this.toPlainReading(p.jp)))
                .join('。');
            window.speakJp(allText);
        }
    };
}
</script>
