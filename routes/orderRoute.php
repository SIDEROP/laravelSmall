<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OrderController;

Route::get('get', [OrderController::class,"get"]);
Route::get('getAll', [OrderController::class,"getAll"]);
Route::post('create', [OrderController::class,"create"]);
Route::put('update', [OrderController::class,"update"]);
Route::delete('delete', [OrderController::class,"delete"]);