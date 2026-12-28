<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DokumenController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('login'));

Route::get('/login', [LoginController::class, 'show'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.proses');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function (): void {
    Route::get('/dokumen', [DokumenController::class, 'index'])->name('dokumen.index');

    Route::middleware('can:kelola-dokumen')->group(function (): void {
        Route::resource('dokumen', DokumenController::class)
            ->parameters(['dokumen' => 'dokumen'])
            ->except(['index', 'show']);
    });
});
