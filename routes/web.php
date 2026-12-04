<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GuestController;
use App\Http\Controllers\AdminController;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/', [GuestController::class, 'index'])->name('index');

Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('dashboard');

Route::get('/admin/create', [AdminController::class, 'create'])->name('create');

Route::post('/admin/store', [AdminController::class, 'store'])->name('admin.store');
