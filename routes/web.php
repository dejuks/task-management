<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\UserController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('login',[UserController::class,'login'])->name('login');
Route::post('login',[UserController::class, 'logincheck']);
Route::middleware('auth')->group(function(){ 
Route::get('logout',[UserController::class, 'logout'])->name('logout');
Route::get('/dashboard',[TaskController::class, 'dashboard'])->name('dashboard');
Route::get('/tasks',[TaskController::class, 'index']);
Route::get('/tasks/create',[TaskController::class, 'create']);
Route::post('/tasks',[TaskController::class, 'store']);
Route::get('/tasks/{id}',[TaskController::class, 'show']);
Route::get('/edit/{id}',[TaskController::class, 'edit']);
Route::put('/update/{id}',[TaskController::class, 'update']);
Route::delete('/destroy/{id}',[TaskController::class, 'destroy']);
});
