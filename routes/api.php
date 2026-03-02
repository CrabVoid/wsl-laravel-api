<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/test', function () {
    return ['name' => 'Ralfs'];
});

use App\Http\Controllers\Api\BookController;

Route::apiResource('books', BookController::class);