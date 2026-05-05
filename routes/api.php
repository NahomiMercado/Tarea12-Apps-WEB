<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CharacterController;
use App\Http\Controllers\MovieSeriesController;

Route::apiResource('characters', CharacterController::class);
Route::apiResource('movie-series', MovieSeriesController::class);