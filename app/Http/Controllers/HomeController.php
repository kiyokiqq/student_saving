<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;

class HomeController extends Controller
{
    // Метод головної сторінки
    public function index()
    {
        // Беремо останні 5 опублікованих статей
        $posts = Post::where('is_published', true)
                     ->orderBy('published_at', 'desc')
                     ->take(5)
                     ->get();

        // Повертаємо view home.blade.php і передаємо статті
        return view('home', compact('posts'));
    }
}
