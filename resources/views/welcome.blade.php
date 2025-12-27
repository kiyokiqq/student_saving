@extends('layouts.app')

@section('title', 'Економія для студентів')

@section('content')
<div class="space-y-8">

    <!-- Привітання та кнопки Вхід/Реєстрація -->
    <div class="bg-white p-6 rounded shadow text-center">
        <h1 class="text-3xl font-bold mb-4">Ласкаво просимо до StudentSaving 🎓</h1>
        <p class="text-gray-700 mb-4">Прості поради для студентів: економія на їжі, житлі, транспорті та навчанні без стресу.</p>
        @guest
            <div class="space-x-4">
                <a href="{{ route('login') }}" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-500">Вхід</a>
                <a href="{{ route('register') }}" class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-500">Реєстрація</a>
            </div>
        @else
            <p class="text-gray-700 mb-2">Привіт, {{ Auth::user()->name }}!</p>
            <a href="{{ route('dashboard') }}" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-500">Перейти в Dashboard</a>
        @endguest
    </div>

    <!-- Останні статті -->
    <section>
        <h2 class="text-2xl font-bold mb-4">Останні статті</h2>
        <ul class="space-y-4">
            @foreach(App\Models\Post::latest()->take(5)->get() as $post)
                <li class="bg-white p-4 rounded shadow hover:shadow-md transition">
                    <a href="{{ route('posts.show', $post->slug) }}" class="text-xl font-semibold text-blue-600 hover:underline">
                        {{ $post->title }}
                    </a>
                    <p class="text-gray-700 mt-1">{{ $post->excerpt }}</p>
                    <p class="text-sm text-gray-500 mt-1">
                        Опубліковано: {{ $post->published_at->format('d.m.Y') }} | Категорія: 
                        <a href="{{ route('categories.show', $post->category->slug) }}" class="text-blue-500 hover:underline">
                            {{ $post->category->name }}
                        </a>
                    </p>
                </li>
            @endforeach
        </ul>
    </section>

    <!-- Категорії -->
    <section>
        <h2 class="text-2xl font-bold mb-4">Категорії</h2>
        <ul class="flex flex-wrap gap-4">
            @foreach(App\Models\Category::all() as $category)
                <li>
                    <a href="{{ route('categories.show', $category->slug) }}" class="px-4 py-2 bg-gray-200 rounded hover:bg-gray-300">
                        {{ $category->name }}
                    </a>
                </li>
            @endforeach
        </ul>
    </section>

</div>
@endsection
