<?php

use App\Http\Controllers\CarController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ApiTokenController;
use App\Http\Controllers\Auth\RegisterController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/register', [RegisterController::class, 'register']);
Route::post('/tokens/create', [ApiTokenController::class, 'createToken']);

Route::group(['Middleware' => 'auth:sanctum'], function () {

    Route::apiResource('api/cars', CarController::class);

    Route::get('api/user', function (Request $request) {
        return $request->user();
    });

});
