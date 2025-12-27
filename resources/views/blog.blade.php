@extends('layouts.app')

@section('title', 'Блог – Економія для студентів')

@section('content')
<div class="max-w-5xl mx-auto bg-white p-6 rounded shadow overflow-x-hidden">
    <h1 class="text-3xl font-bold mb-6">Блог: поради для студентів</h1>

    @if($posts->isEmpty())
        <p>Статей ще немає.</p>
    @else
        <ul class="space-y-4">
            @foreach($posts as $post)
                <li class="bg-gray-50 p-4 rounded shadow hover:shadow-md transition">
                    <a href="{{ route('posts.show', $post->slug) }}" class="text-xl font-semibold text-blue-600 hover:underline">
                        {{ $post->title }}
                    </a>
                    <p class="text-gray-700 mt-2">{{ $post->excerpt }}</p>
                    <p class="text-sm text-gray-500 mt-1">
                        Опубліковано: {{ $post->published_at->format('d.m.Y') }} | Категорія: 
                        <a href="{{ route('categories.show', $post->category->slug) }}" class="text-blue-500 hover:underline">
                            {{ $post->category->name }}
                        </a>
                    </p>
                </li>
            @endforeach
        </ul>
    @endif
</div>
@endsection
