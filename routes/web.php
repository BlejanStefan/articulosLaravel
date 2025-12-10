<?php

use App\Http\Controllers\ArticulosController;
use App\Http\Controllers\HolaMundoController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
Route::get('/articulos/index', [ArticulosController::class, 'index'])->name('articulos.index');

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/articulos/crear',[ArticulosController::class, 'crear'])->name('articulos.crear');
    Route::post('/articulos',[ArticulosController::class,'store'])->name('articulos.store');
    Route::get('/articulos/{id}/edit', [ArticulosController::class, 'edit'])->name('articulos.edit');
    Route::put('/articulos/{id}', [ArticulosController::class, 'update'])->name('articulos.update');
    Route::delete('/articulos/{id}',[ArticulosController::class, 'destroy'])->name('articulos.destroy');
});

require __DIR__.'/auth.php';
Route::get('/hola',[HolaMundoController::class,'hola']);
Route::get('/hola/{nombre}', [HolaMundoController::class, 'show']);
Route::get('/articulos', [ArticulosController::class, 'showArticulos']);
Route::get('/articulos/All', [ArticulosController::class, 'showAllArticulos']);
Route::get('/articulos/{id}',[ArticulosController::class, 'show'])->name('articulos.show');

