<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AppointmentController; 
use App\Http\Controllers\PaymentController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/service', [App\Http\Controllers\ServiceController::class, 'index']);
Route::post('/service', [App\Http\Controllers\ServiceController::class, 'store']);
Route::get('/service/{id}/edit', [App\Http\Controllers\ServiceController::class, 'edit']);
Route::put('/service/{id}', [App\Http\Controllers\ServiceController::class, 'update']);
Route::delete('/service/{id}', [App\Http\Controllers\ServiceController::class, 'destroy']);

Route::get('/appointment', [App\Http\Controllers\AppointmentController::class, 'index'])->name('appointment.index');
Route::post('/appointment', [App\Http\Controllers\AppointmentController::class, 'store'])->name('appointment.store');
Route::get('/appointment/{id}/edit', [App\Http\Controllers\AppointmentController::class, 'edit']);
Route::put('/appointment/{id}', [App\Http\Controllers\AppointmentController::class, 'update']);
Route::delete('/appointment/{id}', [App\Http\Controllers\AppointmentController::class, 'destroy']);


Route::get('/payment', [PaymentController::class, 'index']);
Route::post('/payment/store', [PaymentController::class, 'store']);
Route::get('/payment/edit/{id}', [PaymentController::class, 'edit']);
Route::post('/payment/update/{id}', [PaymentController::class, 'update']);
Route::delete('/payment/{id}', [PaymentController::class, 'destroy']);

require __DIR__.'/auth.php';
