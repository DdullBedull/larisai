<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'LarisAI') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600:wght,600,700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <style>
            @keyframes fade-up {
                from { opacity: 0; transform: translateY(10px); }
                to { opacity: 1; transform: translateY(0); }
            }
            .animate-fade-up { animation: fade-up 0.6s ease-out; }
        </style>
    </head>
    <body class="font-sans antialiased bg-gradient-to-b from-emerald-50/20 via-white to-emerald-50/20 min-h-screen">
        <div class="min-h-screen">
            @include('layouts.navigation')

            <!-- Page Content -->
            <main class="py-8 px-4 sm:px-6 lg:px-8">
                @isset($header)
                    <header class="mb-8">
                        <div class="max-w-7xl mx-auto">
                            <h1 class="text-3xl font-black text-emerald-950 mb-2 animate-fade-up">{{ $header }}</h1>
                            @isset($subheader)
                                <p class="text-emerald-600/70">{{ $subheader }}</p>
                            @endisset
                        </div>
                    </header>
                @endisset

                <div class="max-w-7xl mx-auto">
                    <div class="bg-white/50 backdrop-blur-sm rounded-3xl p-6 lg:p-8 shadow-xl border border-emerald-100 animate-fade-up">
                        {{ $slot }}
                    </div>
                </div>
            </main>
        </div>
    </body>
</html>
