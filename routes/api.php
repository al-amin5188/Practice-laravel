<?php

use App\Http\Controllers\AuthApiController;
use App\Http\Controllers\ProductApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::apiResource('users', AuthApiController::class);
Route::apiResource('products', ProductApiController::class);
