<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\LendingController;
use App\Http\Controllers\UserController;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::post('/login', [AuthController::class, 'login'])->name('login');

Route::middleware('auth')->group(function () {
    Route::match(['get', 'post'], '/logout', [AuthController::class, 'logout'])->name('logout');

    Route::prefix('admin')->name('admin.')->middleware('role:admin')->group(function () {
        Route::get('/', function () {
            return view('admin.dashboard');
        });

        Route::resource('categories', CategoryController::class);

        Route::get('items/lending', [ItemController::class, 'lending'])->name('items.lending');
        Route::get('items/export', [ItemController::class, 'export'])->name('items.export');
        Route::resource('items', ItemController::class);

        Route::get('users/operator', [UserController::class, 'operator'])->name('users.operator');
        Route::get('users/export', [UserController::class, 'export'])->name('users.export');
        Route::resource('users', UserController::class);
        Route::post('users/{user}/reset', [UserController::class, 'resetPassword'])->name('users.reset');

        Route::get('items/edit/{id}', [ItemController::class, 'edit']);
        Route::get('users/edit/{id}', [UserController::class, 'edit']);
        Route::get('categories/edit/{category}', [CategoryController::class, 'edit']);
    });

    Route::prefix('operator')->name('operator.')->middleware('role:operator')->group(function () {
        Route::get('/', function () {
            return view('operator.dashboard');
        });

        Route::get('items', [ItemController::class, 'operatorIndex'])->name('items.index');

        Route::get('lendings/export', [LendingController::class, 'export'])->name('lendings.export');
        Route::resource('lendings', LendingController::class)->only(['index', 'create', 'store', 'destroy']);
        Route::post('lendings/{lending}/returned', [LendingController::class, 'returned'])->name('lendings.returned');

        Route::get('users/edit', [UserController::class, 'operatorEdit'])->name('users.edit');
        Route::put('users', [UserController::class, 'operatorUpdate'])->name('users.update');
    });
});
