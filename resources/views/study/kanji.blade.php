@extends('layouts.app')

@section('title', 'Latihan Kanji — JFT-Basic')

@section('content')
<div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-8"
     x-data="kanjiApp({{ \Illuminate\Support\Js::from($kanjiList) }}, {{ \Illuminate\Support\Js::from($categories) }}, {{ \Illuminate\Support\Js::from($bookCards) }})">

    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
        <div>
            <div class="flex items-center gap-2 text-xs font-semibold text-rose-600 uppercase tracking-wider">
                <a href="{{ route('home') }}" class="hover:underline">Beranda</a>
                <span>/</span>
                <span>Latihan Kanji</span>
            </div>
            <h1 class="mt-1 text-2xl sm:text-3xl font-extrabold text-slate-900">Latihan & Flashcard Kanji</h1>
            <p class="text-sm text-slate-500 mt-1">Pelajari cara baca Onyomi, Kunyomi, arti, serta uji hafalan melalui kuis cepat.</p>
        </div>

        <!-- Mode Switcher -->
        <div class="inline-flex flex-wrap gap-1 rounded-xl border border-stone-200 bg-white p-1 shadow-sm self-start">
            <button @click="setMode('book')" type="button"
                    :aria-pressed="mode === 'book'"
                    :class="mode === 'book' ? 'bg-slate-900 text-white shadow-sm' : 'text-slate-600 hover:text-slate-900'"
                    class="rounded-lg px-4 py-2 text-sm font-semibold transition">
                Kanji Buku JFT
            </button>
            <button @click="setMode('flashcard')" type="button"
                    :class="mode === 'flashcard' ? 'bg-slate-900 text-white shadow-sm' : 'text-slate-600 hover:text-slate-900'"
                    class="rounded-lg px-4 py-2 text-sm font-semibold transition">
                Flashcard
            </button>
            <button @click="setMode('quiz')" type="button"
                    :class="mode === 'quiz' ? 'bg-rose-600 text-white shadow-sm' : 'text-slate-600 hover:text-slate-900'"
                    class="rounded-lg px-4 py-2 text-sm font-semibold transition">
                Kuis Cepat
            </button>
            <button @click="setMode('list')" type="button"
                    :class="mode === 'list' ? 'bg-slate-900 text-white shadow-sm' : 'text-slate-600 hover:text-slate-900'"
                    class="rounded-lg px-4 py-2 text-sm font-semibold transition">
                Daftar Semua
            </button>
        </div>
    </div>

    <!-- Category Filter Bar -->
    <div x-show="mode !== 'book'" class="mb-6 flex flex-wrap items-center gap-2">
        <button @click="selectCategory('ALL')" type="button"
                :class="selectedCategory === 'ALL' ? 'bg-slate-900 text-white' : 'bg-white text-slate-600 border border-stone-200 hover:bg-stone-100'"
                class="rounded-full px-3.5 py-1.5 text-xs font-semibold transition">
            Semua (<span x-text="allKanji.length"></span>)
        </button>
        <template x-for="cat in categories" :key="cat">
            <button @click="selectCategory(cat)" type="button"
                    :class="selectedCategory === cat ? 'bg-slate-900 text-white' : 'bg-white text-slate-600 border border-stone-200 hover:bg-stone-100'"
                    class="rounded-full px-3.5 py-1.5 text-xs font-semibold transition"
                    x-text="cat"></button>
        </template>
    </div>

    <!-- MODE 1: FLASHCARD -->
    <div x-show="mode === 'flashcard'" x-cloak class="max-w-2xl mx-auto">
        <template x-if="filteredKanji.length > 0">
            <div>
                <!-- Progress -->
                <div class="flex items-center justify-between text-xs font-semibold text-slate-500 mb-2">
                    <span>Kartu <span x-text="currentIndex + 1"></span> dari <span x-text="filteredKanji.length"></span></span>
                    <div class="flex items-center gap-3">
                        <span class="text-emerald-600">Hafal: <span x-text="masteredIds.length"></span></span>
                        <button @click="shuffleCards()" type="button" class="text-indigo-600 hover:underline">Acak Kartu</button>
                    </div>
                </div>
                <div class="h-2 w-full rounded-full bg-stone-200 overflow-hidden mb-5">
                    <div class="h-full bg-rose-600 transition-all duration-300"
                         :style="'width: ' + (((currentIndex + 1) / filteredKanji.length) * 100) + '%'"></div>
                </div>

                <!-- Flashcard Box -->
                <div @click="flipped = !flipped"
                     class="cursor-pointer rounded-3xl border border-stone-200 bg-white p-8 sm:p-10 shadow-md transition hover:shadow-lg min-h-[360px] flex flex-col justify-between">
                    <div class="flex items-center justify-between">
                        <span class="rounded-full bg-rose-50 px-3 py-1 text-xs font-semibold text-rose-700"
                              x-text="currentCard.category"></span>
                        <span class="text-xs font-medium text-slate-400">
                            <span x-text="currentCard.level"></span> • Klik kartu untuk balik
                        </span>
                    </div>

                    <!-- Front -->
                    <div x-show="!flipped" class="my-auto py-8 text-center">
                        <div class="font-jp text-5xl sm:text-7xl font-bold text-slate-900 leading-tight select-none break-words"
                             x-text="currentCard.kanji"></div>
                        <p class="mt-6 text-sm text-slate-400">Klik di mana saja pada kartu untuk melihat cara baca & arti</p>
                    </div>

                    <!-- Back -->
                    <div x-show="flipped" x-cloak class="my-auto py-4 space-y-5">
                        <div class="flex items-center gap-5 border-b border-stone-100 pb-4">
                            <div class="font-jp text-4xl sm:text-5xl font-bold text-slate-900 shrink-0" x-text="currentCard.kanji"></div>
                            <div>
                                <div class="text-2xl font-extrabold text-rose-600" x-text="currentCard.meaning"></div>
                                <div class="mt-1.5 flex flex-wrap gap-2 text-xs">
                                    <span class="rounded-md bg-indigo-50 px-2.5 py-1 font-semibold text-indigo-700">
                                        On: <span class="font-jp" x-text="currentCard.onyomi"></span>
                                    </span>
                                    <span class="rounded-md bg-amber-50 px-2.5 py-1 font-semibold text-amber-800">
                                        Kun: <span class="font-jp" x-text="currentCard.kunyomi"></span>
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div>
                            <div class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Contoh Kata</div>
                            <div class="space-y-2">
                                <template x-for="(ex, idx) in currentCard.examples" :key="idx">
                                    <div class="flex items-center justify-between rounded-xl bg-stone-50 px-3.5 py-2 text-sm">
                                        <div>
                                            <span class="font-jp font-bold text-slate-900" x-text="ex.word"></span>
                                            <span class="font-jp text-xs text-slate-500 ml-2" x-text="'(' + ex.reading + ')'"></span>
                                        </div>
                                        <span class="text-slate-700 font-medium" x-text="ex.meaning"></span>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center justify-between pt-3 border-t border-stone-100 text-xs text-slate-400">
                        <span x-text="flipped ? 'Sisi Belakang (Detail)' : 'Sisi Depan (Kanji)'"></span>
                        <span class="font-semibold text-slate-600" x-text="'Level ' + currentCard.level"></span>
                    </div>
                </div>

                <!-- Controls -->
                <div class="mt-5 flex items-center justify-between gap-3">
                    <button @click="prevCard()" type="button"
                            class="inline-flex items-center gap-1.5 rounded-xl border border-stone-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-stone-100 transition">
                        &larr; Sebelumnya
                    </button>

                    <button @click.stop="toggleMastered(currentCard.id)" type="button"
                            :class="isMastered(currentCard.id) ? 'bg-emerald-600 text-white border-emerald-600' : 'bg-white text-slate-700 border-stone-200 hover:bg-stone-100'"
                            class="inline-flex items-center gap-1.5 rounded-xl border px-4 py-2.5 text-sm font-semibold transition">
                        <span x-text="isMastered(currentCard.id) ? '✓ Sudah Hafal' : 'Tandai Hafal'"></span>
                    </button>

                    <button @click="nextCard()" type="button"
                            class="inline-flex items-center gap-1.5 rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white hover:bg-slate-800 transition">
                        Berikutnya &rarr;
                    </button>
                </div>
            </div>
        </template>
    </div>

    <!-- MODE 2: KUIS CEPAT -->
    <div x-show="mode === 'quiz'" x-cloak class="max-w-2xl mx-auto">
        <div class="rounded-3xl border border-stone-200 bg-white p-6 sm:p-8 shadow-md">
            <template x-if="!quizFinished && quizQuestions.length > 0">
                <div>
                    <div class="flex items-center justify-between text-xs font-semibold text-slate-500 pb-4 border-b border-stone-100">
                        <span>Soal <span x-text="quizIndex + 1"></span> / <span x-text="quizQuestions.length"></span></span>
                        <span class="rounded-full bg-emerald-50 px-3 py-1 text-emerald-700">
                            Skor: <span x-text="quizScore"></span>
                        </span>
                    </div>

                    <div class="py-6 text-center">
                        <span class="inline-block rounded-full bg-indigo-50 px-3 py-1 text-xs font-semibold text-indigo-700 mb-3"
                              x-text="currentQuiz.typeLabel"></span>
                        <div class="font-jp text-7xl font-bold text-slate-900 my-2" x-text="currentQuiz.kanji"></div>
                        <p class="text-sm text-slate-600 mt-2" x-text="currentQuiz.prompt"></p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <template x-for="(opt, idx) in currentQuiz.options" :key="idx">
                            <button @click="answerQuiz(idx)" type="button"
                                    :disabled="quizSelected !== null"
                                    :class="{
                                        'border-emerald-500 bg-emerald-50 text-emerald-900': quizSelected !== null && idx === currentQuiz.correctIndex,
                                        'border-rose-500 bg-rose-50 text-rose-900': quizSelected === idx && idx !== currentQuiz.correctIndex,
                                        'border-stone-200 bg-white hover:border-slate-400 hover:bg-stone-50 text-slate-800': quizSelected === null,
                                        'border-stone-200 bg-stone-50 text-slate-400': quizSelected !== null && idx !== currentQuiz.correctIndex && quizSelected !== idx
                                    }"
                                    class="rounded-xl border-2 px-4 py-3.5 text-sm font-semibold font-jp transition text-left flex items-center justify-between">
                                <span x-text="opt"></span>
                                <span x-show="quizSelected !== null && idx === currentQuiz.correctIndex" class="text-emerald-600 font-bold">✓</span>
                                <span x-show="quizSelected === idx && idx !== currentQuiz.correctIndex" class="text-rose-600 font-bold">✕</span>
                            </button>
                        </template>
                    </div>

                    <div x-show="quizSelected !== null" x-cloak class="mt-6 flex items-center justify-between rounded-xl bg-stone-50 p-4 border border-stone-200">
                        <div class="text-sm">
                            <span class="font-bold" :class="quizSelected === currentQuiz.correctIndex ? 'text-emerald-700' : 'text-rose-700'"
                                  x-text="quizSelected === currentQuiz.correctIndex ? 'Benar!' : 'Kurang tepat!'"></span>
                            <span class="text-slate-600 ml-1" x-text="currentQuiz.detail"></span>
                        </div>
                        <button @click="nextQuiz()" type="button"
                                class="rounded-lg bg-slate-900 px-4 py-2 text-xs font-semibold text-white hover:bg-slate-800">
                            Lanjut &rarr;
                        </button>
                    </div>
                </div>
            </template>

            <template x-if="quizFinished">
                <div class="text-center py-8">
                    <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-rose-100 text-rose-600 text-3xl font-jp font-bold">
                        終
                    </div>
                    <h2 class="mt-4 text-2xl font-extrabold text-slate-900">Kuis Kanji Selesai!</h2>
                    <p class="mt-2 text-slate-600">
                        Anda menjawab benar <strong class="text-rose-600" x-text="quizScore"></strong> dari <strong x-text="quizQuestions.length"></strong> soal
                        (<span x-text="Math.round((quizScore / quizQuestions.length) * 100)"></span>%).
                    </p>
                    <div class="mt-6 flex justify-center gap-3">
                        <button @click="startQuiz()" type="button"
                                class="rounded-xl bg-rose-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-rose-700">
                            Ulangi Kuis (Acak Baru)
                        </button>
                        <button @click="setMode('flashcard')" type="button"
                                class="rounded-xl border border-stone-200 bg-white px-5 py-2.5 text-sm font-semibold text-slate-700 hover:bg-stone-100">
                            Kembali ke Flashcard
                        </button>
                    </div>
                </div>
            </template>
        </div>
    </div>

    <!-- MODE 3: DAFTAR SEMUA -->
    <div x-show="mode === 'list'" x-cloak class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
        <template x-for="item in filteredKanji" :key="item.id">
            <div class="rounded-2xl border border-stone-200 bg-white p-5 shadow-sm hover:border-rose-300 transition">
                <div class="flex items-start gap-4">
                    <div class="flex min-h-[4rem] min-w-[4.5rem] max-w-[8rem] shrink-0 items-center justify-center rounded-xl bg-stone-100 px-2.5 py-2 text-center font-jp text-lg font-bold text-slate-900 leading-snug break-words"
                         x-text="item.kanji"></div>
                    <div class="min-w-0 flex-1">
                        <div class="flex items-center justify-between gap-2">
                            <h3 class="font-bold text-slate-900 truncate" x-text="item.meaning"></h3>
                            <span class="text-[11px] font-semibold text-slate-400 shrink-0" x-text="item.level"></span>
                        </div>
                        <div class="mt-1 text-xs text-slate-600 space-y-0.5">
                            <div><span class="font-semibold text-indigo-700">On:</span> <span class="font-jp" x-text="item.onyomi"></span></div>
                            <div><span class="font-semibold text-amber-700">Kun:</span> <span class="font-jp" x-text="item.kunyomi"></span></div>
                        </div>
                    </div>
                </div>
                <div class="mt-4 pt-3 border-t border-stone-100 space-y-1">
                    <template x-for="(ex, i) in item.examples.slice(0, 2)" :key="i">
                        <div class="flex justify-between text-xs">
                            <span class="font-jp text-slate-800"><strong x-text="ex.word"></strong> (<span x-text="ex.reading"></span>)</span>
                            <span class="text-slate-500" x-text="ex.meaning"></span>
                        </div>
                    </template>
                </div>
            </div>
        </template>
    </div>

    <section x-show="mode === 'book'" x-cloak aria-labelledby="kanji-book-heading"
             class="rounded-2xl border border-stone-200 bg-white p-4 shadow-sm sm:p-6">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <h2 id="kanji-book-heading" class="text-xl font-extrabold text-slate-900">Kanji Buku JFT</h2>
            <label x-show="bookMode !== 'quiz'" class="w-full text-sm font-semibold text-slate-700 sm:w-auto">
                Pilih Day
                <select x-model.number="bookDay" @change="resetBookCard()" class="mt-1 block w-full rounded-lg border border-stone-300 bg-white px-3 py-2">
                    @foreach ($bookDays as $day)
                        <option value="{{ $day['day'] }}">
                            Day {{ sprintf('%02d', $day['day']) }} · {{ $day['topic'] ?? 'Belum tersedia' }}
                        </option>
                    @endforeach
                </select>
            </label>
        </div>

        <div class="mt-4 flex flex-wrap gap-2" aria-label="Mode Kanji Buku JFT">
            <template x-for="tab in [{key: 'flashcard', name: 'Flashcard'}, {key: 'quiz', name: 'Kuis Cepat'}, {key: 'reference', name: 'Materi Asli'}]" :key="tab.key">
                <button type="button" @click="bookMode = tab.key" :aria-pressed="bookMode === tab.key"
                        :class="bookMode === tab.key ? 'bg-slate-900 text-white' : 'border border-stone-200 bg-white text-slate-700'"
                        class="rounded-lg px-4 py-2 text-sm font-semibold" x-text="tab.name"></button>
            </template>
        </div>

        <div x-show="bookMode === 'flashcard'" class="mx-auto mt-6 max-w-xl">
            <template x-if="bookCard">
                <div>
                    <p class="mb-2 text-sm font-semibold text-slate-500">
                        Kartu <span x-text="bookCardIndex + 1"></span> dari <span x-text="bookDayCards.length"></span>
                    </p>
                    <button type="button" @click="bookFlipped = !bookFlipped" :aria-pressed="bookFlipped"
                            class="w-full rounded-2xl border border-stone-200 bg-stone-50 p-6 text-center">
                        <div class="py-3"><span lang="ja" class="font-jp text-5xl font-bold text-slate-900" x-text="bookCard.kanji"></span></div>
                        <div x-show="bookFlipped" class="mt-5 grid gap-3 border-t border-stone-200 pt-4 sm:grid-cols-2">
                            <div class="rounded-xl bg-white p-3">
                                <span class="mb-2 block text-xs font-semibold text-slate-500">Cara baca</span>
                                <span lang="ja" class="font-jp text-xl text-slate-900" x-text="bookCard.reading"></span>
                            </div>
                            <div class="rounded-xl bg-white p-3">
                                <span class="mb-2 block text-xs font-semibold text-slate-500">Arti</span>
                                <span class="font-jp text-lg text-slate-900" x-text="bookCard.meaning"></span>
                            </div>
                        </div>
                        <span class="mt-3 block text-xs font-semibold text-indigo-700"
                              x-text="bookFlipped ? 'Sembunyikan jawaban' : 'Balik kartu'"></span>
                    </button>
                    <div class="mt-3 flex justify-between gap-2">
                        <button type="button" @click="moveBookCard(-1)" :disabled="bookCardIndex === 0"
                                class="rounded-lg border border-stone-200 px-4 py-2 text-sm font-semibold disabled:opacity-40">Sebelumnya</button>
                        <button type="button" @click="moveBookCard(1)" :disabled="bookCardIndex >= bookDayCards.length - 1"
                                class="rounded-lg border border-stone-200 px-4 py-2 text-sm font-semibold disabled:opacity-40">Berikutnya</button>
                    </div>
                </div>
            </template>
            <p x-show="!bookCard" class="text-sm text-slate-600">Materi untuk Day ini belum tersedia.</p>
        </div>

        <div x-show="bookMode === 'quiz'" class="mt-6 border-t border-stone-200 pt-5">
            <div class="flex flex-wrap items-end gap-3">
                <label class="text-sm font-semibold text-slate-700">
                    Day Awal
                    <select x-model.number="bookStartDay" @change="clearBookQuiz()" class="mt-1 block rounded-lg border border-stone-300 bg-white px-3 py-2">
                        @foreach ($bookDays as $day)
                            <option value="{{ $day['day'] }}">Day {{ sprintf('%02d', $day['day']) }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="text-sm font-semibold text-slate-700">
                    Day Akhir
                    <select x-model.number="bookEndDay" @change="clearBookQuiz()" class="mt-1 block rounded-lg border border-stone-300 bg-white px-3 py-2">
                        @foreach ($bookDays as $day)
                            <option value="{{ $day['day'] }}">Day {{ sprintf('%02d', $day['day']) }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="text-sm font-semibold text-slate-700">
                    Jumlah Soal
                    <select x-model="bookQuizCountMode" @change="clearBookQuiz()" class="mt-1 block rounded-lg border border-stone-300 bg-white px-3 py-2">
                        <option value="10">10 Soal</option>
                        <option value="20">20 Soal</option>
                        <option value="30">30 Soal</option>
                        <option value="50">50 Soal</option>
                        <option value="all">Semua Soal Dipilih</option>
                        <option value="custom">Atur Sendiri...</option>
                    </select>
                </label>
                <label x-show="bookQuizCountMode === 'custom'" x-cloak class="text-sm font-semibold text-slate-700">
                    Ketik Jumlah
                    <input type="number" min="1" :max="Math.max(1, bookQuizPool.length)"
                           x-model.number="bookQuizCustomCount" @input="clearBookQuiz()"
                           class="mt-1 block w-28 rounded-lg border border-stone-300 bg-white px-3 py-2">
                </label>
                <button type="button" @click="startBookQuiz()" :disabled="bookQuizPool.length < 2 || bookStartDay > bookEndDay"
                        class="rounded-lg bg-rose-600 px-4 py-2 text-sm font-semibold text-white hover:bg-rose-700 transition disabled:opacity-40 cursor-pointer"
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
                        <span lang="ja" class="font-jp text-4xl sm:text-5xl font-bold text-slate-900" x-text="bookQuestion.card.kanji"></span>
                    </div>
                    <div class="mt-4 grid gap-2 sm:grid-cols-2">
                        <template x-for="(choice, index) in bookQuestion.choices" :key="index">
                            <button type="button" @click="answerBookQuiz(index)" :disabled="bookQuizChoice !== null"
                                    :class="bookQuizChoice === null ? 'border-stone-200 hover:border-indigo-500' : (index === bookQuestion.correctIndex ? 'border-emerald-600 bg-emerald-50' : (index === bookQuizChoice ? 'border-rose-500 bg-rose-50' : 'border-stone-200'))"
                                    class="flex min-h-14 items-center gap-2 rounded-lg border p-3 text-left transition cursor-pointer">
                                <span class="shrink-0 text-xs font-bold text-slate-500" x-text="'ABCD'[index]"></span>
                                <span class="min-w-0 flex-1"><span class="font-jp text-lg text-slate-900" x-text="choice"></span></span>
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
                        <div class="border-t border-stone-200 pt-2 text-sm text-slate-700">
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
        @foreach ($bookDays as $day)
            <template x-if="mode === 'book' && bookMode === 'reference' && bookDay === {{ $day['day'] }}">
                <div class="mt-6 border-t border-stone-200 pt-5">
                    <h3 class="text-base font-bold text-slate-900">
                        Day {{ sprintf('%02d', $day['day']) }}{{ $day['topic'] ? ' · ' . $day['topic'] : '' }}
                    </h3>
                    @forelse ($day['pages'] as $page)
                        <figure class="mx-auto mt-5 max-w-xl">
                            <figcaption class="mb-2 flex flex-wrap items-center justify-between gap-2 text-sm text-slate-600">
                                <span>{{ $page['label'] }}</span>
                                <a href="{{ asset('kanji_book/' . $page['file']) }}" target="_blank" rel="noopener"
                                   class="font-semibold text-indigo-700 hover:underline">Buka gambar ukuran asli</a>
                            </figcaption>
                            <img src="{{ asset('kanji_book/' . $page['file']) }}"
                                 width="{{ $page['width'] }}" height="{{ $page['height'] }}"
                                 alt="Daftar kanji Day {{ sprintf('%02d', $day['day']) }}, {{ $page['label'] }}"
                                 class="mx-auto h-auto max-w-full rounded-lg border border-stone-200">
                        </figure>
                    @empty
                        <p class="mt-3 text-sm text-slate-600">Gambar materi Day 17 belum tersedia.</p>
                    @endforelse
                </div>
            </template>
        @endforeach
    </section>
</div>

<script>
function kanjiApp(kanjiList, categories, bookCards) {
    return {
        allKanji: kanjiList,
        categories: categories,
        selectedCategory: 'ALL',
        mode: 'book',
        bookDay: 1,
        bookMode: 'flashcard',
        bookCards: bookCards,
        bookCardIndex: 0,
        bookFlipped: false,
        bookStartDay: 1,
        bookEndDay: 1,
        bookQuizCountMode: '10',
        bookQuizCustomCount: 15,
        bookQuiz: [],
        bookQuizIndex: 0,
        bookQuizScore: 0,
        bookQuizChoice: null,
        bookQuizFinished: false,
        currentIndex: 0,
        flipped: false,
        masteredIds: JSON.parse(localStorage.getItem('jft_kanji_mastered') || '[]'),
        shuffledOrder: null,

        quizQuestions: [],
        quizIndex: 0,
        quizScore: 0,
        quizSelected: null,
        quizFinished: false,

        get bookDayCards() {
            return this.bookCards.filter(card => card.day === this.bookDay);
        },

        get bookCard() {
            return this.bookDayCards[this.bookCardIndex];
        },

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

        resetBookCard() {
            this.bookCardIndex = 0;
            this.bookFlipped = false;
        },

        moveBookCard(direction) {
            this.bookCardIndex += direction;
            this.bookFlipped = false;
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

        startBookQuiz() {
            const limit = this.targetBookQuizCount;
            const pool = this.shuffled(this.bookQuizPool);
            const fallbackPool = this.shuffled(this.bookCards);
            this.clearBookQuiz();

            const questions = [];
            const seen = new Set();
            for (const card of pool) {
                const answerField = questions.length % 2 === 0 ? 'reading' : 'meaning';
                const answer = card[answerField];
                const itemKey = [card.kanji, card.reading, card.meaning].join(':');
                if (seen.has(itemKey)) continue;

                const used = new Set([answer.toLocaleLowerCase()]);
                const distractors = [];
                for (const candidate of this.shuffled(pool)) {
                    const choice = candidate[answerField];
                    if (candidate.kanji === card.kanji || used.has(choice.toLocaleLowerCase())) continue;
                    used.add(choice.toLocaleLowerCase());
                    distractors.push(choice);
                    if (distractors.length === 3) break;
                }
                if (distractors.length < 3) {
                    for (const candidate of fallbackPool) {
                        const choice = candidate[answerField];
                        if (candidate.kanji === card.kanji || used.has(choice.toLocaleLowerCase())) continue;
                        used.add(choice.toLocaleLowerCase());
                        distractors.push(choice);
                        if (distractors.length === 3) break;
                    }
                }
                if (!distractors.length) continue;

                const choices = this.shuffled([answer, ...distractors]);
                seen.add(itemKey);
                questions.push({
                    card,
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

        get filteredKanji() {
            const base = this.selectedCategory === 'ALL'
                ? this.allKanji
                : this.allKanji.filter(k => k.category === this.selectedCategory);
            if (this.shuffledOrder) {
                const map = new Map(base.map(k => [k.id, k]));
                return this.shuffledOrder.map(id => map.get(id)).filter(Boolean);
            }
            return base;
        },

        get currentCard() {
            return this.filteredKanji[this.currentIndex] || this.filteredKanji[0];
        },

        get currentQuiz() {
            return this.quizQuestions[this.quizIndex];
        },

        setMode(newMode) {
            this.mode = newMode;
            if (newMode === 'quiz' && this.quizQuestions.length === 0) {
                this.startQuiz();
            }
        },

        selectCategory(cat) {
            this.selectedCategory = cat;
            this.shuffledOrder = null;
            this.currentIndex = 0;
            this.flipped = false;
            if (this.mode === 'quiz') {
                this.startQuiz();
            }
        },

        nextCard() {
            this.flipped = false;
            this.currentIndex = (this.currentIndex + 1) % this.filteredKanji.length;
        },

        prevCard() {
            this.flipped = false;
            this.currentIndex = (this.currentIndex - 1 + this.filteredKanji.length) % this.filteredKanji.length;
        },

        shuffleCards() {
            const ids = this.filteredKanji.map(k => k.id);
            for (let i = ids.length - 1; i > 0; i--) {
                const j = Math.floor(Math.random() * (i + 1));
                [ids[i], ids[j]] = [ids[j], ids[i]];
            }
            this.shuffledOrder = ids;
            this.currentIndex = 0;
            this.flipped = false;
        },

        toggleMastered(id) {
            if (this.masteredIds.includes(id)) {
                this.masteredIds = this.masteredIds.filter(x => x !== id);
            } else {
                this.masteredIds.push(id);
            }
            localStorage.setItem('jft_kanji_mastered', JSON.stringify(this.masteredIds));
        },

        isMastered(id) {
            return this.masteredIds.includes(id);
        },

        startQuiz() {
            const pool = [...this.filteredKanji];
            for (let i = pool.length - 1; i > 0; i--) {
                const j = Math.floor(Math.random() * (i + 1));
                [pool[i], pool[j]] = [pool[j], pool[i]];
            }
            const count = Math.min(10, pool.length);
            const selected = pool.slice(0, count);

            this.quizQuestions = selected.map((item, idx) => {
                const askReading = idx % 2 === 0;
                const correctVal = askReading
                    ? (item.kunyomi !== '-' ? item.kunyomi : item.onyomi)
                    : item.meaning;

                const distractors = this.allKanji
                    .filter(k => k.id !== item.id)
                    .map(k => askReading ? (k.kunyomi !== '-' ? k.kunyomi : k.onyomi) : k.meaning)
                    .filter((v, i, arr) => v && v !== correctVal && arr.indexOf(v) === i);

                for (let i = distractors.length - 1; i > 0; i--) {
                    const j = Math.floor(Math.random() * (i + 1));
                    [distractors[i], distractors[j]] = [distractors[j], distractors[i]];
                }

                const options = [correctVal, ...distractors.slice(0, 3)];
                for (let i = options.length - 1; i > 0; i--) {
                    const j = Math.floor(Math.random() * (i + 1));
                    [options[i], options[j]] = [options[j], options[i]];
                }

                return {
                    kanji: item.kanji,
                    typeLabel: askReading ? 'Cara Baca Kanji' : 'Arti Kanji',
                    prompt: askReading ? 'Manakah cara baca yang tepat untuk Kanji di atas?' : 'Apa arti dari Kanji di atas?',
                    options: options,
                    correctIndex: options.indexOf(correctVal),
                    detail: `${item.kanji} = ${item.meaning} (On: ${item.onyomi}, Kun: ${item.kunyomi})`
                };
            });

            this.quizIndex = 0;
            this.quizScore = 0;
            this.quizSelected = null;
            this.quizFinished = false;
        },

        answerQuiz(idx) {
            if (this.quizSelected !== null) return;
            this.quizSelected = idx;
            if (idx === this.currentQuiz.correctIndex) {
                this.quizScore++;
            }
        },

        nextQuiz() {
            if (this.quizIndex + 1 >= this.quizQuestions.length) {
                this.quizFinished = true;
            } else {
                this.quizIndex++;
                this.quizSelected = null;
            }
        }
    };
}
</script>
@endsection
