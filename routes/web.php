<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AlbumController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\FotoController;
use Illuminate\Support\Facades\Route;

// Auth
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/', function () {
    return view('auth.login');
})->name('login');

Route::middleware('auth')->group(function () {
    Route::get('/galleryShow', [AlbumController::class, 'index'])->name('gallery.show');

    // Album
    Route::get('/galleryCreate', [AlbumController::class, 'create'])->name('add.album');
    Route::post('/galleryCreate', [AlbumController::class, 'store'])->name('store.album');

    // Form create album
    Route::get('/albums/create', [AlbumController::class, 'create'])->name('albums.create');

    // Album detail
    Route::get('/albums/{id}', [AlbumController::class, 'show'])->name('albums.show');

    // Simpan album
    Route::post('/albums', [AlbumController::class, 'store'])->name('albums.store');

    // Foto
    Route::get('/photos/create', [FotoController::class, 'create'])->name('photos.create');
    Route::post('/photos', [FotoController::class, 'store'])->name('photos.store');
    Route::get('/photos/{id}', [FotoController::class, 'show'])->name('photos.show');
    Route::post('/photos/{id}/like', [FotoController::class, 'like'])->name('photos.like');
    Route::post('/photos/{id}/comments', [FotoController::class, 'comment'])->name('photos.comment');

    // Admin
    Route::get('/admin/gallery', [AdminController::class, 'index'])->name('admin.gallery');
    Route::delete('/admin/photos/{id}', [AdminController::class, 'destroyPhoto'])->name('admin.photos.destroy');
});
