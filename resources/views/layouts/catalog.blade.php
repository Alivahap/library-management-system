<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Kütüphane') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased text-zinc-900 bg-zinc-50">
        <header class="bg-white border-b border-zinc-200 sticky top-0 z-50">
            <div class="max-w-[90rem] mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
                <a href="{{ route('catalog.index') }}" class="flex items-center gap-3">
                    <x-application-logo class="h-8 w-auto fill-current text-zinc-900" />
                    <span class="font-extrabold text-xl tracking-tight text-zinc-900">Kütüphane</span>
                </a>

                <nav class="flex items-center gap-3">
                    @auth
                        @can('manage-library')
                            <a href="{{ route('dashboard') }}"
                               class="text-sm font-semibold text-zinc-600 hover:text-zinc-900 px-4 py-2 rounded-full hover:bg-zinc-100 transition-colors">
                                Yönetim Paneli
                            </a>
                        @endcan
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit"
                                    class="text-sm font-semibold text-zinc-600 hover:text-zinc-900 px-4 py-2 rounded-full hover:bg-zinc-100 transition-colors">
                                Çıkış
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}"
                           class="text-sm font-semibold bg-zinc-900 text-white px-5 py-2 rounded-full hover:bg-zinc-700 transition-colors">
                            Giriş Yap
                        </a>
                    @endauth
                </nav>
            </div>
        </header>

        <main>
            {{ $slot }}
        </main>
    </body>
</html>
