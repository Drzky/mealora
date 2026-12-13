<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'MEALORA') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-100">
    <main class="min-h-screen flex items-center justify-center p-6">
        <div class="w-full max-w-md">
            <div class="text-center mb-6">
                <h1 class="text-3xl font-bold text-blue-700">MEALORA</h1>
                <p class="text-sm text-gray-500">Food Ordering Platform</p>
            </div>

            <div class="bg-white shadow-xl rounded-2xl p-8">
                {{ $slot }}
            </div>
        </div>
    </main>
</body>
</html>