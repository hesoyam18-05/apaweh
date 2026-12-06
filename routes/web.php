<?php

use App\Http\Controllers\ExamController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\StudyController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::prefix('study')->name('study.')->group(function (): void {
    Route::get('/kanji', [StudyController::class, 'kanji'])->name('kanji');
    Route::get('/kotoba', [StudyController::class, 'kotoba'])->name('kotoba');
    Route::get('/bunpou', [StudyController::class, 'bunpou'])->name('bunpou');
    Route::get('/perubahan-kata', [StudyController::class, 'conjugation'])->name('conjugation');
    Route::get('/tanggal-satuan', [StudyController::class, 'counters'])->name('counters');
    Route::get('/partikel', [StudyController::class, 'particles'])->name('particles');
    Route::get('/kaiwa', [StudyController::class, 'kaiwa'])->name('kaiwa');
    Route::get('/kosoado', [StudyController::class, 'kosoado'])->name('kosoado');
});

Route::prefix('exam')->name('exam.')->group(function (): void {
    Route::get('/', [ExamController::class, 'index'])->name('index');
    Route::post('/start', [ExamController::class, 'start'])->name('start');
    Route::get('/cbt', [ExamController::class, 'cbt'])->name('cbt');
    Route::post('/progress', [ExamController::class, 'saveProgress'])->name('progress');
    Route::post('/submit', [ExamController::class, 'submit'])->name('submit');
    Route::get('/result', [ExamController::class, 'result'])->name('result');
});
