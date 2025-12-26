@extends('layouts.app')

@section('title', $post->title)

@section('content')
<article class="bg-white p-6 rounded shadow">
    <h1 class="text-3xl font-bold mb-4">{{ $post->title }}</h1>
    <p class="text-sm text-gray-500 mb-4">
        Опубліковано: {{ $post->published_at->format('d.m.Y') }} | Категорія: 
        <a href="{{ route('categories.show', $post->category->slug) }}" class="text-blue-500 hover:underline">
            {{ $post->category->name }}
        </a>
    </p>
    <div class="prose max-w-full">
        {!! $post->content !!}
    </div>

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
</article>
@endsection
