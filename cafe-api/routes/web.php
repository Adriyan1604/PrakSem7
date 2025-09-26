<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use Illuminate\Http\Request;

// === Customer Order ===
Route::get('/customerorder', function (Request $request) {
    $menu  = $request->query('menu');
    $price = $request->query('price');
    $image = $request->query('image');
    return view('customerorder', compact('menu', 'price', 'image'));
})->name('order.customer');

Route::get('/qris', fn () => view('qris'))->name('qris');

// === Auth ===
Route::get('/login',    [AuthController::class, 'showLogin'])->name('login');
Route::post('/login',   [AuthController::class, 'login'])->name('login.submit');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register',[AuthController::class, 'register'])->name('register.submit');
Route::post('/logout',  [AuthController::class, 'logout'])->name('logout'); // NEW

// === Dashboards ===
Route::get('/home',  fn () => view('home'))->name('user.dashboard');
Route::get('/admin', fn () => view('admin'))->name('admin.dashboard');

// === Public Pages ===
Route::get('/',    fn () => view('home'));
Route::get('/menu',fn () => view('menu'));
Route::get('/order',fn () => view('order'));