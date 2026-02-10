<?php

use Illuminate\Support\Facades\Route;
use App\Models\Post;
use App\Services\ApiService;

Route::get('/', function () {
    return view('spa');
});

// Authentication Routes
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::get('/register', function () {
    return view('auth.register');
})->name('register');

// Protected Routes
Route::middleware(['api.token'])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
    
    Route::get('/posts/create', function () {
        return view('posts.create');
    })->name('posts.create');
    
    Route::get('/posts/{post}/edit', function ($post) {
        return view('posts.edit', ['post' => $post]);
    })->name('posts.edit');
});

Route::post('/logout', function () {
    \App\Services\ApiService::clearToken();
    session()->invalidate();
    session()->regenerateToken();
    return redirect()->route('login');
})->name('logout');

Route::get('password/reset', function () {
    return "password reset page";
})->name('password.request');
