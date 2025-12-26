@extends('layouts.app') 

@section('title', $category->name)

@section('content')
<h1 class="text-3xl font-bold mb-6">Категорія: {{ $category->name }}</h1>
<p class="text-gray-700 mb-6">{{ $category->description }}</p>

@if($posts->isEmpty())
    <p>Статей ще немає в цій категорії.</p>
@else
    <ul class="space-y-4">
        @foreach($posts as $post)
            <li class="bg-white p-4 rounded shadow hover:shadow-md transition">
                <a href="{{ route('posts.show', $post->slug) }}" 
                   class="text-xl font-semibold text-blue-600 hover:underline">
                    {{ $post->title }}
                </a>
                <p class="text-gray-700 mt-2">{{ $post->excerpt }}</p>
                <p class="text-sm text-gray-500 mt-1">
                    Опубліковано: {{ $post->published_at->format('d.m.Y') }}
                </p>
            </li>
        @endforeach
    </ul>
@endif

<div class="mt-6 flex space-x-4">
    <a href="{{ route('posts.index') }}" 
       class="text-blue-600 hover:underline">
        ← Повернутися до блогу
    </a>
    <a href="{{ route('categories.index') }}" 
       class="text-blue-600 hover:underline">
        ← Повернутися до категорій
    </a>
</div>
@endsection
