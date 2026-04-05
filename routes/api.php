<?php

use App\Http\Controllers\MenuController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::apiResource('menu', MenuController::class);
});
