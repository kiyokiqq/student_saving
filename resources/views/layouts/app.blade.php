<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Економія для студентів')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Прості поради для студентів: економія на їжі, житлі, транспорті та навчанні без стресу.">
    <meta name="author" content="StudentSaving">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 text-gray-900">

    <!-- Header -->
    <header class="bg-white shadow">
        <div class="max-w-5xl mx-auto px-4 py-4 flex justify-between items-center">
            <a href="/" class="text-xl font-bold text-blue-600 flex items-center">
                🎓 StudentSaving
            </a>

            <nav class="flex space-x-6 items-center">
                <a href="/" 
                   class="{{ request()->routeIs('home') ? 'text-blue-600 font-semibold' : 'hover:text-blue-500' }}">
                    Головна
                </a>

                <a href="{{ route('posts.index') }}" 
                   class="{{ request()->routeIs('posts.*') ? 'text-blue-600 font-semibold' : 'hover:text-blue-500' }}">
                    Блог
                </a>

                <a href="{{ route('categories.index') }}" 
                   class="{{ request()->routeIs('categories.*') ? 'text-blue-600 font-semibold' : 'hover:text-blue-500' }}">
                    Категорії
                </a>

                <a href="/about" class="{{ request()->is('about') ? 'text-blue-600 font-semibold' : 'hover:text-blue-500' }}">
                    Про нас
                </a>

                <a href="/contact" class="{{ request()->is('contact') ? 'text-blue-600 font-semibold' : 'hover:text-blue-500' }}">
                    Контакти
                </a>
            </nav>
        </div>
    </header>

    <!-- Main Content -->
    <main class="max-w-5xl mx-auto px-4 py-6">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-white mt-12 shadow-inner">
        <div class="max-w-5xl mx-auto px-4 py-6 text-center text-gray-600 text-sm">
            &copy; {{ date('Y') }} StudentSaving. Всі права захищені.
        </div>
    </footer>

</body>
</html>
