<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\BlogController as AdminBlogController;
use App\Http\Controllers\BlogController;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/menu', [MenuController::class, 'index']);
Route::get('/menu/{slug}', [MenuController::class, 'category']);
Route::get('/menu/{category}/{product}', [MenuController::class, 'show']);

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
});

// ===== Area admin (wajib login) =====
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::prefix('admin')->group(function () {
        Route::get('/', fn() => view('admin.dashboard'))->name('admin.dashboard');

        Route::get('blogs/{blog}/preview', [AdminBlogController::class, 'preview'])
            ->name('admin.blogs.preview');

        Route::resource('blogs', AdminBlogController::class)
            ->except('show')
            ->names('admin.blogs');
    });
});
Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blog.show');