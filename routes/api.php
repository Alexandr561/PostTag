<?php

use App\Http\Controllers\PostController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/posts', [\App\Http\Controllers\PostControllerAPI::class, 'index']);
Route::post('/posts', [\App\Http\Controllers\PostControllerAPI::class, 'store']);
Route::get('/posts/{post}', [\App\Http\Controllers\PostControllerAPI::class, 'show']);
Route::put('/posts/{post}', [\App\Http\Controllers\PostControllerAPI::class, 'update']);
Route::patch('/posts/{post}', [\App\Http\Controllers\PostControllerAPI::class, 'update']);
Route::delete('/posts/{post}', [\App\Http\Controllers\PostControllerAPI::class, 'destroy']);



//Route::get('/posts', [\App\Http\Controllers\ApiPostController::class, 'index']);
//Route::get('/posts/{post}', [\App\Http\Controllers\ApiPostController::class, 'show']);
//Route::post('/posts', [\App\Http\Controllers\ApiPostController::class, 'store']);
//Route::patch('/posts/{post}', [\App\Http\Controllers\ApiPostController::class, 'update']);
//Route::delete('/posts/{post}', [\App\Http\Controllers\ApiPostController::class, 'destroy']);
