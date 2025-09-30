<?php

use Illuminate\Support\Facades\Route;


Route::get('/matakuliah', [MatakuliahController::class, 'index']);

Route::get('/matakuliah/create', [MatakuliahController::class, 'create']);

Route::post('/matakuliah/store', [MatakuliahController::class, 'store']);

Route::get('/matakuliah/show', [MatakuliahController::class, 'show']);

Route::get('/matakuliah/show/{kode?}', [MatakuliahController::class, 'show']);

Route::get('/matakuliah/edit/{kode}', [MatakuliahController::class, 'edit']);

Route::put('/matakuliah/update/{kode}', [MatakuliahController::class, 'update']);

Route::delete('/matakuliah/delete/{kode}', [MatakuliahController::class, 'destroy']);

