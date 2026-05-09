<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{TrackController, AuthController, AlbumController, AdminController};

// Public
Route::get('/', [TrackController::class, 'index'])->name('home');

// Guest Only
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Authenticated Users Only
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/albums', [AlbumController::class, 'index'])->name('albums.index');
    Route::post('/albums', [AlbumController::class, 'store'])->name('albums.store');
    Route::get('/albums/{album}', [AlbumController::class, 'show'])->name('albums.show');

    Route::post('/tracks', [TrackController::class, 'store'])->name('tracks.store');

    // Album CRUD
    Route::put('/albums/{album}', [AlbumController::class, 'update'])->name('albums.update');
    Route::delete('/albums/{album}', [AlbumController::class, 'destroy'])->name('albums.destroy');

    // Track CRUD
    Route::put('/tracks/{track}', [TrackController::class, 'update'])->name('tracks.update');
    Route::delete('/tracks/{track}', [TrackController::class, 'destroy'])->name('tracks.destroy');
});

// Admin-Only Routes
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    // Management routes
    Route::get('/users', [AdminController::class, 'users'])->name('users');
    Route::get('/albums', [AdminController::class, 'albums'])->name('albums');
    Route::get('/tracks', [AdminController::class, 'tracks'])->name('tracks');

    // Add Admin Album CRUD routes
    Route::post('/albums', [AdminController::class, 'storeAlbum'])->name('albums.store');
    Route::put('/albums/{album}', [AdminController::class, 'updateAlbum'])->name('albums.update');
    Route::delete('/albums/{album}', [AdminController::class, 'destroyAlbum'])->name('albums.destroy');

    // Admin Track CRUD routes
    Route::post('/tracks', [AdminController::class, 'storeTrack'])->name('tracks.store');
    Route::put('/tracks/{track}', [AdminController::class, 'updateTrack'])->name('tracks.update');
    Route::delete('/tracks/{track}', [AdminController::class, 'destroyTrack'])->name('tracks.destroy');

    // Add Admin User CRUD routes
    Route::post('/users', [AdminController::class, 'storeUser'])->name('users.store');
    Route::put('/users/{user}', [AdminController::class, 'updateUser'])->name('users.update');
    Route::delete('/users/{user}', [AdminController::class, 'destroyUser'])->name('users.destroy');
});
