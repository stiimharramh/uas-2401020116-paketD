<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RuangController;

Route::get('/', function () {
    return redirect('/ruang');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.process');
});

Route::middleware('auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    Route::get('/ruang', [RuangController::class, 'index'])
        ->name('ruang.index');

    Route::middleware('can:kelola-ruang')->group(function () {
        Route::get('/ruang/create', [RuangController::class, 'create'])
            ->name('ruang.create');

        Route::post('/ruang', [RuangController::class, 'store'])
            ->name('ruang.store');

        Route::get('/ruang/{ruang}/edit', [RuangController::class, 'edit'])
            ->name('ruang.edit');

        Route::put('/ruang/{ruang}', [RuangController::class, 'update'])
            ->name('ruang.update');

        Route::delete('/ruang/{ruang}', [RuangController::class, 'destroy'])
            ->name('ruang.destroy');
    });
});