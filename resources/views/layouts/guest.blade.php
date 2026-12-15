<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Acceder') }}</title>
        <link rel="icon" href="/favicon.ico?v=4" sizes="any">
        <link rel="icon" href="/favicon.svg?v=4" type="image/svg+xml">
        <link rel="apple-touch-icon" href="/apple-touch-icon.png?v=4">
        <link rel="manifest" href="/site.webmanifest?v=4">
        <meta name="theme-color" content="#8b82f6">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased text-gray-900">
        <div class="flex flex-col items-center min-h-screen pt-6 bg-gray-100 sm:justify-center sm:pt-0">
            <div>
                    <h1 class="text-4xl font-bold text-[#8b82f6]">QuantumCars Rent</h1>
            </div>

            <div class="w-full px-6 py-4 mt-6 overflow-hidden bg-white shadow-md sm:max-w-md sm:rounded-lg">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
