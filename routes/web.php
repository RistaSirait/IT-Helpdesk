<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\GoogleController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\BantuanController;
use App\Http\Controllers\AdminController; // Sesuaikan dengan controller Anda
use App\Exports\LaporanExport;
use Maatwebsite\Excel\Facades\Excel;

Route::get('/', [BantuanController::class, 'create'])->name('bantuan.create');
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
Route::get('/auth/google', [GoogleController::class, 'redirect'])->name('google.login');
Route::get('/auth/google/callback', [GoogleController::class, 'callback']);
Route::post('/kirim-bantuan', [BantuanController::class, 'store'])->name('bantuan.store');
Route::post('/upload-image', [BantuanController::class, 'uploadImage'])->name('image.upload');
Route::post('/upload-image', [BantuanController::class, 'uploadImage'])->name('froala.upload');
Route::get('/admin/dashboard', [BantuanController::class, 'index'])->name('admin.dashboard');
Route::get('/admin/detail/{id}', [BantuanController::class, 'show'])->name('admin.detail');
Route::post('/admin/proses-status/{id}', [BantuanController::class, 'prosesStatus'])->name('admin.proses-status');
Route::post('/admin/update-status/{id}', [BantuanController::class, 'updateStatus'])->name('admin.update-status');
Route::get('/admin/export', [BantuanController::class, 'export'])->name('admin.export');








