<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Virtual ICU Visits') }} - @yield('title', 'Welcome')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white">
    <div class="min-h-screen flex flex-col items-center justify-center px-4">
        <div class="w-full max-w-md">
            <!-- Logo -->
            <div class="text-center mb-8">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-3">
                    <div class="w-12 h-12 bg-gradient-to-br from-primary-500 to-healthcare-600 rounded-2xl flex items-center justify-center shadow-lg">
                        <i class="fas fa-heartbeat text-white text-xl"></i>
                    </div>
                    <span class="text-2xl font-bold text-gray-800">Virtual ICU</span>
                </a>
            </div>

            <!-- Card -->
            <div class="bg-white rounded-2xl shadow-card border border-gray-100 p-8">
                {{ $slot }}
            </div>

            <!-- Back link -->
            <div class="text-center mt-6">
                <a href="{{ route('home') }}" class="text-sm text-gray-400 hover:text-primary-600 transition-colors">
                    <i class="fas fa-arrow-left mr-1"></i> Back to Home
                </a>
            </div>
        </div>
    </div>
</body>
</html>
