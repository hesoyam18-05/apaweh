@extends('layouts.app')

@section('title', 'Pilih Paket & Instruksi Simulasi Ujian — JFT-Basic')

@section('content')
<div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8 py-8 sm:py-10"
     x-data="{
        packages: {{ \Illuminate\Support\Js::from($packages) }},
        selectedSlug: {{ \Illuminate\Support\Js::from($packages[0]['slug'] ?? '') }},
        get selectedPackage() {
            return this.packages.find(p => p.slug === this.selectedSlug) || this.packages[0] || null;
        }
     }">

    @if(session('status'))
        <div class="mb-6 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm font-medium text-amber-800">
            {{ session('status') }}
        </div>
    @endif

    <div class="rounded-3xl border border-stone-200 bg-white shadow-sm overflow-hidden">
        <!-- Header -->
        <div class="bg-slate-900 px-6 py-8 sm:px-10 text-white">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <span class="inline-flex items-center gap-2 rounded-full bg-rose-600/20 border border-rose-500/30 px-3 py-1 text-xs font-semibold text-rose-300">
                        Prometric CBT Simulation • {{ $summary['metadata']['level'] ?? 'CEFR A2' }}
                    </span>
                    <h1 class="mt-3 text-2xl sm:text-3xl font-extrabold tracking-tight">
                        Simulasi Ujian Resmi JFT-Basic
                    </h1>
                    <p class="mt-1.5 text-sm text-slate-300">
                        Pilih paket soal PDF yang ingin dikerjakan. Soal ditampilkan berurutan persis seperti isi PDF (tanpa diacak).
                    </p>
                </div>
                <div class="rounded-2xl bg-white/10 border border-white/15 px-5 py-3.5 text-right">
                    <div class="text-xs uppercase tracking-wider text-slate-300">Durasi Simulasi</div>
                    <div class="text-2xl font-extrabold text-white">{{ $summary['metadata']['duration_minutes'] ?? 45 }} Menit</div>
                </div>
            </div>
        </div>

        <div class="p-6 sm:p-10 space-y-8">
            <!-- PILIH PAKET SOAL -->
            <div>
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-4">
                    <div>
                        <h2 class="text-lg font-bold text-slate-900">1. Pilih Paket Soal Ujian</h2>
                        <p class="text-xs text-slate-500">Tersedia {{ count($packages) }} paket soal dari bank PDF (sesi Choukai dilewati sementara).</p>
                    </div>
                    <template x-if="selectedPackage">
                        <div class="inline-flex items-center gap-2 rounded-xl bg-rose-50 border border-rose-200 px-3.5 py-2 text-xs font-bold text-rose-800">
                            <span>Terpilih:</span>
                            <span x-text="selectedPackage.name"></span>
                            <span>•</span>
                            <span x-text="selectedPackage.counts.total + ' Soal (Maks ' + selectedPackage.max_score + ' Poin)'"></span>
                        </div>
                    </template>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3.5">
                    @foreach($packages as $pkg)
                        <button type="button"
                                @click="selectedSlug = '{{ $pkg['slug'] }}'"
                                :class="selectedSlug === '{{ $pkg['slug'] }}'
                                    ? 'border-rose-600 bg-rose-50/70 ring-2 ring-rose-600/20 shadow-sm'
                                    : 'border-stone-200 bg-white hover:border-slate-400 hover:bg-stone-50'"
                                class="text-left rounded-2xl border-2 p-4 transition cursor-pointer flex flex-col justify-between">
                            <div>
                                <div class="flex items-start justify-between gap-2">
                                    <span class="font-bold text-slate-900 font-jp text-sm sm:text-base">{{ $pkg['name'] }}</span>
                                    <span :class="selectedSlug === '{{ $pkg['slug'] }}' ? 'bg-rose-600 text-white' : 'bg-stone-100 text-slate-600'"
                                          class="rounded-full px-2.5 py-0.5 text-[11px] font-bold shrink-0">
                                        {{ $pkg['counts']['total'] ?? 0 }} Soal
                                    </span>
                                </div>
                                <p class="mt-0.5 text-[11px] text-slate-400 truncate">{{ $pkg['source_file'] }}</p>
                            </div>

                            <div class="mt-3 pt-2.5 border-t border-stone-200/70 flex flex-wrap items-center justify-between gap-1 text-[11px] font-semibold text-slate-600">
                                <div class="flex flex-wrap gap-1.5">
                                    <span class="rounded bg-stone-100 px-1.5 py-0.5">もじ {{ $pkg['counts']['moji_goi'] ?? 0 }}</span>
                                    <span class="rounded bg-stone-100 px-1.5 py-0.5">かいわ {{ $pkg['counts']['kaiwa_hyougen'] ?? 0 }}</span>
                                    <span class="rounded bg-stone-100 px-1.5 py-0.5">どっかい {{ $pkg['counts']['dokkai'] ?? 0 }}</span>
                                </div>
                                <span class="text-rose-700 font-bold">Maks {{ $pkg['max_score'] }}</span>
                            </div>
                        </button>
                    @endforeach
                </div>
            </div>

            <!-- Rincian Sesi & Bobot -->
            <div>
                <h2 class="text-lg font-bold text-slate-900 mb-4">2. Struktur Urutan Soal & Bobot Penilaian</h2>
                <div class="overflow-x-auto rounded-2xl border border-stone-200">
                    <table class="min-w-full divide-y divide-stone-200 text-sm">
                        <thead class="bg-stone-50 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
                            <tr>
                                <th class="px-5 py-3.5">Bagian Ujian</th>
                                <th class="px-5 py-3.5">Soal di Paket Terpilih</th>
                                <th class="px-5 py-3.5">Bobot / Soal</th>
                                <th class="px-5 py-3.5">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-stone-100 bg-white">
                            @foreach($summary['sections'] as $section)
                                <tr class="{{ $section['enabled'] ? '' : 'bg-stone-50/70 text-slate-400' }}">
                                    <td class="px-5 py-4">
                                        <div class="font-bold {{ $section['enabled'] ? 'text-slate-900' : 'text-slate-500' }}">
                                            {{ $section['title'] }}
                                        </div>
                                        @if($section['enabled'] && !empty($section['subcategories']))
                                            <div class="mt-1 flex flex-wrap gap-1.5">
                                                @foreach($section['subcategories'] as $sub)
                                                    <span class="rounded bg-stone-100 px-2 py-0.5 text-[11px] font-medium text-slate-600">
                                                        {{ $sub['label'] }}
                                                    </span>
                                                @endforeach
                                            </div>
                                        @endif
                                    </td>
                                    <td class="px-5 py-4 font-semibold">
                                        @if($section['enabled'])
                                            <span x-text="selectedPackage ? (selectedPackage.counts['{{ $section['key'] }}'] + ' Soal') : '{{ $section['question_count'] }} Soal'"></span>
                                        @else
                                            {{ $section['question_count'] }} Soal
                                        @endif
                                    </td>
                                    <td class="px-5 py-4">{{ $section['points_per_question'] }} Poin</td>
                                    <td class="px-5 py-4">
                                        @if($section['enabled'])
                                            <span class="inline-flex items-center rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-semibold text-emerald-700">
                                                Aktif (Urutan Asli PDF)
                                            </span>
                                        @else
                                            <span class="inline-flex items-center rounded-full bg-stone-200 px-2.5 py-0.5 text-xs font-semibold text-slate-600">
                                                Dilewati Sementara
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="bg-slate-900 text-white text-sm">
                            <tr>
                                <td class="px-5 py-3.5 font-bold">Total Paket Terpilih + Base Score (+{{ $summary['base_score'] }})</td>
                                <td class="px-5 py-3.5 font-bold" x-text="selectedPackage ? (selectedPackage.counts.total + ' Soal') : '-'"></td>
                                <td class="px-5 py-3.5 text-slate-300">-</td>
                                <td class="px-5 py-3.5 font-extrabold text-rose-300" x-text="selectedPackage ? ('Maks ' + selectedPackage.max_score + ' Poin') : '-'"></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex flex-wrap items-center justify-between gap-4 pt-4 border-t border-stone-200">
                <a href="{{ route('home') }}"
                   class="inline-flex items-center gap-2 rounded-xl border border-stone-200 bg-white px-5 py-3 text-sm font-semibold text-slate-700 hover:bg-stone-100 transition">
                    &larr; Kembali ke Menu Utama
                </a>

                <div class="flex flex-wrap items-center gap-3">
                    @if($hasActiveExam)
                        <a href="{{ route('exam.cbt') }}"
                           class="inline-flex items-center gap-2 rounded-xl border-2 border-indigo-600 bg-indigo-50 px-5 py-3 text-sm font-bold text-indigo-700 hover:bg-indigo-100 transition">
                            Lanjutkan: {{ $activePackageName ?? 'Ujian Berjalan' }} &rarr;
                        </a>
                    @endif

                    <form action="{{ route('exam.start') }}" method="POST">
                        @csrf
                        <input type="hidden" name="package" :value="selectedSlug">
                        <button type="submit"
                                class="inline-flex items-center gap-2 rounded-xl bg-rose-600 px-7 py-3.5 text-sm font-bold text-white shadow-lg shadow-rose-600/25 hover:bg-rose-700 transition cursor-pointer">
                            <span>Mulai Paket: <span class="font-jp" x-text="selectedPackage ? selectedPackage.name : ''"></span></span>
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                            </svg>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
