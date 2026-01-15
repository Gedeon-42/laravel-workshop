<?php

use App\Http\Controllers\Api\Auth\AuthController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\ItemController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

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


Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::apiResource('/orders', OrderController::class)->middleware('auth:api');
Route::apiResource('orders.items',ItemController::class)->middleware('auth:api');

Route::put('/orders/{order}/complete', [OrderController::class, 'completeOrderStatus'])->middleware('auth:api');


Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);
Route::get('/user',[AuthController::class,'profile'])->middleware('auth:api');
Route::put('/orders/{id}/update-order-status',[OrderController::class,'updateStatus'])->middleware('auth:api');
