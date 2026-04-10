<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/bandas', [App\Http\Controllers\BandaController::class, 'index'])->name('bandas.index');