<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PagesController;
use App\Http\Controllers\PostsController;

Route::get('/', [PagesController::class, 'home'])->name('pages.home');
Route::get('/posts', [PostsController::class, 'index'])->name('posts.index');

