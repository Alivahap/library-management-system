<nav class="bg-white/80 backdrop-blur-md border-b border-zinc-200 sticky top-0 z-30">
    <div class="px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            
            <!-- Sol Kısım: Açma/Kapama Butonları -->
            <div class="flex items-center">
                <!-- Masaüstü Toggle -->
                <button @click="sidebarOpen = !sidebarOpen" class="hidden lg:inline-flex p-2 -ml-2 rounded-md text-zinc-500 hover:bg-zinc-100 hover:text-zinc-900 focus:outline-none transition-colors">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                    </svg>
                </button>
                
                <!-- Mobil Toggle -->
                <button @click="mobileOpen = true" class="lg:hidden p-2 -ml-2 rounded-md text-zinc-500 hover:bg-zinc-100 hover:text-zinc-900 focus:outline-none transition-colors">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                    </svg>
                </button>

                <!-- Mobil İçin Başlık (Menü Kapalıyken Görünür) -->
                <div class="lg:hidden ml-3 font-bold text-zinc-900">
                    AdminPanel
                </div>
            </div>

            <!-- Sağ Kısım: Kullanıcı Menüsü -->
            <div class="flex items-center">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 border border-zinc-200 rounded-lg text-sm font-semibold text-zinc-700 bg-white hover:bg-zinc-50 hover:border-zinc-300 transition-all focus:outline-none shadow-sm">
                            <div class="h-6 w-6 rounded-full bg-zinc-900 flex items-center justify-center text-white text-xs mr-2">
                                {{ substr(Auth::user()->name, 0, 1) }}
                            </div>
                            <div>{{ Auth::user()->name }}</div>

                            
                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4 text-zinc-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')" class="font-medium text-zinc-600">
                            {{ __('Ayarlar') }}
                        </x-dropdown-link>

                        <!-- Authentication -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();" class="text-rose-600 font-bold">
                                {{ __('Çıkış Yap') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

        </div>
    </div>
</nav>