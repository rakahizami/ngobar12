<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\RayonController;
use App\Http\Controllers\RombelController;
use App\Models\Rayon;
use App\Models\Rombel;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard')->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])
        ->middleware('throttle:5,1')
        ->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard', [
            'jumlahRayon' => Rayon::count(),
            'jumlahRombel' => Rombel::count(),
        ]);
    })->name('dashboard');
    Route::resource('rayon', RayonController::class)->except('show');
    Route::resource('rombel', RombelController::class)->except('show');
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
});
