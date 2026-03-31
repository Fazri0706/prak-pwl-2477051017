<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserManagementController;

Route::get('/', function () {
    return redirect('/user-management');
});
Route::get('/user-management', [UserManagementController::class, 'index']);
Route::get('/create-user', [UserManagementController::class, 'create']);
Route::post('/store-user', [UserManagementController::class, 'store']);
Route::post('/update-user/{id}', [UserManagementController::class, 'update']);
Route::get('/delete-user/{id}', [UserManagementController::class, 'delete']);