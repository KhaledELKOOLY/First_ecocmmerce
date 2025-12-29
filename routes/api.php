<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CartController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\Api\Auth\AuthController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');



Route::get('/categories', [CategoryController::class,'index']);
Route::get('/categories/{id}', [ProductController::class,'show']);
Route::put('/categories/{id}', [CategoryController::class,'update']);
Route::delete('/categories/{id}', [CategoryController::class,'delete']);
Route::post('/categories', [CategoryController::class,'addnew']);




Route::get('/products', [ProductController::class,'index']);
Route::get('/products/{id}', [ProductController::class,'show']);
Route::put('/products/{id}', [ProductController::class,'update']);
Route::delete('/products/{id}', [ProductController::class,'delete']);
Route::post('/products', [ProductController::class,'addnew']);




Route::get('/cart', [CartController::class,'index']);
Route::post('/cartadd', [CartController::class,'add']);





Route::post('/login',[AuthController::class,'login']);
Route::post('/register', [AuthController::class, 'register']);


Route::middleware('auth:sanctum')->post('logout', [AuthController::class,'logout']);
Route::middleware('auth:sanctum')->post('delete-account', [AuthController::class,'deleteAccount']);