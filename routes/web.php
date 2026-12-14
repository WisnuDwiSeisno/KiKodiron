<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\BlogController as AdminBlogController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Admin\AnnouncementController as AdminAnnouncementController;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/menu', [MenuController::class, 'index'])->name('menu.index');
Route::get('/menu/{slug}', [MenuController::class, 'category'])->name('menu.category');
Route::get('/menu/{category}/{product}', [MenuController::class, 'show'])->name('menu.show');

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
            
        Route::patch('announcements/{announcement}/toggle', [AdminAnnouncementController::class, 'toggle'])
            ->name('admin.announcements.toggle');

        Route::resource('announcements', AdminAnnouncementController::class)
            ->except('show')
            ->names('admin.announcements');
    });
});
Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blog.show');

Route::patch('products/{product}/toggle', [AdminProductController::class, 'toggle'])
    ->name('admin.products.toggle');

Route::resource('products', AdminProductController::class)
    ->except('show')
    ->names('admin.products');

Route::resource('categories', AdminCategoryController::class)
    ->only(['index', 'store', 'update', 'destroy'])
    ->names('admin.categories');