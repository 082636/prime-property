<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PropertyController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicController::class, 'landing'])->name('home');
Route::get('/listings', [PublicController::class, 'listings'])->name('listings');
Route::get('/property/{property}', [PublicController::class, 'propertyDetail'])->name('property.detail');
Route::get('/about', [PublicController::class, 'about'])->name('about');
Route::get('/contact', [PublicController::class, 'contact'])->name('contact');
Route::post('/contact', [PublicController::class, 'contactStore'])->name('contact.store');

Route::prefix('agent')->name('agent.')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    Route::middleware(['auth', 'role:admin,superadmin'])->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/property', [DashboardController::class, 'index'])->name('property.index');

        Route::middleware('role:superadmin')->group(function () {
            Route::get('/property/create', [PropertyController::class, 'create'])->name('property.create');
            Route::post('/property', [PropertyController::class, 'store'])->name('property.store');
            Route::get('/contacts', [ContactController::class, 'index'])->name('contacts.index');
            Route::get('/contacts/{contact}', [ContactController::class, 'show'])->name('contacts.show');
            Route::delete('/contacts/{contact}', [ContactController::class, 'destroy'])->name('contacts.destroy');
            Route::get('/users', [UserController::class, 'index'])->name('users.index');
            Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
            Route::post('/users', [UserController::class, 'store'])->name('users.store');
            Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
            Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
            Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
        });

        Route::get('/property/{property}', [PropertyController::class, 'show'])->name('property.show');

        Route::middleware('role:superadmin')->group(function () {
            Route::get('/property/{property}/edit', [PropertyController::class, 'edit'])->name('property.edit');
            Route::put('/property/{property}', [PropertyController::class, 'update'])->name('property.update');
            Route::delete('/property/{property}', [PropertyController::class, 'destroy'])->name('property.destroy');
            Route::post('/property/{property}/primary-image/{image}', [PropertyController::class, 'setPrimaryImage'])->name('property.primary-image');
        });
    });
});
