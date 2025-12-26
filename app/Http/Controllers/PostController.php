<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\Category;

class PostController extends Controller
{
    // Список всіх статей
    public function index()
    {
        $posts = Post::where('is_published', true)
                     ->orderBy('published_at', 'desc')
                     ->get();

        return view('blog', compact('posts'));
    }

    // Конкретна стаття
    public function show($slug)
    {
        $post = Post::where('slug', $slug)
                    ->where('is_published', true)
                    ->firstOrFail();

        return view('post', compact('post'));
    }
}
