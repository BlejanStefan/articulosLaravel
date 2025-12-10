<?php
Route::get('/hola',[HolaMundoController::class,'hola']);
Route::get('/hola/{nombre}', [HolaMundoController::class, 'show']);
Route::get('/articulos', [ArticulosController::class, 'showArticulos']);
Route::get('/articulos/All', [ArticulosController::class, 'showAllArticulos']);
Route::get('/articulos/index', [ArticulosController::class, 'index'])->name('articulos.index');
Route::get('/articulos/crear',[ArticulosController::class, 'crear'])->name('articulos.crear');
Route::post('/articulos',[ArticulosController::class,'store'])->name('articulos.store');
Route::get('/articulos/{id}',[ArticulosController::class, 'show'])->name('articulos.show');
Route::delete('/articulos/{id}',[ArticulosController::class, 'destroy'])->name('articulos.destroy');
