<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', '🎓 StudentSaving')</title>

    <script src="https://cdn.tailwindcss.com"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100 text-gray-900">

    <!-- HEADER (ФІКСОВАНИЙ) -->
    <header class="fixed top-0 left-0 right-0 z-50 bg-white shadow">
        <div class="max-w-5xl mx-auto px-4 py-4 flex justify-between items-center">

            <a href="{{ route('home') }}" class="text-xl font-bold text-blue-600">
                🎓 StudentSaving
            </a>

            <nav class="flex items-center space-x-4">
                <a href="{{ route('home') }}" class="hover:text-blue-600">Головна</a>
                <a href="{{ route('posts.index') }}" class="hover:text-blue-600">Блог</a>
                <a href="{{ route('categories.index') }}" class="hover:text-blue-600">Категорії</a>

                @auth
                    <span class="text-gray-600">Привіт, {{ Auth::user()->name }}</span>
                    <a href="{{ route('dashboard') }}" class="hover:text-blue-600">Мій акаунт</a>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="text-red-600 hover:underline">Вийти</button>
                    </form>
                @endauth

                @guest
                    <a href="{{ route('login') }}" class="hover:text-blue-600">Вхід</a>
                    <a href="{{ route('register') }}" class="hover:text-blue-600">Реєстрація</a>
                @endguest
            </nav>

        </div>
    </header>

    <!-- ⬇️ ВАЖЛИВО: ВІДСТУП ПІД ФІКСОВАНИЙ ХЕДЕР -->
    <main class="pt-28 max-w-5xl mx-auto px-4">
        @yield('content')
    </main>

    <!-- FOOTER -->
    <footer class="mt-16 bg-white shadow-inner">
        <div class="max-w-5xl mx-auto px-4 py-6 text-center text-gray-600 text-sm">
            © {{ date('Y') }} StudentSaving. Всі права захищені.
        </div>
    </footer>

</body>
</html>
