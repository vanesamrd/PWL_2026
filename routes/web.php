<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WelcomeController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\PhotoController;
use Illuminate\Contracts\View\Factory;
use Illuminate\View\View;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\SalesController;

Route::get(uri: '/hello', action: [WelcomeController::class, 'hello']);

Route::get('/world', function (): string {
    return 'World';
});

Route::get(uri: '/', action: [HomeController::class, 'index']);
Route::get(uri: '/about', action: [AboutController::class, 'about']);
Route::get(uri: '/articles/{id}', action: [ArticleController::class, 'articles']);

// ✅ ROUTE SPESIFIK DITULIS DULUAN (PALING ATAS)
Route::get(uri: '/user/sales', action: [SalesController::class, 'index']); // PINDAHKAN KE SINI

Route::get('/posts/{post}/comments/{comment}', function ($postId, $commentId): string {
    return 'Pos ke-' . $postId . ' Komentar ke-' . $commentId;
});

Route::resource(name : 'photos', controller: PhotoController::class);

Route::resource('photos', PhotoController::class)->only(['index', 'show']);
Route::resource('photos', PhotoController::class)->except(['create', 'store', 'update', 'destroy']);

Route::get(uri: '/greeting', action: [WelcomeController::class, 'greeting']);

Route::prefix('category')->group(function () {
    Route::get('/food', [ProductController::class, 'food']);
    Route::get('/beauty', [ProductController::class, 'beauty']);
    Route::get('/homeCare', [ProductController::class, 'homeCare']);
    Route::get('/baby', [ProductController::class, 'baby']);
});

// ✅ ROUTE DENGAN 2 PARAMETER (URUTAN KEDUA)
Route::get(uri: '/user/{id}/name/{name}', action: [UserController::class, 'profile']);

// ✅ ROUTE DENGAN 1 PARAMETER (PALING BAWAH)
Route::get('/user/{name}', function ($name='John'): string {
    return 'Nama Saya ' . $name;
});

Route::get('/about', function () {
   return ('244107020129 | Vanesa Mardiana') ;
});


