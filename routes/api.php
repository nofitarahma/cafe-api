<?php

use App\Http\Controllers\MenuController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::apiResource('menu', MenuController::class)->except(['update']);
    Route::put('menu/{menu}', [MenuController::class, 'replace']);
    Route::patch('menu/{menu}', [MenuController::class, 'update']);
});
