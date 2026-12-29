<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\CustomerController;

Route::inertia('/', 'Welcome')->name('home');

Route::middleware(['auth', 'verified'])
    ->group(function () {
        Route::inertia('dashboard', 'Dashboard')->name('dashboard');

        Route::middleware(['role:Administrador'])
            ->prefix('admin')
            ->name('admin.')
            ->group(function () {
                Route::resource('users', UserController::class)
                    ->except(['show'])
                    ->names(['users']);
            });

        Route::prefix('admin')
            ->name('admin.')
            ->group(function () {
                Route::resource('customers', CustomerController::class)
                    ->except(['show'])
                    ->names(['customers']);
            });
    });


require __DIR__ . '/settings.php';
