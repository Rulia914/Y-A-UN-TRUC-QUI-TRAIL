<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use \App\Models\Post;


class PostsController extends Controller
{
    public function index(): View
{
    $posts = Post::with('category')->latest()->get();

    return view('posts.index', ['posts' => $posts]);
}
}
