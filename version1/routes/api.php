<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\biometric\BioMetricController;

Route::post('/verify-token', [BioMetricController::class, 'verifyToken']);
Route::post('/add-device', [BioMetricController::class, 'addDevice']);
Route::post('/delete-device', [BioMetricController::class, 'deleteDevice']);
Route::post('/update-device', [BioMetricController::class, 'updateDevice']);
Route::post('/punch-data', [BioMetricController::class, 'punchData']);
Route::post('/user-data', [BioMetricController::class, 'userData']);
Route::get('/get-device', [BioMetricController::class, 'getDevice']);


Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
