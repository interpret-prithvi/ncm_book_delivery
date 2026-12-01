<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\SuperadminController;
use Illuminate\Support\Facades\Route;

// ---------------------------------------------------------------
// Public routes — no auth required
// ---------------------------------------------------------------
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/books', [BookController::class, 'index'])->name('books.index');
Route::get('/books/{id}', [BookController::class, 'show'])->name('books.show');

// ---------------------------------------------------------------
// Student routes — auth + verified + student|admin|superadmin role
// ---------------------------------------------------------------
Route::middleware(['auth', 'verified', 'role:student,admin,superadmin'])
    ->group(function () {

    Route::get('/dashboard', [StudentController::class, 'dashboard'])->name('dashboard');

    Route::prefix('student')->name('student.')->group(function () {
        Route::get('/dashboard', [StudentController::class, 'dashboard'])->name('dashboard');
        Route::get('/books',     [StudentController::class, 'booksIndex'])->name('books.index');
        Route::get('/books/{id}',[StudentController::class, 'booksShow'])->name('books.show');
        Route::get('/cart',      [StudentController::class, 'cart'])->name('cart');
        Route::post('/cart',     [StudentController::class, 'cartAdd'])->name('cart.add');
        Route::delete('/cart',   [StudentController::class, 'cartRemove'])->name('cart.remove');
        Route::get('/checkout',  [StudentController::class, 'checkout'])->name('checkout');
        Route::get('/rentals',   [StudentController::class, 'rentals'])->name('rentals');
        Route::get('/fines',     [StudentController::class, 'fines'])->name('fines');
        Route::get('/payments',  [StudentController::class, 'payments'])->name('payments');
        Route::get('/profile',   [StudentController::class, 'profile'])->name('profile');
        Route::put('/profile',   [StudentController::class, 'profileUpdate'])->name('profile.update');
    });

    Route::get('/profile',    [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile',  [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ---------------------------------------------------------------
// Admin routes — auth + verified + admin|superadmin role
// ---------------------------------------------------------------
Route::middleware(['auth', 'verified', 'role:admin,superadmin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    // Books CRUD
    Route::get('/books',           [AdminController::class, 'booksIndex'])->name('books.index');
    Route::get('/books/create',    [AdminController::class, 'booksCreate'])->name('books.create');
    Route::post('/books',          [AdminController::class, 'booksStore'])->name('books.store');
    Route::get('/books/{id}/edit', [AdminController::class, 'booksEdit'])->name('books.edit');
    Route::put('/books/{id}',      [AdminController::class, 'booksUpdate'])->name('books.update');
    Route::delete('/books/{id}',   [AdminController::class, 'booksDestroy'])->name('books.destroy');

    // Copies
    Route::get('/copies',  [AdminController::class, 'copiesIndex'])->name('copies.index');

    // Rentals
    Route::get('/rentals', [AdminController::class, 'rentalsIndex'])->name('rentals.index');

    // Returns & Fines
    Route::get('/returns', [AdminController::class, 'returns'])->name('returns');

    // Orders
    Route::get('/orders',      [AdminController::class, 'ordersIndex'])->name('orders.index');
    Route::get('/orders/{id}', [AdminController::class, 'ordersShow'])->name('orders.show');
    Route::put('/orders/{id}', [AdminController::class, 'ordersUpdate'])->name('orders.update');
});

require __DIR__.'/auth.php';

// ---------------------------------------------------------------
// Superadmin routes — auth + verified + superadmin role only
// ---------------------------------------------------------------
Route::middleware(['auth', 'verified', 'role:superadmin'])
    ->prefix('superadmin')
    ->name('superadmin.')
    ->group(function () {

    Route::get('/dashboard', [SuperadminController::class, 'dashboard'])->name('dashboard');

    // Users
    Route::get('/users',           [SuperadminController::class, 'usersIndex'])->name('users.index');
    Route::get('/users/{id}',      [SuperadminController::class, 'usersShow'])->name('users.show');
    Route::get('/users/{id}/edit', [SuperadminController::class, 'usersEdit'])->name('users.edit');
    Route::put('/users/{id}',      [SuperadminController::class, 'usersUpdate'])->name('users.update');
    Route::delete('/users/{id}',   [SuperadminController::class, 'usersDestroy'])->name('users.destroy');

    // Roles
    Route::get('/roles',      [SuperadminController::class, 'rolesIndex'])->name('roles.index');
    Route::put('/roles/{id}', [SuperadminController::class, 'rolesUpdate'])->name('roles.update');
});

// ---------------------------------------------------------------
// DEV-ONLY: one-click login bypass (local environment only)
// ---------------------------------------------------------------
if (app()->environment('local')) {
    Route::get('/dev/login/{email}', function (string $email) {
        $user = \App\Models\User::where('email', $email)->firstOrFail();
        auth()->login($user);
        if ($user->role === 'superadmin') return redirect()->route('superadmin.dashboard');
        if ($user->role === 'admin')      return redirect()->route('admin.dashboard');
        return redirect()->route('student.dashboard');
    })->name('dev.login');
}
