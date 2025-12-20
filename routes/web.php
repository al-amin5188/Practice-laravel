<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AutheController;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/new', function () {
    return view('new');
});

Route::get('/api', function () {
    return view('product');
});

Route::get('/react', function () {
    return view('react');
});

Route::get('/home',[PageController::class, 'home']);
Route::get('/about',[PageController::class, 'about']);
Route::resource('products', ProductController::class);

//Authentication

Route::get('/register', [AuthController::class, 'showRegisterForm']);
Route::post('/register', [AuthController::class, 'register']);

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::get('/dashboard', [AuthController::class, 'dashboard'])->middleware('auth');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


//Authe Controller 

Route::get('/auth/login', [AutheController::class, 'showLoginForm'])->name('login');
Route::post('/auth/login', [AutheController::class, 'login']);
Route::get('/auth/register', [AutheController::class, 'showRegisterForm']);
Route::post('/auth/register', [AutheController::class, 'register']);
Route::get('/auth/dashboard', [AutheController::class, 'dashboard'])->middleware('auth');
Route::post('/auth/logout', [AutheController::class, 'logout']);

//Practice Routing 

Route::get('/basic', function(){
    return 'Basic Route';
});

Route::get('/rwv', function(){
    return view('test.rwv-file');
});