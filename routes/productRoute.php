<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

Route::get('get', [ProductController::class,"get"]);
Route::get('getAll', [ProductController::class,"getAll"]);
Route::post('create', [ProductController::class,"create"]);
Route::put('update', [ProductController::class,"update"]);
Route::delete('delete', [ProductController::class,"delete"]);