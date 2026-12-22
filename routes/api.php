<?php

use App\Http\Controllers\Api\MetricsController;
use App\Http\Controllers\Api\HealthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\CarController;
use App\Http\Controllers\Api\AuctionController;
use App\Http\Controllers\Api\BidController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Cars
Route::get('/cars', [CarController::class, 'index']);

// Auctions
Route::get('/auctions', [AuctionController::class, 'index']);
Route::get('/auctions/{id}', [AuctionController::class, 'show']);

// Bids
Route::post('/auctions/{id}/bids', [BidController::class, 'store']);

// Health Check
Route::get('/health', [HealthController::class, 'check']);

// Metrics
Route::get('/metrics', [MetricsController::class, 'index']);