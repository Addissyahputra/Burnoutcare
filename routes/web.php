<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ScreeningController;
use App\Http\Controllers\RespondentHistoryController;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/skrining/identitas', [ScreeningController::class, 'create'])
    ->name('screening.identity');

Route::post('/skrining/identitas', [ScreeningController::class, 'store'])
    ->name('screening.identity.store');

Route::get('/skrining/pertanyaan', [ScreeningController::class, 'questions'])
    ->name('screening.questions');

Route::post('/skrining/pertanyaan', [ScreeningController::class, 'storeAnswers'])
    ->name('screening.answers.store');

Route::get('/skrining/hasil', [ScreeningController::class, 'result'])
    ->name('screening.result');

// Riwayat responden (khusus peneliti, dilindungi login)
Route::middleware('auth.basic')->prefix('riwayat')->group(function () {
    Route::get('/', [RespondentHistoryController::class, 'index'])->name('history.index');
    Route::get('/export', [RespondentHistoryController::class, 'export'])->name('history.export');
    Route::get('/{screening}', [RespondentHistoryController::class, 'show'])
        ->whereNumber('screening')
        ->name('history.show');
});