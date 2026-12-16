<?php

use App\Http\Controllers\UserController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CastController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CategoryNewsController;
use App\Http\Controllers\CollectionController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\MovieController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\TagController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/Admin/dashboard', function () {
    return view('Admin.Dashboard.index');
})->middleware(['auth', 'verified'])->name('dashboard');

// Route::middleware('auth')->group(function () {
//     Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
//     Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
//     Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
// });

Route::middleware('auth')->get('/Admin/profile', function () {
    return view('Admin.profile.index');
})->name('profile');

Route::resource('/Admin/settings', SettingController::class)->names("settings")->middleware('auth');
Route::resource('/Admin/categories', CategoryController::class)->names("categories")->middleware('auth');
Route::resource('/Admin/category_news', CategoryNewsController::class)->names("category_news")->middleware('auth');
Route::resource('/Admin/admins', AdminController::class)->names("admins")->middleware('auth');
Route::resource('/Admin/tags', TagController::class)->names("tags")->middleware('auth');
Route::resource('/Admin/cast', CastController::class)->names("cast")->middleware('auth');
Route::resource('/Admin/movies', MovieController::class)->names('movies')->middleware('auth');
Route::resource('/Admin/news', NewsController::class)->names('news')->middleware('auth');
Route::resource('/Admin/gallery', GalleryController::class)->names('gallery')->middleware('auth');
Route::resource('/Admin/collection', CollectionController::class)->names('collection')->middleware('auth');
Route::middleware('auth')->group(function () {
    Route::resource('/Admin/comments', CommentController::class)->only(['index', 'destroy'])->names('comments');
});
Route::middleware('auth')->group(function () {
    Route::resource('/Admin/users', UserController::class)->only(['index', 'edit', 'update', 'destroy'])->names('users');
});

require __DIR__ . '/auth.php';
