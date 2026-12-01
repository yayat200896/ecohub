<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\CartNotifController;
use App\Http\Controllers\PenawaranController;

// Halaman Utama
Route::get('/', fn() => view('home'));
Route::get('/home', fn() => view('home'));
Route::get('/tokopedia', fn() => view('tokopedia'));
Route::get('/mbizmarket', fn() => view('mbizmarket'));
Route::get('/marketplace', fn() => view('marketplace'));
Route::get('/dropshipping', fn() => view('dropshipping'));
Route::get('/subscription', fn() => view('subscription'));
Route::get('/cart', fn() => view('cart'));
Route::get('/checkout', fn() => view('checkout'));
Route::get('/checkout/{toko}', fn($toko) => view('checkout'));
Route::get('/pesanan-saya', fn() => view('pesanan-saya'));
Route::get('/admin-login', fn() => view('admin-login'));
Route::get('/admin-dashboard', fn() => view('admin-dashboard'));

// API EcoHub - Nyambung ke Database
Route::post('/api/checkout', [OrderController::class, 'store']);
Route::get('/api/orders', [OrderController::class, 'index']);

Route::post('/api/penawaran', [PenawaranController::class, 'store']);
Route::get('/api/penawarans', [PenawaranController::class, 'index']);

Route::post('/api/cart-notif', [CartNotifController::class, 'store']);
Route::get('/api/cart-notifs', [CartNotifController::class, 'index']);