<div x-show="bookMode === 'quiz'" x-cloak
     x-data="bookJftQuiz(@isset($quizCards) {{ \Illuminate\Support\Js::from($quizCards) }} @else bookCards @endisset, {{ $selectedBookDay['day'] ?? 1 }}, @json(isset($quizCards)))"
     class="mx-auto mt-6 max-w-3xl">

    <!-- FASE 1: PENGATURAN KUIS -->
    <div x-show="quizPhase === 'setup'" class="min-w-0 border border-stone-300 bg-white p-4 sm:p-6">
        <div class="flex flex-col gap-3 border-b border-stone-200 pb-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h3 class="font-serif text-xl font-extrabold text-stone-900"
                    x-text="translationQuiz ? 'Atur Kuis Kotoba Buku JFT' : 'Atur Kuis Kanji Buku JFT'"></h3>
                <p class="mt-0.5 text-xs text-stone-600">Pilih rentang Day, jenis soal, dan jumlah soal. Pilihan jawaban dibuat mengecoh agar lebih melatih hafalan.</p>
            </div>
            <div class="flex flex-wrap gap-1.5">
                <button type="button" @click="selectAllDays()"
                        class="min-h-9 border border-stone-300 bg-[#fbf9f4] px-2.5 py-1 text-xs font-semibold text-stone-800 hover:border-stone-500">
                    Semua Day
                </button>
                <button type="button" @click="selectCurrentDayOnly()"
                        class="min-h-9 border border-stone-300 bg-[#fbf9f4] px-2.5 py-1 text-xs font-semibold text-stone-800 hover:border-stone-500">
                    Day Ini Saja
                </button>
            </div>
        </div>

        <!-- Rentang Day -->
        <div class="mt-5 grid grid-cols-2 gap-3">
            <label class="min-w-0 text-xs font-bold uppercase tracking-wider text-stone-500">
                Day Awal
                <select x-model.number="bookStartDay" @change="clearBookQuiz()"
                        class="mt-1.5 block min-h-11 w-full border border-stone-300 bg-[#fbf9f4] px-3 py-2 text-sm font-semibold text-stone-900 focus:border-red-800 focus:bg-white focus:outline-none">
                    @foreach ($bookDays as $day)
                        <option value="{{ $day['day'] }}">Day {{ sprintf('%02d', $day['day']) }}</option>
                    @endforeach
                </select>
            </label>
            <label class="min-w-0 text-xs font-bold uppercase tracking-wider text-stone-500">
                Day Akhir
                <select x-model.number="bookEndDay" @change="clearBookQuiz()"
                        class="mt-1.5 block min-h-11 w-full border border-stone-300 bg-[#fbf9f4] px-3 py-2 text-sm font-semibold text-stone-900 focus:border-red-800 focus:bg-white focus:outline-none">
                    @foreach ($bookDays as $day)
                        <option value="{{ $day['day'] }}">Day {{ sprintf('%02d', $day['day']) }}</option>
                    @endforeach
                </select>
            </label>
        </div>

        <!-- Jenis Soal -->
        <div class="mt-5 border-t border-stone-200 pt-4">
            <span class="block text-xs font-bold uppercase tracking-wider text-stone-500">Jenis Soal</span>
            <div class="mt-2 grid grid-cols-1 gap-1.5 min-[420px]:grid-cols-3">
                <button type="button" @click="quizTypeMode = 'mix'"
                        :class="quizTypeMode === 'mix' ? 'border-stone-900 bg-stone-900 text-white' : 'border-stone-300 bg-[#fbf9f4] text-stone-700 hover:border-stone-500'"
                        class="min-h-10 border px-3 py-2 text-xs font-semibold transition">
                    Campur
                </button>
                <button type="button" @click="quizTypeMode = 'first'"
                        :class="quizTypeMode === 'first' ? 'border-stone-900 bg-stone-900 text-white' : 'border-stone-300 bg-[#fbf9f4] text-stone-700 hover:border-stone-500'"
                        class="min-h-10 border px-3 py-2 text-xs font-semibold transition"
                        x-text="translationQuiz ? 'Jepang → Indonesia' : 'Tebak Cara Baca'"></button>
                <button type="button" @click="quizTypeMode = 'second'"
                        :class="quizTypeMode === 'second' ? 'border-stone-900 bg-stone-900 text-white' : 'border-stone-300 bg-[#fbf9f4] text-stone-700 hover:border-stone-500'"
                        class="min-h-10 border px-3 py-2 text-xs font-semibold transition"
                        x-text="translationQuiz ? 'Indonesia → Jepang' : 'Tebak Arti'"></button>
            </div>
        </div>

        <!-- Jumlah Soal -->
        <div class="mt-5 border-t border-stone-200 pt-4">
            <div class="flex flex-wrap items-baseline justify-between gap-2">
                <span class="text-xs font-bold uppercase tracking-wider text-stone-500">Jumlah Soal</span>
                <span class="text-xs tabular-nums text-stone-600" aria-live="polite"
                      x-text="bookStartDay > bookEndDay ? 'Day akhir harus >= Day awal' : ('Bank soal: ' + uniqueBookQuizPoolCount + ' kartu')"></span>
            </div>
            <div class="mt-2 grid grid-cols-3 gap-2 sm:flex sm:flex-wrap">
                <template x-for="cnt in [5, 10, 15, 20, 30, 0]" :key="'bkc-' + cnt">
                    <button type="button"
                            @click="bookQuizCountMode = cnt === 0 ? 'all' : String(cnt)"
                            :class="(cnt === 0 ? bookQuizCountMode === 'all' : bookQuizCountMode === String(cnt))
                                ? 'border-red-800 bg-red-800 text-white'
                                : 'border-stone-300 bg-white text-stone-700 hover:bg-stone-100'"
                            class="min-h-10 border px-3.5 py-2 text-xs font-semibold tabular-nums transition"
                            x-text="cnt === 0 ? 'Semua' : (cnt + ' Soal')"></button>
                </template>
            </div>
        </div>

        <!-- Tombol Mulai -->
        <div class="mt-6 flex flex-col gap-3 border-t border-stone-200 pt-4 sm:flex-row sm:items-center sm:justify-between">
            <p class="text-xs text-stone-600" aria-live="polite">
                <template x-if="bookStartDay > bookEndDay">
                    <span class="font-semibold text-red-800">Day akhir harus sama dengan atau setelah Day awal.</span>
                </template>
                <template x-if="bookStartDay <= bookEndDay && uniqueBookQuizPoolCount < 2">
                    <span class="font-semibold text-red-800">Materi untuk rentang Day ini belum tersedia.</span>
                </template>
                <template x-if="bookStartDay <= bookEndDay && uniqueBookQuizPoolCount >= 2">
                    <span>Akan mengerjakan <strong class="text-stone-900" x-text="targetBookQuizCount"></strong> soal acak.</span>
                </template>
            </p>
            <button type="button" @click="startBookQuiz()"
                    :disabled="uniqueBookQuizPoolCount < 2 || bookStartDay > bookEndDay"
                    class="min-h-11 w-full bg-red-800 px-6 py-2.5 text-sm font-semibold text-white transition hover:bg-red-900 disabled:opacity-40 sm:w-auto">
                Mulai Latihan &rarr;
            </button>
        </div>
    </div>

    <!-- FASE 2: MENGERJAKAN SOAL -->
    <div x-show="quizPhase === 'playing' && bookQuestion" x-cloak class="min-w-0 border border-stone-300 bg-white p-4 sm:p-8">
        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-stone-200 pb-3">
            <div class="text-xs font-semibold tabular-nums text-stone-600">
                Soal <strong class="text-stone-900" x-text="bookQuizIndex + 1"></strong> / <span x-text="bookQuiz.length"></span>
                <span class="mx-1.5 text-stone-300">|</span>
                Benar: <strong class="text-red-800" x-text="bookQuizScore"></strong>
            </div>
            <button type="button"
                    @click="quizPhase = 'setup'"
                    class="min-h-9 border border-stone-300 bg-[#fbf9f4] px-3 py-1 text-xs font-semibold text-stone-700 hover:text-stone-900">
                Ubah Pengaturan
            </button>
        </div>

        <!-- Progress bar -->
        <div class="mt-3 h-1.5 w-full bg-stone-200">
            <div class="h-full bg-red-800 transition-all duration-200"
                 :style="'width: ' + (bookQuiz.length ? (((bookQuizIndex + 1) / bookQuiz.length) * 100) : 0) + '%'"></div>
        </div>

        <template x-if="bookQuestion">
            <div class="mt-5 min-w-0">
                <p class="text-xs font-semibold uppercase tracking-wider text-stone-500"
                   x-text="'Day ' + String(bookQuestion.card.day).padStart(2, '0') + ' · ' + bookQuestion.typeLabel"></p>
                <div class="mt-2 font-jp text-2xl font-extrabold wrap-anywhere text-stone-900 sm:text-4xl"
                     :lang="bookQuestion.answerField === 'japanese' ? 'id' : 'ja'"
                     x-text="bookQuestion.prompt"></div>
                <p class="mt-1.5 text-sm text-stone-600" x-text="bookQuestion.instruction"></p>

                <div class="mt-6 grid grid-cols-1 gap-2.5 sm:grid-cols-2">
                    <template x-for="(choice, index) in bookQuestion.choices" :key="bookQuizIndex + '-' + index">
                        <button type="button" @click="answerBookQuiz(index)" :disabled="bookQuizChoice !== null"
                                :class="bookOptionClass(index)"
                                class="min-h-12 min-w-0 border px-4 py-3 text-left font-jp text-sm font-semibold wrap-anywhere transition">
                            <span :lang="bookQuestion.answerField === 'meaning' ? 'id' : 'ja'" x-text="choice"></span>
                        </button>
                    </template>
                </div>

                <div x-show="bookQuizChoice !== null" x-cloak class="mt-5 flex flex-col gap-3 border-t border-stone-200 pt-4 sm:flex-row sm:items-center sm:justify-between">
                    <div class="min-w-0 space-y-1 text-sm">
                        <p class="font-semibold wrap-anywhere"
                           :class="bookQuizChoice === bookQuestion.correctIndex ? 'text-emerald-800' : 'text-red-800'"
                           role="status">
                            <span x-show="bookQuizChoice === bookQuestion.correctIndex">Benar!</span>
                            <span x-show="bookQuizChoice !== bookQuestion.correctIndex">
                                Kurang tepat. Jawaban benar: <span class="font-jp underline" x-text="bookQuestion.choices[bookQuestion.correctIndex]"></span>
                            </span>
                        </p>
                        <p x-show="!translationQuiz" class="text-xs text-stone-600">
                            <span x-show="bookQuestion.answerField === 'reading'">
                                Arti: <strong class="text-stone-900" x-text="bookQuestion.card.meaning"></strong>
                            </span>
                            <span x-show="bookQuestion.answerField === 'meaning'">
                                Cara baca: <strong lang="ja" class="font-jp text-stone-900" x-text="bookQuestion.card.reading"></strong>
                            </span>
                        </p>
                    </div>
                    <button type="button" @click="nextBookQuiz()"
                            class="min-h-11 w-full shrink-0 bg-red-800 px-5 py-2 text-xs font-semibold text-white hover:bg-red-900 sm:w-auto">
                        <span x-text="bookQuizIndex + 1 === bookQuiz.length ? 'Lihat Hasil →' : 'Soal Berikutnya →'"></span>
                    </button>
                </div>
            </div>
        </template>
    </div>

    <!-- FASE 3: HASIL LATIHAN -->
    <div x-show="quizPhase === 'result'" x-cloak class="min-w-0 border border-stone-300 bg-white p-4 sm:p-8">
        <div class="border-b border-stone-200 pb-5 text-center">
            <p class="text-xs font-bold uppercase tracking-wider text-stone-500">Kuis Buku JFT Selesai</p>
            <div class="mt-2 font-serif text-4xl font-extrabold tabular-nums text-stone-900">
                <span class="text-red-800" x-text="bookQuizScore"></span> / <span x-text="bookQuiz.length"></span>
            </div>
            <p class="mt-1 text-sm text-stone-600">
                Akurasi: <strong class="tabular-nums text-stone-900" x-text="bookQuiz.length ? Math.round((bookQuizScore / bookQuiz.length) * 100) + '%' : '0%'"></strong>
            </p>
            <div class="mt-5 flex flex-col gap-2.5 sm:flex-row sm:justify-center">
                <button type="button" @click="startBookQuiz()"
                        class="min-h-11 bg-red-800 px-5 py-2 text-sm font-semibold text-white hover:bg-red-900">
                    Ulangi Latihan (Soal Acak Baru)
                </button>
                <button type="button" @click="quizPhase = 'setup'"
                        class="min-h-11 border border-stone-300 bg-[#fbf9f4] px-5 py-2 text-sm font-semibold text-stone-800 hover:bg-stone-100">
                    Ubah Pengaturan
                </button>
            </div>
        </div>

        <div x-show="bookQuizMistakes.length > 0" class="mt-5">
            <h4 class="text-xs font-bold uppercase tracking-wider text-stone-500">
                Evaluasi Jawaban Salah (<span x-text="bookQuizMistakes.length"></span>)
            </h4>
            <ul class="mt-2 divide-y divide-stone-200 border-y border-stone-300 text-sm">
                <template x-for="(m, mIdx) in bookQuizMistakes" :key="mIdx">
                    <li class="min-w-0 py-3">
                        <div class="flex flex-wrap items-baseline justify-between gap-x-2 gap-y-0.5">
                            <span class="font-jp font-bold wrap-anywhere text-stone-900" x-text="m.prompt"></span>
                            <span class="text-xs font-semibold text-red-800" x-text="m.typeLabel"></span>
                        </div>
                        <div class="mt-1 flex flex-wrap gap-x-4 gap-y-1 text-xs">
                            <span class="text-red-800">Jawabanmu: <span class="font-jp line-through" x-text="m.chosen"></span></span>
                            <span class="text-emerald-800">Benar: <strong class="font-jp" x-text="m.answer"></strong></span>
                        </div>
                    </li>
                </template>
            </ul>
        </div>

        <p x-show="bookQuizMistakes.length === 0" class="mt-5 text-center text-sm font-semibold text-emerald-800">
            Sempurna! Semua jawaban benar tanpa kesalahan.
        </p>
    </div>
</div>

<script>
function bookJftQuiz(cards, initialDay, translationQuiz = false) {
    const allDays = [...new Set((cards || []).map(c => c.day))].sort((a, b) => a - b);

    return {
        bookCards: cards,
        translationQuiz,
        initialDay,
        minDay: allDays.length ? allDays[0] : initialDay,
        maxDay: allDays.length ? allDays[allDays.length - 1] : initialDay,
        bookStartDay: initialDay,
        bookEndDay: initialDay,
        quizTypeMode: 'mix',
        bookQuizCountMode: '10',
        quizPhase: 'setup',
        bookQuiz: [],
        bookQuizIndex: 0,
        bookQuizScore: 0,
        bookQuizChoice: null,
        bookQuizMistakes: [],

        get bookQuizPool() {
            return this.bookCards.filter(card => card.day >= this.bookStartDay && card.day <= this.bookEndDay);
        },

        get uniqueBookQuizPoolCount() {
            const seen = new Set();
            for (const card of this.bookQuizPool) {
                seen.add([card.kanji, card.reading, card.meaning].join(':'));
            }
            return seen.size;
        },

        get targetBookQuizCount() {
            const maxAvailable = this.uniqueBookQuizPoolCount;
            if (maxAvailable === 0) return 0;
            if (this.bookQuizCountMode === 'all') return maxAvailable;
            return Math.min(Number(this.bookQuizCountMode) || 10, maxAvailable);
        },

        get bookQuestion() {
            return this.bookQuiz[this.bookQuizIndex];
        },

        selectAllDays() {
            this.bookStartDay = this.minDay;
            this.bookEndDay = this.maxDay;
            this.clearBookQuiz();
        },

        selectCurrentDayOnly() {
            this.bookStartDay = this.initialDay;
            this.bookEndDay = this.initialDay;
            this.clearBookQuiz();
        },

        shuffled(values) {
            const result = [...values];
            for (let i = result.length - 1; i > 0; i--) {
                const index = Math.floor(Math.random() * (i + 1));
                [result[i], result[index]] = [result[index], result[i]];
            }
            return result;
        },

        clearBookQuiz() {
            this.bookQuiz = [];
            this.bookQuizIndex = 0;
            this.bookQuizScore = 0;
            this.bookQuizChoice = null;
            this.bookQuizMistakes = [];
            this.quizPhase = 'setup';
        },

        japaneseText(card) {
            return card.kanji === card.reading ? card.kanji : card.kanji + '（' + card.reading + '）';
        },

        generatePhoneticTraps(reading) {
            if (!reading || reading.length < 2) return [];
            const traps = [];
            const swapPairs = [
                ['か', 'が'], ['き', 'ぎ'], ['く', 'ぐ'], ['け', 'げ'], ['こ', 'ご'],
                ['さ', 'ざ'], ['し', 'じ'], ['す', 'ず'], ['せ', 'ぜ'], ['そ', 'ぞ'],
                ['た', 'だ'], ['ち', 'ぢ'], ['つ', 'づ'], ['て', 'で'], ['と', 'ど'],
                ['は', 'ば'], ['ひ', 'び'], ['ふ', 'ぶ'], ['へ', 'べ'], ['ほ', 'ぼ'],
                ['ば', 'ぱ'], ['び', 'ぴ'], ['ぶ', 'ぷ'], ['べ', 'ぺ'], ['ぼ', 'ぽ'],
                ['カ', 'ガ'], ['キ', 'ギ'], ['ク', 'グ'], ['ケ', 'ゲ'], ['コ', 'ゴ'],
                ['サ', 'ザ'], ['シ', 'ジ'], ['ス', 'ズ'], ['セ', 'ゼ'], ['ソ', 'ゾ'],
                ['タ', 'ダ'], ['チ', 'ジ'], ['ツ', 'ズ'], ['テ', 'デ'], ['ト', 'ド'],
                ['ハ', 'バ'], ['ヒ', 'ビ'], ['フ', 'ブ'], ['ヘ', 'ベ'], ['ホ', 'ボ'],
            ];
            const swapMap = new Map();
            for (const [a, b] of swapPairs) {
                swapMap.set(a, b);
                if (!swapMap.has(b)) swapMap.set(b, a);
            }

            // 1. Dakuten / handakuten swap pada 1 huruf
            const chars = Array.from(reading);
            for (let i = 0; i < chars.length; i++) {
                if (swapMap.has(chars[i])) {
                    const copy = [...chars];
                    copy[i] = swapMap.get(chars[i]);
                    traps.push(copy.join(''));
                }
            }

            // 2. Panjang-pendek vokal / sokuon / youon
            const patternSwaps = [
                [/おう/g, 'お'], [/こう/g, 'こ'], [/そう/g, 'そ'], [/とう/g, 'と'], [/しょう/g, 'しょ'], [/ちょう/g, 'ちょ'], [/きょう/g, 'きょ'], [/りょう/g, 'りょ'],
                [/えい/g, 'え'], [/けい/g, 'け'], [/せい/g, 'せ'], [/てい/g, 'て'],
                [/うう/g, 'う'], [/くう/g, 'く'], [/すう/g, 'す'], [/ちゅう/g, 'ちゅ'], [/しゅう/g, 'しゅ'], [/きゅう/g, 'きゅ'],
                [/っ/g, ''], [/ッ/g, ''], [/ー/g, ''],
                [/ゃ/g, 'や'], [/ゅ/g, 'ゆ'], [/ょ/g, 'よ'],
            ];
            for (const [regex, rep] of patternSwaps) {
                if (regex.test(reading)) {
                    const candidate = reading.replace(regex, rep);
                    if (candidate && candidate !== reading && candidate.length >= 2) {
                        traps.push(candidate);
                    }
                }
            }

            // 3. Tambah vokal panjang pada akhiran atau tengah jika belum ada
            if (!reading.includes('う') && /[こそとのおよろ]$/.test(reading)) {
                traps.push(reading + 'う');
            }
            if (!reading.includes('っ') && chars.length >= 3 && /^[あ-ん]+$/.test(reading)) {
                traps.push(chars[0] + 'っ' + chars.slice(1).join(''));
            }

            return this.shuffled([...new Set(traps)].filter(t => t !== reading));
        },

        choiceProfile(text) {
            const normalized = text.normalize('NFKC').toLocaleLowerCase();
            const tokens = normalized.match(/[\p{L}\p{N}]+/gu) ?? [];
            const characters = Array.from(tokens.join(''));
            const pairs = new Set(characters.slice(1).map((character, index) => characters[index] + character));
            return { tokens: new Set(tokens), characters: new Set(characters), pairs, length: characters.length };
        },

        choiceSimilarity(answer, candidate) {
            const overlap = (left, right) => {
                let matches = 0;
                for (const value of left) {
                    if (right.has(value)) matches++;
                }
                return matches / Math.max(1, left.size, right.size);
            };

            return 4 * overlap(answer.tokens, candidate.tokens)
                + 3 * overlap(answer.pairs, candidate.pairs)
                + 2 * overlap(answer.characters, candidate.characters)
                + 1 - Math.abs(answer.length - candidate.length) / Math.max(1, answer.length, candidate.length);
        },

        startBookQuiz() {
            const limit = this.targetBookQuizCount;
            const pool = this.shuffled(this.bookQuizPool);
            const fallbackPool = this.shuffled(this.bookCards);
            this.clearBookQuiz();

            const normalized = text => text.normalize('NFKC').toLocaleLowerCase().trim();
            const profiles = new Map(fallbackPool.map(card => [card, {
                reading: this.choiceProfile(card.reading),
                meaning: this.choiceProfile(card.meaning),
                kanji: this.choiceProfile(card.kanji),
            }]));
            const questions = [];
            const seen = new Set();

            for (const card of pool) {
                let answerField;
                if (this.quizTypeMode === 'first') {
                    answerField = this.translationQuiz ? 'meaning' : 'reading';
                } else if (this.quizTypeMode === 'second') {
                    answerField = this.translationQuiz ? 'japanese' : 'meaning';
                } else {
                    answerField = questions.length % 2 === 0
                        ? (this.translationQuiz ? 'meaning' : 'reading')
                        : (this.translationQuiz ? 'japanese' : 'meaning');
                }

                const getChoice = candidate => answerField === 'japanese' ? this.japaneseText(candidate) : candidate[answerField];
                const getPrompt = candidate => {
                    if (!this.translationQuiz) return candidate.kanji;
                    return answerField === 'japanese' ? candidate.meaning : this.japaneseText(candidate);
                };
                const prompt = getPrompt(card);
                const answer = getChoice(card);
                const itemKey = [card.kanji, card.reading, card.meaning].join(':');
                if (seen.has(itemKey)) continue;

                const promptKey = normalized(prompt);
                const used = new Set([normalized(answer)]);
                for (const candidate of fallbackPool) {
                    if (normalized(getPrompt(candidate)) === promptKey) {
                        used.add(normalized(getChoice(candidate)));
                    }
                }

                const distractors = [];

                // Untuk tebak cara baca, sisipkan hingga 2 pengecoh fonetik mirip pada kata yang sama
                if (answerField === 'reading') {
                    const phoneticTraps = this.generatePhoneticTraps(card.reading);
                    for (const trap of phoneticTraps) {
                        const key = normalized(trap);
                        if (used.has(key)) continue;
                        used.add(key);
                        distractors.push(trap);
                        if (distractors.length === 2) break;
                    }
                }

                const answerProfile = profiles.get(card);
                const rankedCandidates = candidates => candidates
                    .filter(candidate => candidate.kanji !== card.kanji && !used.has(normalized(getChoice(candidate))))
                    .map(candidate => {
                        const profile = profiles.get(candidate);
                        const similarity = answerField === 'japanese'
                            ? (this.choiceSimilarity(answerProfile.kanji, profile.kanji)
                                + this.choiceSimilarity(answerProfile.reading, profile.reading)) / 2
                            : this.choiceSimilarity(answerProfile[answerField], profile[answerField]);
                        const kanjiOverlapBonus = this.choiceSimilarity(answerProfile.kanji, profile.kanji) * 1.5;
                        const sameDayBonus = candidate.day === card.day ? (answerField === 'meaning' ? 3 : 1.5) : 0;
                        return { choice: getChoice(candidate), score: similarity + kanjiOverlapBonus + sameDayBonus };
                    })
                    .sort((left, right) => right.score - left.score);

                const addDistractors = candidates => {
                    for (const { choice } of rankedCandidates(candidates)) {
                        const key = normalized(choice);
                        if (used.has(key)) continue;
                        used.add(key);
                        distractors.push(choice);
                        if (distractors.length === 3) break;
                    }
                };
                addDistractors(pool);
                if (distractors.length < 3) addDistractors(fallbackPool);
                if (!distractors.length) continue;

                const choices = this.shuffled([answer, ...distractors]);
                const typeLabel = answerField === 'reading'
                    ? 'Tebak Cara Baca'
                    : (answerField === 'japanese' ? 'Indonesia → Jepang' : (this.translationQuiz ? 'Jepang → Indonesia' : 'Tebak Arti'));
                const instruction = answerField === 'reading'
                    ? 'Pilih cara baca yang tepat untuk kanji di atas.'
                    : (answerField === 'japanese' ? 'Pilih kosakata Jepang yang tepat.' : 'Pilih arti bahasa Indonesia yang tepat.');

                seen.add(itemKey);
                questions.push({
                    card,
                    prompt,
                    answerField,
                    typeLabel,
                    instruction,
                    choices,
                    correctIndex: choices.indexOf(answer),
                });
                if (questions.length >= limit) break;
            }

            this.bookQuiz = questions;
            if (questions.length > 0) {
                this.quizPhase = 'playing';
            }
        },

        answerBookQuiz(index) {
            if (this.bookQuizChoice !== null || !this.bookQuestion) return;
            this.bookQuizChoice = index;
            if (index === this.bookQuestion.correctIndex) {
                this.bookQuizScore++;
            } else {
                this.bookQuizMistakes.push({
                    prompt: this.bookQuestion.prompt,
                    typeLabel: this.bookQuestion.typeLabel,
                    chosen: this.bookQuestion.choices[index],
                    answer: this.bookQuestion.choices[this.bookQuestion.correctIndex],
                });
            }
        },

        nextBookQuiz() {
            if (this.bookQuizIndex + 1 === this.bookQuiz.length) {
                this.quizPhase = 'result';
                return;
            }
            this.bookQuizIndex++;
            this.bookQuizChoice = null;
        },

        bookOptionClass(index) {
            if (this.bookQuizChoice === null) {
                return 'border-stone-300 bg-[#fbf9f4] text-stone-900 hover:border-red-800 hover:bg-white';
            }
            if (index === this.bookQuestion.correctIndex) {
                return 'border-emerald-700 bg-emerald-50 text-emerald-900';
            }
            if (index === this.bookQuizChoice) {
                return 'border-red-800 bg-red-50 text-red-900';
            }
            return 'border-stone-200 bg-stone-50 text-stone-400';
        },
    };
}
</script>
