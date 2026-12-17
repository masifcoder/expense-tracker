<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PasswordController;
use App\Http\Controllers\TransactionController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// redirect login or dashboard
Route::get('/', function () {

    // check user is logged in or not
    if (Auth::check() == false) {
        return redirect('/login');
    } else {
        return redirect('/dashboard');
    }

});

// guest routes
Route::middleware('guest')->group(function () {

    // show register and login forms
    Route::get('/register', [AuthController::class, 'register_form'])->name('show_register_form');
    Route::get('/login', [AuthController::class, 'login_form'])->name('show_login_form');

    // forgot password
    Route::get('/forgot-password', [PasswordController::class, 'forgotPasswordForm'])->name('password.request');

    Route::post('/forgot-password', [PasswordController::class, 'send'])
        ->middleware('throttle:3,1,forgot')
        ->name('password.email');

    Route::get('/reset-password/{token}', function (string $token) {
        return view('auth.reset-password', ['token' => $token]);
    })->name('password.reset');

    Route::post('/reset-password', [PasswordController::class, 'reset'])
        ->middleware('throttle:5,1,reset')
        ->name('password.update');



    // register a  user route
    Route::post('/register', [AuthController::class, 'register'])->name('register_user');
    Route::post('/login', [AuthController::class, 'login'])->name('login_user');

    // verify otp
    Route::get('/verify-otp', function () {
        return session()->has('pending_id')
            ? view('auth.verify-otp') : redirect('/login');
    })->name('verification.notice');

    Route::post('/verify-otp', [AuthController::class, 'verify'])
        ->middleware('throttle:5,1,verify');
    Route::post('/resend-otp', [AuthController::class, 'resend'])
        ->middleware('throttle:1,1,resend');

});

// authenticated routes
Route::middleware(['auth', 'verified'])->group(function () {

    // show dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');

    // logout route
    Route::get('/logout', [AuthController::class, 'logout'])->name('auth.logout');

    // categories routes
    Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
    Route::get('/categories/create', [CategoryController::class, 'create'])->name('categories.create');
    Route::post('/categories/store', [CategoryController::class, 'store'])->name('categories.store');

    // delete a category
    Route::delete('/categories/destroy/{id}', [CategoryController::class, 'destroy'])->name('categories.destroy');

    // transactions routes
    Route::get('/transactions', [TransactionController::class, 'index'])->name('transactions.index');
    Route::get('/transactions/create', [TransactionController::class, 'create'])->name('transactions.create');
    Route::post('/transactions/store', [TransactionController::class, 'store'])->name('transactions.store');

    // get categories by its type
    Route::get('/transactions/type', [TransactionController::class, 'getByType'])->name('transactions.cattype');

});
