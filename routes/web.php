<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\ProductController;
use App\Models\Product;

Route::inertia('/', 'Welcome')->name('home');

Route::middleware(['auth', 'verified'])
    ->group(function () {
        Route::inertia('dashboard', 'Dashboard')->name('dashboard');

        Route::prefix('admin')->name('admin.')->group(function () {
            Route::middleware(['role:Administrador'])
                ->group(function () {
                    Route::resource('users', UserController::class)
                        ->except(['show'])
                        ->names(['users']);
                });


            Route::resource('customers', CustomerController::class)
                ->except(['show'])
                ->names(['customers']);


            Route::resource('products', ProductController::class)
                ->middleware(['can:viewAny,' . Product::class])
                ->names('products');
        });
    });


require __DIR__ . '/settings.php';
