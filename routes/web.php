<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;

Route::get('/', [BookController::class, 'index']);
Route::get('/create', [BookController::class, 'create']);
Route::post('/store', [BookController::class, 'store']);
Route::get('/edit/{id}', [BookController::class, 'edit']);
Route::post('/update/{id}', [BookController::class, 'update']);
Route::delete('/delete/{id}', [BookController::class, 'destroy']);
