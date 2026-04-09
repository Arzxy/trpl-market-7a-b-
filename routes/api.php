<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\AuthController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return response()->json([
        'status' => false,
        'message' => 'Akses Ditolak',
    ], 401);
})->name('login');

Route::post('products', [ProductController::class, 'store'])->middleware(
    'auth:sanctum',
    'ability:product-store'
);

Route::get('products', [ProductController::class, 'index'])->middleware(
    'auth:sanctum',
    'ability:product-list'
);

Route::post('registerUser', [AuthController::class, 'registerUser']);
Route::post('loginUser', [AuthController::class, 'loginUser']);
