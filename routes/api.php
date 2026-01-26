<?php

use App\Http\Controllers\Api\TicketController;
use Illuminate\Support\Facades\Route;

Route::prefix('tickets')->group(function () {
    Route::post('/', [TicketController::class, 'store']);
    Route::get('/statistics', [TicketController::class, 'statistics']);
    Route::get('/', [TicketController::class, 'index']);
    Route::put('/{ticket}/status', [TicketController::class, 'updateStatus']);
    Route::get('/{ticket}', [TicketController::class, 'show']);
});
