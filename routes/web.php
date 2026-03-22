<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::get('/', fn() => view('app'));
Route::get('/dashboard', fn() => view('app'))->middleware('auth');

Route::post('/auth/login',           [AuthController::class, 'login']);
Route::post('/auth/register',        [AuthController::class, 'register']);
Route::post('/auth/forgot-password', [AuthController::class, 'forgotPassword']);
Route::post('/auth/logout',          [AuthController::class, 'logout'])->middleware('auth');

Route::get('/auth/shopify',          [AuthController::class, 'redirectToShopify']);
Route::get('/auth/shopify/callback', [AuthController::class, 'handleShopifyCallback']);