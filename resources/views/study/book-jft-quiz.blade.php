<div x-show="bookMode === 'quiz'" x-cloak
     x-data="bookJftQuiz(@isset($quizCards) {{ \Illuminate\Support\Js::from($quizCards) }} @else bookCards @endisset, {{ $selectedBookDay['day'] ?? 1 }}, @json(isset($quizCards)))" class="mt-6 border-t border-stone-200 pt-5">
    <div class="grid grid-cols-2 items-end gap-3 sm:flex sm:flex-wrap [&_input]:text-base [&_select]:text-base sm:[&_input]:text-sm sm:[&_select]:text-sm">
        <label class="text-sm font-semibold text-slate-700">
            Day Awal
            <select x-model.number="bookStartDay" @change="clearBookQuiz()" class="mt-1 block min-h-11 w-full rounded-lg border border-stone-300 bg-white px-2 py-2 sm:w-auto">
                @foreach ($bookDays as $day)
                    <option value="{{ $day['day'] }}">Day {{ sprintf('%02d', $day['day']) }}</option>
                @endforeach
            </select>
        </label>
        <label class="text-sm font-semibold text-slate-700">
            Day Akhir
            <select x-model.number="bookEndDay" @change="clearBookQuiz()" class="mt-1 block min-h-11 w-full rounded-lg border border-stone-300 bg-white px-2 py-2 sm:w-auto">
                @foreach ($bookDays as $day)
                    <option value="{{ $day['day'] }}">Day {{ sprintf('%02d', $day['day']) }}</option>
                @endforeach
            </select>
        </label>
        <label class="col-span-2 text-sm font-semibold text-slate-700">
            Jumlah Soal
            <select x-model="bookQuizCountMode" @change="clearBookQuiz()" class="mt-1 block min-h-11 w-full rounded-lg border border-stone-300 bg-white px-2 py-2 sm:w-auto">
                <option value="10">10 Soal</option>
                <option value="20">20 Soal</option>
                <option value="30">30 Soal</option>
                <option value="50">50 Soal</option>
                <option value="all">Semua Soal Dipilih</option>
                <option value="custom">Atur Sendiri...</option>
            </select>
        </label>
        <label x-show="bookQuizCountMode === 'custom'" x-cloak class="col-span-2 text-sm font-semibold text-slate-700">
            Ketik Jumlah
            <input type="number" min="1" :max="Math.max(1, bookQuizPool.length)"
                   x-model.number="bookQuizCustomCount" @input="clearBookQuiz()"
                   class="mt-1 block min-h-11 w-full rounded-lg border border-stone-300 bg-white px-3 py-2 sm:w-28">
        </label>
        <button type="button" @click="startBookQuiz()" :disabled="bookQuizPool.length < 2 || bookStartDay > bookEndDay"
                class="col-span-2 min-h-11 rounded-lg bg-rose-600 px-4 py-2 text-sm font-semibold text-white hover:bg-rose-700 transition disabled:opacity-40 cursor-pointer"
                x-text="bookQuiz.length ? 'Acak Kuis Baru' : 'Mulai Kuis'"></button>
    </div>
    <p class="mt-2 text-sm text-slate-600" aria-live="polite"
       x-text="bookStartDay > bookEndDay ? 'Day akhir harus sama dengan atau setelah Day awal.' : (bookQuizPool.length ? bookQuizPool.length + ' kartu tersedia · target ' + targetBookQuizCount + ' soal' : 'Materi untuk rentang Day ini belum tersedia.')"></p>

    <template x-if="bookQuestion && !bookQuizFinished">
        <div class="mx-auto mt-5 max-w-2xl rounded-xl border border-stone-200 p-4 sm:p-6">
            <div class="flex justify-between gap-2 text-xs font-semibold text-slate-500">
                <span>Soal <span x-text="bookQuizIndex + 1"></span> / <span x-text="bookQuiz.length"></span></span>
                <span x-text="'Day ' + String(bookQuestion.card.day).padStart(2, '0')"></span>
            </div>
            <div class="mt-4 py-3 text-center">
                <span :lang="bookQuestion.answerField === 'japanese' ? 'id' : 'ja'"
                      class="font-jp text-2xl font-bold text-slate-900 wrap-anywhere sm:text-5xl" x-text="bookQuestion.prompt"></span>
            </div>
            <div class="mt-4 grid gap-2 sm:grid-cols-2">
                <template x-for="(choice, index) in bookQuestion.choices" :key="index">
                    <button type="button" @click="answerBookQuiz(index)" :disabled="bookQuizChoice !== null"
                            :class="bookQuizChoice === null ? 'border-stone-200 hover:border-indigo-500' : (index === bookQuestion.correctIndex ? 'border-emerald-600 bg-emerald-50' : (index === bookQuizChoice ? 'border-rose-500 bg-rose-50' : 'border-stone-200'))"
                            class="flex min-h-14 items-center gap-2 rounded-lg border p-3 text-left transition cursor-pointer">
                        <span class="shrink-0 text-xs font-bold text-slate-500" x-text="'ABCD'[index]"></span>
                        <span class="min-w-0 flex-1"><span :lang="bookQuestion.answerField === 'meaning' ? 'id' : 'ja'" class="font-jp text-base text-slate-900 wrap-anywhere sm:text-lg" x-text="choice"></span></span>
                    </button>
                </template>
            </div>
            <div x-show="bookQuizChoice !== null" class="mt-4 rounded-xl border border-stone-200 bg-stone-50 p-3.5 space-y-2">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <span class="text-sm font-bold"
                          :class="bookQuizChoice === bookQuestion.correctIndex ? 'text-emerald-700' : 'text-rose-700'"
                          role="status"
                          x-text="bookQuizChoice === bookQuestion.correctIndex ? 'Benar!' : 'Jawaban benar: ' + 'ABCD'[bookQuestion.correctIndex]"></span>
                    <button type="button" @click="nextBookQuiz()" class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800 transition cursor-pointer"
                            x-text="bookQuizIndex + 1 === bookQuiz.length ? 'Lihat Hasil' : 'Soal Berikutnya'"></button>
                </div>
                <div x-show="!translationQuiz" class="border-t border-stone-200 pt-2 text-sm text-slate-700">
                    <template x-if="bookQuestion.answerField === 'reading'">
                        <div>
                            <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Arti Indonesia:</span>
                            <span class="ml-1.5 font-bold text-slate-900" x-text="bookQuestion.card.meaning"></span>
                        </div>
                    </template>
                    <template x-if="bookQuestion.answerField === 'meaning'">
                        <div>
                            <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Cara Baca (Jepang):</span>
                            <span lang="ja" class="ml-1.5 font-jp text-base font-bold text-slate-900" x-text="bookQuestion.card.reading"></span>
                        </div>
                    </template>
                </div>
            </div>
        </div>
    </template>
    <div x-show="bookQuizFinished" class="mx-auto mt-5 max-w-2xl rounded-xl border border-stone-200 bg-stone-50 p-6 text-center">
        <h3 class="text-lg font-extrabold">Kuis Buku JFT Selesai</h3>
        <p class="mt-2">
            Jawaban benar <strong class="text-rose-600" x-text="bookQuizScore"></strong> dari <strong x-text="bookQuiz.length"></strong> soal
            (<span x-text="bookQuiz.length ? Math.round((bookQuizScore / bookQuiz.length) * 100) : 0"></span>%).
        </p>
        <div class="mt-4 flex justify-center gap-2">
            <button type="button" @click="startBookQuiz()"
                    class="rounded-lg bg-rose-600 px-4 py-2 text-sm font-semibold text-white hover:bg-rose-700 transition cursor-pointer">
                Ulangi Kuis
            </button>
        </div>
    </div>
</div>

<script>
function bookJftQuiz(cards, initialDay, translationQuiz = false) {
    return {
        bookCards: cards,
        translationQuiz,
        bookStartDay: initialDay,
        bookEndDay: initialDay,
        bookQuizCountMode: '10',
        bookQuizCustomCount: 15,
        bookQuiz: [],
        bookQuizIndex: 0,
        bookQuizScore: 0,
        bookQuizChoice: null,
        bookQuizFinished: false,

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
            if (this.bookQuizCountMode === 'custom') {
                const n = Number(this.bookQuizCustomCount) || 1;
                return Math.max(1, Math.min(n, maxAvailable));
            }
            return Math.min(Number(this.bookQuizCountMode) || 10, maxAvailable);
        },

        get bookQuestion() {
            return this.bookQuiz[this.bookQuizIndex];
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
            this.bookQuizFinished = false;
        },

        japaneseText(card) {
            return card.kanji === card.reading ? card.kanji : card.kanji + '（' + card.reading + '）';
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
                const answerField = questions.length % 2 === 0
                    ? (this.translationQuiz ? 'meaning' : 'reading')
                    : (this.translationQuiz ? 'japanese' : 'meaning');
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
                const answerProfile = profiles.get(card);
                const rankedCandidates = candidates => candidates
                    .filter(candidate => candidate.kanji !== card.kanji && !used.has(normalized(getChoice(candidate))))
                    .map(candidate => {
                        const profile = profiles.get(candidate);
                        const similarity = answerField === 'japanese'
                            ? (this.choiceSimilarity(answerProfile.kanji, profile.kanji)
                                + this.choiceSimilarity(answerProfile.reading, profile.reading)) / 2
                            : this.choiceSimilarity(answerProfile[answerField], profile[answerField]);
                        const sameDayBonus = candidate.day === card.day ? (answerField === 'meaning' ? 3 : 1) : 0;
                        return { choice: getChoice(candidate), score: similarity + sameDayBonus };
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
                seen.add(itemKey);
                questions.push({
                    card,
                    prompt,
                    answerField,
                    choices,
                    correctIndex: choices.indexOf(answer),
                });
                if (questions.length >= limit) break;
            }

            this.bookQuiz = questions;
        },

        answerBookQuiz(index) {
            if (this.bookQuizChoice !== null) return;
            this.bookQuizChoice = index;
            if (index === this.bookQuestion.correctIndex) this.bookQuizScore++;
        },

        nextBookQuiz() {
            if (this.bookQuizIndex + 1 === this.bookQuiz.length) {
                this.bookQuizFinished = true;
                return;
            }
            this.bookQuizIndex++;
            this.bookQuizChoice = null;
        },
    };
}
</script>
