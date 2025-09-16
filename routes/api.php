<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ShipmentController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ApprovalController;
use App\Http\Controllers\TicketResponseController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\AccountController;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::apiResource('users', UserController::class);
Route::apiResource('orders', OrderController::class);
Route::apiResource('products', ProductController::class);
Route::apiResource('carts', CartController::class);
Route::apiResource('payments', PaymentController::class);
Route::apiResource('shipments', ShipmentController::class);
Route::apiResource('tickets', TicketController::class);
Route::apiResource('notifications', NotificationController::class);
Route::apiResource('approvals', ApprovalController::class);
Route::apiResource('ticket-responses', TicketResponseController::class);


Route::middleware('auth:sanctum')->post('/company-request', [OrderController::class, 'storeCompanyRequest']);

Route::middleware('auth:sanctum')->group(function() {
    Route::post('/cart/items',       [CartController::class, 'addItems']);
    Route::get('/cart',              [CartController::class, 'index']);
    Route::post('/cart/checkout',    [CartController::class, 'checkout']);
    Route::patch  ('/cart/items/{id}', [CartController::class, 'updateItem']);
    Route::delete ('/cart/items/{id}', [CartController::class, 'removeItem']);

});

Route::middleware('auth:sanctum')->prefix('account')->group(function () {
    Route::get('/',                [AccountController::class, 'show']);
    Route::patch('/profile',       [AccountController::class, 'updateProfile']);
    Route::patch('/settings',      [AccountController::class, 'updateSettings']);
    Route::post('/change-password',[AccountController::class, 'changePassword']);
});
