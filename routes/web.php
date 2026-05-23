<?php

use App\Http\Controllers\BookController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicBookController;
use App\Models\Book;
use Illuminate\Support\Facades\Route;

// Herkese açık katalog (slug'lu detay URL'leri — SEO: /kitaplar/...)
Route::get('/', [PublicBookController::class, 'index'])->name('catalog.index');
Route::get('/kitaplar/{book:slug}', [PublicBookController::class, 'show'])->name('catalog.show');

// Eski /books/... adreslerini yönlendir
Route::get('/books/{book:slug}', function (Book $book) {
    return redirect()->route('catalog.show', $book, 301);
});

Route::get('/dashboard', DashboardController::class)
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Yönetim paneli (giriş + admin yetkisi)
Route::middleware(['auth', 'throttle:library-limiter'])->prefix('admin')->name('admin.')->group(function () {
    Route::middleware(['can:manage-library'])->group(function () {
        Route::resource('categories', CategoryController::class)->except(['index']);
        Route::resource('books', BookController::class)->except(['index', 'show']);

        Route::get('categories', [CategoryController::class, 'index'])->name('categories.index');
        Route::get('books/trash', [BookController::class, 'trash'])->name('books.trash');
        Route::post('books/trash/{id}/restore', [BookController::class, 'restore'])->name('books.restore');
        Route::delete('books/trash/{id}', [BookController::class, 'forceDestroy'])->name('books.force-destroy');
        Route::get('books', [BookController::class, 'index'])->name('books.index');
        Route::get('books/{book}', [BookController::class, 'show'])->name('books.show');
    });
});

require __DIR__.'/auth.php';
