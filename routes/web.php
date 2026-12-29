<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\RankingController;
use App\Http\Controllers\GenreController;
use App\Http\Controllers\ReviewController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});
Route::get('/books', [BookController::class, 'index'])
    ->name('books.index');
Route::get('/books/create', [BookController::class, 'create'])
    ->name('books.create');
Route::get('/books/{id}', [BookController::class, 'show'])
    ->name('books.show');
Route::get('/ranking', [RankingController::class, 'index'])
    ->name('ranking.index');
Route::get('/favorites', [FavoriteController::class, 'index'])
    ->name('favorites.index');
Route::get('/genres', [GenreController::class, 'index'])
    ->name('genres.index');
Route::post('/favorites/{book}/toggle', [FavoriteController::class, 'toggle'])
    ->name('favorites.toggle');
Route::middleware('auth')->group(function () {
    Route::post('/books/{book}/reviews', [ReviewController::class, 'store'])->name('reviews.store');
    Route::post('/reviews/{review}/like', [ReviewController::class, 'like'])->name('reviews.like');
    Route::get('/reviews/{review}/edit', [ReviewController::class, 'edit'])->name('reviews.edit');
    Route::put('/reviews/{review}', [ReviewController::class, 'update'])->name('reviews.update');
    Route::delete('/reviews/{review}', [ReviewController::class, 'destroy'])->name('reviews.destroy');
});