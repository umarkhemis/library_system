<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\BorrowingController;
use App\Http\Controllers\AuthController;

// Authentication routes
Route::get('/', [AuthController::class, 'loginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/register', [AuthController::class, 'registerForm'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected routes (require login)
Route::middleware(['auth.custom'])->group(function () {
    Route::get('/dashboard', [StudentController::class, 'dashboard'])->name('dashboard');
    Route::get('/books', [BookController::class, 'index'])->name('books.index');
    Route::post('/borrow/{book}', [BorrowingController::class, 'borrow'])->name('books.borrow');
    Route::post('/return/{borrowing}', [BorrowingController::class, 'return'])->name('books.return');
    Route::get('/my-borrowings', [BorrowingController::class, 'myBorrowings'])->name('my.borrowings');
});

// Admin routes
Route::middleware(['auth.custom', 'admin'])->group(function () {
    Route::get('/admin/books', [BookController::class, 'adminIndex'])->name('admin.books');
    Route::get('/admin/books/create', [BookController::class, 'create'])->name('admin.books.create');
    Route::post('/admin/books', [BookController::class, 'store'])->name('admin.books.store');
    Route::get('/admin/books/{book}/edit', [BookController::class, 'edit'])->name('admin.books.edit');
    Route::put('/admin/books/{book}', [BookController::class, 'update'])->name('admin.books.update');
    Route::delete('/admin/books/{book}', [BookController::class, 'destroy'])->name('admin.books.destroy');
    Route::match(['GET', 'POST'], '/admin/authors', [BookController::class, 'authors'])->name('admin.authors');
});
