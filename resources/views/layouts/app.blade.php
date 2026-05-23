<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        
        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    </head>
    
    <!-- x-data ile sidebar durumlarını global olarak body'de tutuyoruz -->
    <body class="font-sans antialiased text-zinc-900 bg-zinc-50" x-data="{ sidebarOpen: true, mobileOpen: false }">
        <div class="min-h-screen flex">
            
            <!-- 1. YAN MENÜ (Sidebar - Yeni Dosya) -->
            @include('layouts.sidebar')

            <!-- 2. ANA İÇERİK ALANI -->
            <!-- sidebarOpen true ise soldan 72 birim boşluk bırakır, false ise 0 -->
            <div class="flex-1 flex flex-col transition-all duration-300 ease-in-out min-w-0" :class="sidebarOpen ? 'lg:pl-72' : 'lg:pl-0'">
                
                <!-- 3. ÜST BAR (Navbar - Açma/Kapama butonu burada) -->
                @include('layouts.navigation')

                <!-- Page Heading -->
                @isset($header)
                    <header class="bg-white border-b border-zinc-200">
                        <div class="py-6 px-4 sm:px-6 lg:px-8">
                            {{ $header }}
                        </div>
                    </header>
                @endisset

                <!-- Page Content -->
                <main class="flex-1 p-4 sm:p-6 lg:p-8">
                    {{ $slot }}
                </main>
                
            </div>
        </div>

        {{-- Flash: yalnızca gerçek yüklemede göster (geri tuşu / bfcache'te tekrarlanmasın) --}}
        @if ($errors->any() || session('success') || session('error'))
            <script>
                (function () {
                    const flash = {
                        success: @json(session('success')),
                        error: @json(session('error')),
                        validationErrors: @json($errors->any() ? $errors->all() : []),
                    };

                    function showFlash() {
                        if (flash.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Başarılı!',
                                text: flash.success,
                                timer: 3000,
                                showConfirmButton: false,
                            });
                        } else if (flash.error) {
                            Swal.fire({
                                icon: 'error',
                                title: 'Hata!',
                                text: flash.error,
                                confirmButtonText: 'Tamam',
                                confirmButtonColor: '#18181b',
                            });
                        } else if (flash.validationErrors.length) {
                            Swal.fire({
                                icon: 'error',
                                title: 'Hata Oluştu!',
                                text: flash.validationErrors.join('\n'),
                                confirmButtonText: 'Tamam',
                                confirmButtonColor: '#18181b',
                            });
                        }
                    }

                    window.addEventListener('pageshow', function (event) {
                        if (event.persisted) {
                            return;
                        }
                        showFlash();
                    });
                })();
            </script>
        @endif

        @stack('scripts')
    </body>
</html>