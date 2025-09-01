<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Zaw Min Mobile</title>

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">

    <!-- Styles -->
    <link rel="stylesheet" href="{{ mix('css/app.css') }}">
</head>

<body class="antialiased bg-gray-100 dark:bg-gray-900 font-sans">
    <div class="flex flex-col min-h-screen justify-center items-center">

        <!-- Navbar -->
        @if (Route::has('login'))
        <div class="absolute top-4 right-6">
            @auth
            <a href="{{ url('/dashboard') }}" class="text-sm text-gray-700 dark:text-gray-300 hover:underline">
                Dashboard
            </a>
            @else
            <a href="{{ route('login') }}" class="text-sm text-gray-700 dark:text-gray-300 hover:underline">
                Log in
            </a>
            @if (Route::has('register'))
            <a href="{{ route('register') }}" class="ml-4 text-sm text-gray-700 dark:text-gray-300 hover:underline">
                Register
            </a>
            @endif
            @endauth
        </div>
        @endif

        <!-- Logo / Title -->
        <div class="text-center">
            <h1 class="text-4xl font-bold text-gray-900 dark:text-white">📦 Zaw Min Mobile</h1>
            <p class="mt-2 text-gray-600 dark:text-gray-400">Simple Inventory Management System</p>
        </div>

        <!-- Call to Action -->
        <div class="mt-6">
            @auth
            <a href="{{ url('/dashboard') }}"
                class="px-6 py-2 bg-indigo-600 text-white rounded-lg shadow hover:bg-indigo-700">
                Go to Dashboard
            </a>
            @else
            <a href="{{ route('login') }}"
                class="px-6 py-2 bg-indigo-600 text-white rounded-lg shadow hover:bg-indigo-700">
                Get Started
            </a>
            @endauth
        </div>

        <!-- Footer -->
        <!-- <footer class="absolute bottom-4 text-sm text-gray-500 dark:text-gray-400">
            Laravel v{{ Illuminate\Foundation\Application::VERSION }}
            (PHP v{{ PHP_VERSION }})
        </footer> -->
    </div>

    <!-- Scripts -->
    <script src="{{ mix('js/app.js') }}" defer></script>
</body>

</html>