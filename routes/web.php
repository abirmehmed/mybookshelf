<?php

use App\Http\Controllers\BookController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('books.index');
})->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::resource('books', BookController::class);
});

require __DIR__.'/auth.php';
