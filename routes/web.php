<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;
use App\Http\Controllers\AuthController;


// Public routes
Route::middleware('guest')->group(function () {
    // Login routes
    Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('login', [LoginController::class, 'login']);

    // Register routes
    Route::get('register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('register', [RegisterController::class, 'register']);
});



// Authenticated routes (only accessible when logged in)
Route::middleware('auth')->group(function () {
    // Logout route
    Route::post('logout', [LoginController::class, 'logout'])->name('logout');
});
Route::resource('books', BookController::class);

Route::prefix('books')->name('books.')->group(function () {
    
    Route::get('books/trash', [BookController::class, 'trash'])->name('trash');
    Route::post('trash/{id}/restore', [BookController::class, 'restore'])->name('restore');
    Route::delete('trash/{id}/force-delete', [BookController::class, 'forceDelete'])->name('force-delete');
    Route::post('trash/restore-all', [BookController::class, 'restoreAll'])->name('restore-all');
    Route::delete('trash/empty', [BookController::class, 'emptyTrash'])->name('empty-trash');
});

Route::resource('books', BookController::class)->except(['show']);
Route::get('books/{book}', [BookController::class, 'show'])->name('books.show')->where('book', '[0-9]+');

Route::get('/books-export/pdf', [BookController::class, 'exportPdf'])->name('books.export.pdf');

Route::resource('books', BookController::class);

Route::get('/', function () {
    return view('welcome.blade.php');
});

// Authentication routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Protected routes
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
    
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});
Route::get('/', function () {
    return redirect()->route('books.index');
});

Route::resource('books', BookController::class);
Route::get('/books', [App\Http\Controllers\BookController::class, 'index'])->name('books.index');
Route::get('/dashboard', [App\Http\Controllers\DashboardController::class, 'index'])->name('dashboard');

