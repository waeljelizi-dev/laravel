<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Auth\ProfileController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\HomeController;

//a simple closure route (good for quick testing)
//Route::get('/',fn() => view('home'))->name('home');
Route::get('/', [HomeController::class, 'index'])->name('home');


//resource routes - one line of code to create all the 7 CRUD routes
Route::resource('posts', PostController::class);

// Admin routes
Route::prefix('admin')
     ->name('admin.')
     ->middleware(['auth', 'admin'])
     ->group(function () {

         Route::get('/', [DashboardController::class, 'index'])
              ->name('dashboard');

     });

//Route::resource('dashboard', DashboardController::class);
Route::middleware('auth')->get('/dashboard', fn() => view('dashboard'))->name('dashboard');

Route::middleware('auth')->group(function() {
     Route::get("/profile/edit", [ProfileController::class, 'edit'])
          ->name('profile.edit');
    
     Route::patch('/profile', [ProfileController::class, 'update'])
          ->name('profile.update');
    
     Route::delete('/profile', [ProfileController::class, 'destroy'])
          ->name('profile.destroy');
     
          Route::get('/users/{username}', [ProfileController::class, 'show'])
          ->name('profile.show');
          
     Route::patch('/profile/password', [ProfileController::class, 'updatePassword'])
          ->name('profile.password');
});

Route::middleware('auth')->group(function () {
    Route::post('/posts', [PostController::class, 'store'])
         ->name('posts.store');
    Route::get('/posts/{post}/edit', [PostController::class, 'edit'])
         ->name('posts.edit');
    Route::patch('/posts/{post}', [PostController::class, 'update'])
         ->name('posts.update');
    Route::delete('/posts/{post}', [PostController::class, 'destroy'])
         ->name('posts.destroy');
});

// Comments — auth required
Route::middleware('auth')->group(function () {
    Route::post('/posts/{post}/comments', [CommentController::class, 'store'])
         ->name('comments.store');

    Route::delete('/comments/{comment}', [CommentController::class, 'destroy'])
         ->name('comments.destroy');
});

//Named routes - you can give a name to a route to use that name in your code instead of the URL
Route::get('/about', function(){
    return view('about');
})->name('about');

Route::get('/preview/welcome-email', function(){
     $user = \App\Models\User::where('email', 'neowael2008@gmail.com')->first();
     return new \App\Mail\WelcomeMail($user);
})->middleware('auth');