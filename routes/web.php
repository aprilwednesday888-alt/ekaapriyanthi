<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CommentController;

Route::get('/', function () {
    return view('welcome');
});

// Route untuk Komentar (Backend API)
Route::get('/api/comments', [CommentController::class, 'index']);
Route::post('/api/comments', [CommentController::class, 'store']);
Route::delete('/api/comments/{id}', [CommentController::class, 'destroy']);

use App\Http\Controllers\AdminController;

// Route Halaman Admin
Route::get('/admin/login', [AdminController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AdminController::class, 'login']);
Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
Route::delete('/admin/comments/{id}', [AdminController::class, 'destroyComment']);
Route::post('/admin/logout', [AdminController::class, 'logout'])->name('admin.logout');

// Halaman Utama (Beranda)
Route::get('/', function () {
    return view('welcome');
});

// Halaman Statistika
Route::get('/statistika', function () {
    return view('statistika');
});