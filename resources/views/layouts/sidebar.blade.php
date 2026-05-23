<!-- MOBİL İÇİN YAN MENÜ (Off-canvas) -->
<div x-show="mobileOpen" class="relative z-50 lg:hidden" style="display: none;" aria-modal="true">
    <div x-show="mobileOpen" x-transition.opacity class="fixed inset-0 bg-zinc-900/80 backdrop-blur-sm" @click="mobileOpen = false"></div>
    
    <div class="fixed inset-0 flex">
        <div x-show="mobileOpen" 
             x-transition:enter="transition ease-in-out duration-300 transform" 
             x-transition:enter-start="-translate-x-full" 
             x-transition:enter-end="translate-x-0" 
             x-transition:leave="transition ease-in-out duration-300 transform" 
             x-transition:leave-start="translate-x-0" 
             x-transition:leave-end="-translate-x-full" 
             class="relative mr-16 flex w-full max-w-xs flex-1 flex-col bg-white border-r border-zinc-200 pt-5 pb-4">
            
            <!-- Kapatma Butonu -->
            <div class="absolute left-full top-0 flex w-16 justify-center pt-5">
                <button @click="mobileOpen = false" type="button" class="-m-2.5 p-2.5 text-zinc-300 hover:text-white">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <!-- Mobil Logo -->
            <div class="flex h-16 shrink-0 items-center px-6 border-b border-zinc-100 pb-4 mb-2">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
                    <x-application-logo class="h-8 w-auto fill-current text-zinc-900" />
                    <span class="text-zinc-900 font-extrabold text-xl tracking-tight">Admin<span class="text-zinc-400">Panel</span></span>
                </a>
            </div>

            <!-- Mobil Linkler -->
            <div class="mt-2 h-full overflow-y-auto px-4">
                <ul class="space-y-2">
                    <li>
                        <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'bg-zinc-100 text-zinc-900 font-bold' : 'text-zinc-600 hover:text-zinc-900 hover:bg-zinc-50' }} flex gap-x-3 rounded-xl p-3 text-sm transition-all">
                            Dashboard
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.books.index') }}" class="{{ request()->routeIs('admin.books.*') ? 'bg-zinc-100 text-zinc-900 font-bold' : 'text-zinc-600 hover:text-zinc-900 hover:bg-zinc-50' }} flex gap-x-3 rounded-xl p-3 text-sm transition-all">
                            Kitap Yönetimi
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.categories.index') }}" class="{{ request()->routeIs('admin.categories.*') ? 'bg-zinc-100 text-zinc-900 font-bold' : 'text-zinc-600 hover:text-zinc-900 hover:bg-zinc-50' }} flex gap-x-3 rounded-xl p-3 text-sm transition-all">
                            Kategori Yönetimi
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>

<!-- MASAÜSTÜ YAN MENÜ (Açılır/Kapanır Sabit Menü) -->
<div class="hidden lg:fixed lg:inset-y-0 lg:z-40 lg:flex lg:w-72 lg:flex-col transition-transform duration-300 ease-in-out bg-white border-r border-zinc-200 shadow-sm"
     :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'">
    
    <div class="flex grow flex-col gap-y-6 overflow-y-auto px-6 pb-6 pt-8">
        
        <!-- Logo Alanı -->
        <div class="flex h-12 shrink-0 items-center">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
                <x-application-logo class="h-8 w-auto fill-current text-zinc-900" />
                <span class="text-zinc-900 font-extrabold text-2xl tracking-tight">Admin<span class="text-zinc-400">Panel</span></span>
            </a>
        </div>

        <!-- Navigasyon Linkleri -->
        <nav class="flex flex-1 flex-col mt-6">
            <ul role="list" class="flex flex-1 flex-col gap-y-7">
                <li>
                    <div class="text-xs font-bold leading-6 text-zinc-400 uppercase tracking-widest mb-3">Ana Menü</div>
                    <ul role="list" class="-mx-2 space-y-2">
                        
                        <!-- Dashboard -->
                        <li>
                            <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'bg-zinc-100 text-zinc-900 border-zinc-200 shadow-sm' : 'text-zinc-500 hover:text-zinc-900 hover:bg-zinc-50 border-transparent' }} border group flex items-center gap-x-3 rounded-xl p-3 text-sm font-semibold transition-all">
                                <svg class="h-5 w-5 shrink-0 {{ request()->routeIs('dashboard') ? 'text-zinc-900' : 'text-zinc-400 group-hover:text-zinc-600' }}" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z" />
                                </svg>
                                Dashboard
                            </a>
                        </li>

                        <!-- Kitap Arşivi -->
                        <li>
                            <a href="{{ route('admin.books.index') }}" class="{{ request()->routeIs('admin.books.*') ? 'bg-zinc-100 text-zinc-900 border-zinc-200 shadow-sm' : 'text-zinc-500 hover:text-zinc-900 hover:bg-zinc-50 border-transparent' }} border group flex items-center gap-x-3 rounded-xl p-3 text-sm font-semibold transition-all">
                                <svg class="h-5 w-5 shrink-0 {{ request()->routeIs('admin.books.*') ? 'text-zinc-900' : 'text-zinc-400 group-hover:text-zinc-600' }}" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25" />
                                </svg>
                                Kitap Yönetimi
                            </a>
                        </li>

                        <!-- Kategoriler -->
                        <li>
                            <a href="{{ route('admin.categories.index') }}" class="{{ request()->routeIs('admin.categories.*') ? 'bg-zinc-100 text-zinc-900 border-zinc-200 shadow-sm' : 'text-zinc-500 hover:text-zinc-900 hover:bg-zinc-50 border-transparent' }} border group flex items-center gap-x-3 rounded-xl p-3 text-sm font-semibold transition-all">
                                <svg class="h-5 w-5 shrink-0 {{ request()->routeIs('admin.categories.*') ? 'text-zinc-900' : 'text-zinc-400 group-hover:text-zinc-600' }}" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 003 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 005.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 009.568 3z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6z" />
                                </svg>
                                Kategori Yönetimi
                            </a>
                        </li>
                    </ul>
                </li>
            </ul>
        </nav>
    </div>
</div>