<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/user-management', [UserManagementController::class, 'index']);
Route::get('/create-user', [UserManagementController::class, 'create']);
Route::post('/store-user', [UserManagementController::class, 'store']);
Route::post('/update-user/{id}', [UserManagementController::class, 'update']);
Route::get('/delete-user/{id}', [UserManagementController::class, 'delete']);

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

require __DIR__.'/auth.php';
