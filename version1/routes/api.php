<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\biometric\BioMetricController;


Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
Route::middleware(['guest'])->group(function () {
Route::post('/verify-token', [BioMetricController::class, 'verifyToken']);
});    