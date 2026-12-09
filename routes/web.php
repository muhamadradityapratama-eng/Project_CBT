<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\SetupController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\RecordController;
use App\Models\Pengguna;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (! Pengguna::query()->exists()) {
        return redirect()->route('setup');
    }

    if (! Auth::check()) {
        return redirect()->route('login');
    }

    return Auth::user()->peran === 'siswa'
        ? redirect()->route('portal')
        : redirect()->route('dashboard');
})->name('home');

Route::middleware('guest')->group(function (): void {
    Route::get('/setup', [SetupController::class, 'create'])->name('setup');
    Route::post('/setup', [SetupController::class, 'store'])->middleware('throttle:5,1')->name('setup.store');
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->middleware('throttle:5,1')->name('login.store');
});

Route::middleware('auth')->group(function (): void {
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
    Route::get('/portal', [DashboardController::class, 'portal'])->middleware('role:siswa')->name('portal');
    Route::post('/portal/kunjungan/{kunjungan}/penilaian', [DashboardController::class, 'rate'])->middleware('role:siswa')->name('portal.rate');

    Route::prefix('panel')->middleware('role:admin,petugas')->group(function (): void {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/{resource}/create', [RecordController::class, 'create'])->name('records.create');
        Route::post('/{resource}', [RecordController::class, 'store'])->name('records.store');
        Route::get('/{resource}/{record}/edit', [RecordController::class, 'edit'])->name('records.edit');
        Route::put('/{resource}/{record}', [RecordController::class, 'update'])->name('records.update');
        Route::delete('/{resource}/{record}', [RecordController::class, 'destroy'])->name('records.destroy');
        Route::get('/{resource}', [RecordController::class, 'index'])->name('records.index');
    });
});
