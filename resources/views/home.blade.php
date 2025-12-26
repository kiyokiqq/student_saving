@extends('layouts.app')

@section('title', 'Економія для студентів')

@section('content')
<h1 class="text-3xl font-bold mb-4">Як студенту економити гроші без стресу</h1>

<p class="text-gray-700 mb-6">
    Простий блог з порадами для студентів: їжа, оренда, транспорт, навчання.
</p>

<h2 class="text-2xl font-semibold mt-6 mb-4">Останні статті</h2>

<ul class="space-y-3">
    @forelse($posts as $post)
        <li>
            <a href="{{ route('posts.show', $post->slug) }}" class="text-blue-600 hover:underline">
                {{ $post->title }}
            </a>
            <span class="text-gray-500 text-sm">
                ({{ $post->published_at->format('d.m.Y') }})
            </span>
        </li>
    @empty
        <li>Статей ще немає.</li>
    @endforelse
</ul>
@endsection
