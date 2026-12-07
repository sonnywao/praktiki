<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TextController;
use App\Http\Middleware\RoleMiddleware;
use Illuminate\Support\Facades\Route;

// ---- Открытые разделы: главная и категории (доступны всем) ----
Route::get('/', [TextController::class, 'index'])->name('home');
Route::get('/category/{category}', [TextController::class, 'category'])->name('category');

// ---- Регистрация и вход (только для гостей) ----
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// ---- Журналист (журналист и администратор) ----
Route::middleware(['auth', RoleMiddleware::class . ':journalist,admin'])
    ->prefix('journalist')
    ->group(function () {
        Route::get('/', [TextController::class, 'create'])->name('journalist');
        Route::post('/', [TextController::class, 'store'])->name('journalist.store');
        Route::get('/{text}/edit', [TextController::class, 'edit'])->name('journalist.edit');
        Route::put('/{text}', [TextController::class, 'update'])->name('journalist.update');
    });

// ---- Админка (только администратор) ----
Route::middleware(['auth', RoleMiddleware::class . ':admin'])
    ->prefix('admin')
    ->group(function () {
        Route::get('/', [AdminController::class, 'index'])->name('admin');
        Route::delete('/texts/{text}', [AdminController::class, 'destroy'])->name('admin.texts.destroy');
        Route::patch('/texts/{text}/block', [AdminController::class, 'toggleBlock'])->name('admin.texts.block');
        Route::patch('/users/{user}/role', [AdminController::class, 'updateRole'])->name('admin.users.role');
    });
