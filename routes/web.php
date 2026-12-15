<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GuestController;
use App\Http\Controllers\AdminController;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/', [GuestController::class, 'index'])->name('index');

Route::get('/calendar/{practicalTraining}', [GuestController::class, 'calendar'])->name('calendar');

Route::get('/create/{practicalTraining}', [GuestController::class, 'create'])->name('create');

Route::post('/store/{practicalTraining}', [GuestController::class, 'store'])->name('store');

Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');

Route::get('/admin/create', [AdminController::class, 'create'])->name('admin.create');

Route::post('/admin/store', [AdminController::class, 'store'])->name('admin.store');

Route::delete('/admin/practicalTraining/{practicalTraining}/delete', [AdminController::class, 'practicalTrainingDestroy'])->name('admin.practicalTrainingDestroy');

Route::get('/admin/edit/{practicalTraining}', [AdminController::class, 'edit'])->name('admin.edit');

Route::put('/admin/update/{practicalTraining}', [AdminController::class, 'update'])->name('admin.update');

Route::get('/admin/cancel/{practicalTraining}', [AdminController::class, 'cancel'])->name('admin.cancel');

Route::delete('/admin/participant/delete', [AdminController::class, 'participantDestroy'])->name('admin.participantDestroy');

Route::get('/admin/allCalendar', [AdminController::class, 'allCalendar'])->name('admin.allCalendar');

Route::get('/admin/calendar/{practicalTraining}', [AdminController::class, 'calendar'])->name('admin.calendar');

Route::get('/admin/index', [AdminController::class, 'index'])->name('admin.index');
