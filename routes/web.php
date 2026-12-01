<?php

use App\Http\Controllers\CustomerController;
use App\Http\Controllers\FinalProjectAuthController;
use App\Http\Controllers\FinalProjectCustomerController;
use App\Http\Controllers\FinalProjectPageController;
use App\Http\Controllers\FinalProjectProductController;
use App\Http\Controllers\FinalProjectSaleController;
use App\Http\Controllers\FinalProjectUserController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\Tfa6CustomerController;
use App\Http\Controllers\Tfa6PageController;
use App\Http\Controllers\Tfa6UserController;
use App\Http\Controllers\Tfa7CustomerController;
use App\Http\Controllers\Tfa7PageController;
use App\Http\Controllers\Tfa7UserController;
use App\Http\Controllers\Tfa8AuthController;
use App\Http\Controllers\Tfa8CustomerController;
use App\Http\Controllers\Tfa8PageController;
use App\Http\Controllers\Tfa8UserController;
use App\Http\Controllers\Tsa3PageController;
use App\Http\Controllers\Tsa4AuthController;
use App\Http\Controllers\Tsa4PageController;
use App\Http\Controllers\Tsa4TaskController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('projects.index');

Route::prefix('tfa5')->name('tfa5.')->group(function () {
    Route::get('/', [PageController::class, 'index'])->name('home');
    Route::get('/about', [PageController::class, 'about'])->name('about');
    Route::get('/customers', [CustomerController::class, 'index'])->name('customers');
    Route::get('/users', [UserController::class, 'index'])->name('users');
});

Route::prefix('tfa6')->name('tfa6.')->group(function () {
    Route::get('/', [Tfa6PageController::class, 'index'])->name('home');
    Route::get('/about', [Tfa6PageController::class, 'about'])->name('about');
    Route::get('/customers', [Tfa6CustomerController::class, 'index'])->name('customers');
    Route::get('/users', [Tfa6UserController::class, 'index'])->name('users');
});

Route::prefix('tfa7')->name('tfa7.')->group(function () {
    Route::get('/', [Tfa7PageController::class, 'index'])->name('home');
    Route::get('/about', [Tfa7PageController::class, 'about'])->name('about');

    Route::get('/customers', [Tfa7CustomerController::class, 'index'])->name('customers');
    Route::get('/customers/create', [Tfa7CustomerController::class, 'create'])->name('customers.create');
    Route::post('/customers', [Tfa7CustomerController::class, 'store'])->name('customers.store');
    Route::get('/customers/{customer}/edit', [Tfa7CustomerController::class, 'edit'])->name('customers.edit');
    Route::put('/customers/{customer}', [Tfa7CustomerController::class, 'update'])->name('customers.update');

    Route::get('/users', [Tfa7UserController::class, 'index'])->name('users');
    Route::get('/users/create', [Tfa7UserController::class, 'create'])->name('users.create');
    Route::post('/users', [Tfa7UserController::class, 'store'])->name('users.store');
    Route::get('/users/{user}/edit', [Tfa7UserController::class, 'edit'])->name('users.edit');
    Route::put('/users/{user}', [Tfa7UserController::class, 'update'])->name('users.update');
});

Route::prefix('tsa3')->name('tsa3.')->group(function () {
    Route::get('/', [Tsa3PageController::class, 'index'])->name('home');
    Route::get('/tasks', [Tsa3PageController::class, 'tasks'])->name('tasks');
    Route::get('/profile', [Tsa3PageController::class, 'profile'])->name('profile');
    Route::get('/about', [Tsa3PageController::class, 'about'])->name('about');
});

Route::prefix('tfa8')->name('tfa8.')->group(function () {
    Route::get('/', [Tfa8PageController::class, 'index'])->name('home');
    Route::get('/about', [Tfa8PageController::class, 'about'])->name('about');

    Route::get('/login', [Tfa8AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [Tfa8AuthController::class, 'login'])->name('login.store');
    Route::get('/register', [Tfa8AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [Tfa8AuthController::class, 'register'])->name('register.store');
    Route::post('/logout', [Tfa8AuthController::class, 'logout'])->name('logout');

    Route::middleware('auth:tfa8')->group(function () {
        Route::resource('customers', Tfa8CustomerController::class);
        Route::resource('users', Tfa8UserController::class);
    });
});

Route::prefix('tsa4')->name('tsa4.')->group(function () {
    Route::get('/', [Tsa4PageController::class, 'index'])->name('home');
    Route::get('/profile', [Tsa4PageController::class, 'profile'])->name('profile');
    Route::get('/about', [Tsa4PageController::class, 'about'])->name('about');
    Route::get('/login', [Tsa4AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [Tsa4AuthController::class, 'login'])->name('login.store');
    Route::get('/register', [Tsa4AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [Tsa4AuthController::class, 'register'])->name('register.store');
    Route::post('/logout', [Tsa4AuthController::class, 'logout'])->name('logout');

    Route::middleware('auth:tsa4')->group(function () {
        Route::resource('tasks', Tsa4TaskController::class)->except(['index', 'show']);
    });

    Route::resource('tasks', Tsa4TaskController::class)->only(['index', 'show']);
});

Route::prefix('final-project')->name('final-project.')->group(function () {
    Route::get('/login', [FinalProjectAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [FinalProjectAuthController::class, 'login'])->name('login.store');
    Route::get('/register', [FinalProjectAuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [FinalProjectAuthController::class, 'register'])->name('register.store');
    Route::post('/logout', [FinalProjectAuthController::class, 'logout'])->name('logout');

    Route::middleware('auth:final_project')->group(function () {
        Route::get('/', [FinalProjectPageController::class, 'index'])->name('home');
        Route::resource('products', FinalProjectProductController::class)->except(['show']);
        Route::resource('customers', FinalProjectCustomerController::class);
        Route::resource('users', FinalProjectUserController::class);
        Route::get('/sales', [FinalProjectSaleController::class, 'index'])->name('sales.index');
        Route::get('/sales/create', [FinalProjectSaleController::class, 'create'])->name('sales.create');
        Route::post('/sales', [FinalProjectSaleController::class, 'store'])->name('sales.store');
    });
});
