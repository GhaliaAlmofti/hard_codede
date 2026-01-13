<?php


use App\Http\Controllers\EventController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ApplicationController;


Route::prefix('events')->group(function () {
    Route::get('/', [EventController::class, 'index']);
    Route::post('/', [EventController::class, 'store']);
    Route::put('/{id}', [EventController::class, 'update']);
    Route::delete('/{id}', [EventController::class, 'destroy']);
});
Route::post('/enroll', [ApplicationController::class, 'enroll']);
Route::get('/events/{eventId}/requests', [ApplicationController::class, 'getEventRequests']);
Route::put('/applications/{id}/status', [ApplicationController::class, 'updateStatus']);
