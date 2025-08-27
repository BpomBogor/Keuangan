<?php

use App\Http\Controllers\SurtugController;
use App\Livewire\Form;
use Illuminate\Support\Facades\Route;
use Livewire\Livewire;

\Illuminate\Support\Facades\Route::get('form', Form::class);

Route::get('/home', function() { 
    return view('home');
});

Route::get('/kinerja', function() { 
    return view('kinerja');
});

Route::get('surtug/internal/cetak/{id}', [SurtugController::class, 'cetak'])->name('cetak.surtug');
Route::get('surtug/internal/doc/{id}', [SurtugController::class, 'doc'])->name('doc.surtug');
Route::get('surtug/internal/print/{id}', [SurtugController::class, 'print'])->name('print.surtug');
Route::get('surtug/internal/docx/{id}', [SurtugController::class, 'docx'])->name('docx.surtug');

Livewire::setScriptRoute(function ($handle) {
    return Route::get('/eperdana/public/livewire/livewire.js', $handle);
});

livewire::setUpdateRoute(function ($handle) {
    return Route::post('/eperdana/public/livewire/update', $handle);
});

Route::get('/test/env', function () {
    dd(env('DB_DATABASE')); // Dump 'db' variable value one by one
});
