@extends('layouts.app')

@section('title', 'Категорії – StudentSaving')

@section('content')
<h1 class="text-3xl font-bold mb-6">Категорії</h1>

@if($categories->isEmpty())
    <p>Категорій ще немає.</p>
@else
    <ul class="space-y-3">
        @foreach($categories as $category)
            <li>
                <a href="{{ route('categories.show', $category->slug) }}" class="text-blue-600 hover:underline text-lg">
                    {{ $category->name }}
                </a>
            </li>
        @endforeach
    </ul>
@endif
@endsection
