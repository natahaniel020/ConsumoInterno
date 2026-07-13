<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\Employee\SupplyRequestController;
use App\Http\Controllers\Api\Manager\ManagerController;
use App\Http\Controllers\Api\Admin\AdminController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);

     Route::middleware('role:employee')->prefix('employee')->group(function () {

        Route::get('/items', [SupplyRequestController::class, 'items']);
        Route::get('/requests', [SupplyRequestController::class, 'index']);
        Route::get('/requests/{supplyRequest}', [SupplyRequestController::class, 'show']);
        Route::post('/requests', [SupplyRequestController::class, 'store']);
        Route::patch('/requests/{supplyRequest}', [SupplyRequestController::class, 'update']);
        Route::patch('/requests/{supplyRequest}/submit', [SupplyRequestController::class, 'submit']);
        Route::delete('/requests/{supplyRequest}', [SupplyRequestController::class, 'destroy']);
        Route::delete('/requests/{supplyRequest}/items/{itemId}', [SupplyRequestController::class, 'removeItem']);
    });

    Route::middleware('role:manager')->prefix('manager')->group(function () {

        Route::get('/requests', [ManagerController::class, 'index']);
        Route::get('/requests/{supplyRequest}', [ManagerController::class, 'show']);
        Route::patch('/requests/{supplyRequest}/approve', [ManagerController::class, 'approve']);
        Route::patch('/requests/{supplyRequest}/reject', [ManagerController::class, 'reject']);
    });

    Route::middleware('role:admin')->prefix('admin')->group(function () {

        Route::get('/requests', [AdminController::class, 'index']);
        Route::get('/requests/departments', [AdminController::class, 'departments']);
        Route::get('/requests/{supplyRequest}', [AdminController::class, 'show']);
        Route::patch('requests/{supplyRequest}/deliver', [AdminController::class, 'deliver']);
    });

});
