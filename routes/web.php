<?php

use App\Models\Blog;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $data = "testing 123";
    $blogs = Blog::get();

    return view('welcome', compact('data', 'blogs'));
});

Route::get('/blog', function () {
    return view('blog');
});
