<?php 
//routes//api.php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\PostController;
use App\Http\Controllers\Api\UserController;
use Illuminate\Support\Facades\Route;

//-- public - no token needed --------------------
Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);

//-- protected - valid Sanctum token required
Route::middleware('auth:sanctum')->group(function(){
    
    //Auth
    Route::get('/user',         [AuthController::class, 'me']);
    Route::post('/logout',      [AuthController::class, 'logout']);
    Route::post('/logout-all',  [AuthController::class, 'logoutAll']);

    //Posts
    Route::get('/posts',            [PostController::class, 'index']);
    Route::post('/posts',           [PostController::class, 'store']);
    Route::get('/posts/{post}',     [PostController::class, 'show']);
    Route::patch('/posts/{post}',   [PostController::class, 'update']);
    Route::delete('/posts/{post}',  [PostController::class, 'destroy']);

    //Users
    Route::get('/users/{username}', [UserController::class, 'show']);

});