<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


//Route::get('/posts', [\App\Http\Controllers\ApiPostController::class, 'index']);
//Route::get('/posts/{post}', [\App\Http\Controllers\ApiPostController::class, 'show']);
//Route::post('/posts', [\App\Http\Controllers\ApiPostController::class, 'store']);
//Route::patch('/posts/{post}', [\App\Http\Controllers\ApiPostController::class, 'update']);
//Route::delete('/posts/{post}', [\App\Http\Controllers\ApiPostController::class, 'destroy']);
