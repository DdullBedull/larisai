<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600:wght,600,700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-emerald-950 antialiased bg-gradient-to-br from-emerald-50 via-white to-emerald-50 min-h-screen">
        <div class="min-h-screen flex flex-col lg:flex-row justify-center items-center px-4 sm:px-6 lg:px-12">
            <!-- Brand Section -->
            <div class="hidden lg:flex flex-col items-center lg:items-start w-full lg:w-1/2 py-12 lg:py-24 text-center lg:text-left">
                <div class="mb-8 flex items-center gap-3">
                    <x-application-logo class="h-12 w-auto" />
                    <span class="text-3xl font-black text-emerald-950 tracking-tight">Laris<span class="text-amber-500">AI</span></span>
                </div>
                <div class="mb-6">
                    <svg class="w-16 h-16 text-amber-400 mb-4 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <circle cx="12" cy="12" r="10" fill="none" stroke="currentColor" stroke-width="2"></circle>
                        <circle cx="12" cy="12" r="3" fill="currentColor"></circle>
                        <path d="M12 2v4m0 12v4M2 12h4m12 0h4M5 5l3 3m9 9l3 3M5 19l3-3m9-9l3-3" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                </div>
                <h1 class="text-4xl font-black text-emerald-950 mb-6 leading-tight">
                    Akses sistem <span class="text-amber-500">yang pintar</span>
                </h1>
                <p class="text-lg text-emerald-900/70 max-w-sm">
                    Dashboard analitik real-time, pengelolaan stok otomatis, dan AI untuk strategi harga & konten.
                </p>
            </div>

            <!-- Form Section -->
            <div class="w-full max-w-md mx-auto bg-white rounded-3xl shadow-2xl border border-emerald-100 overflow-hidden">
                <div class="bg-emerald-900 px-6 py-5 text-center">
                    <a href="{{ route('login') }}">
                        <span class="text-3xl font-black text-white">LarisAI</span>
                    </a>
                </div>
                <div class="px-6 py-8 sm:px-8 sm:py-10">
                    {{ $slot }}
                </div>
            </div>

            <!-- Mobile Brand -->
            <div class="lg:hidden flex flex-col items-center justify-center py-12 text-center">
                <x-application-logo class="h-12 w-auto mb-4" />
                <span class="text-3xl font-black text-emerald-950 mb-4">LarisAI</span>
            </div>
        </div>
    </body>
</html>
