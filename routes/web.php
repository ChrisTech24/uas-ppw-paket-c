<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DokumenController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dokumen');

Route::get('/login', [LoginController::class, 'create'])->name('login');
Route::post('/login', [LoginController::class, 'store'])->name('login.store');
Route::post('/logout', [LoginController::class, 'destroy'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function (): void {
    Route::get('/dokumen', [DokumenController::class, 'index'])->name('dokumen.index');

    Route::middleware('can:kelola-dokumen')->group(function (): void {
        Route::resource('dokumen', DokumenController::class)
            ->parameters(['dokumen' => 'dokumen'])
            ->except(['index', 'show']);
    });
});
