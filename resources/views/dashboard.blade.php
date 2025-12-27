@extends('layouts.app')  

@section('title', 'Мій акаунт')

@section('content')
<div class="max-w-5xl mx-auto bg-white p-6 rounded shadow">
    <h1 class="text-3xl font-bold mb-6">Мій акаунт</h1>

    @guest
        <p class="mb-4">Ви ще не увійшли. Будь ласка, увійдіть або зареєструйтесь:</p>
        <a href="{{ route('login') }}" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-500 mr-2">Вхід</a>
        <a href="{{ route('register') }}" class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-500">Реєстрація</a>
    @else
        <div class="mb-6 space-y-2">
            <p class="text-lg"><strong>Ім'я:</strong> {{ Auth::user()->name }}</p>
            <p class="text-lg"><strong>Email:</strong> {{ Auth::user()->email }}</p>
            <p class="text-lg"><strong>Дата реєстрації:</strong> {{ Auth::user()->created_at->format('d.m.Y') }}</p>
        </div>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-500">Вийти</button>
        </form>
    @endguest
</div>
@endsection
