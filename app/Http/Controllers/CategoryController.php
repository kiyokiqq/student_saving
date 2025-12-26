<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;

class CategoryController extends Controller
{
    /**
     * Показати всі категорії
     */
    public function index()
    {
        $categories = Category::all();
        return view('categories.index', compact('categories'));
    }

    /**
     * Показати конкретну категорію та її пости
     */
    public function show($slug)
    {
        $category = Category::where('slug', $slug)->firstOrFail();

        $posts = $category->posts()
            ->where('is_published', true)
            ->orderBy('published_at', 'desc')
            ->get();

        return view('category', compact('category', 'posts'));
    }
}
