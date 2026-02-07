<?php

use App\Http\Controllers\BookController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });
// Route::get('/', function () {return view('books.index');});
// Route::resource('books', BookController::class);
Route::get('/', [BookController::class, 'index']);
Route::resource('books', BookController::class);
