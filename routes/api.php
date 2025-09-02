<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\NationalIdController;

Route::apiResource('national-ids', NationalIdController::class);
Route::post('national-ids/search', [NationalIdController::class, 'search']);

