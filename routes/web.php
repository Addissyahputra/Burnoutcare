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

// Riwayat skrining milik perangkat ini (tanpa login)
Route::prefix('riwayat')->group(function () {
    Route::get('/', [RespondentHistoryController::class, 'myHistory'])->name('history.index');
    Route::delete('/semua', [RespondentHistoryController::class, 'clearMyHistory'])->name('history.clear');
    Route::delete('/{screening}', [RespondentHistoryController::class, 'destroyMyHistory'])
        ->whereNumber('screening')
        ->name('history.destroy');
    Route::get('/{screening}', [RespondentHistoryController::class, 'myShow'])
        ->whereNumber('screening')
        ->name('history.show');
});

// Rekap seluruh responden (khusus peneliti/admin, dilindungi login)
Route::middleware('auth.basic')->prefix('admin/riwayat')->group(function () {
    Route::get('/', [RespondentHistoryController::class, 'index'])->name('admin.history.index');
    Route::get('/export', [RespondentHistoryController::class, 'export'])->name('history.export');
    Route::get('/{screening}', [RespondentHistoryController::class, 'show'])
        ->whereNumber('screening')
        ->name('admin.history.show');
});