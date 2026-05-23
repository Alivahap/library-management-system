<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-extrabold text-2xl text-zinc-900 tracking-tight">Gösterge Paneli</h2>
            <p class="text-sm text-zinc-500 mt-1">
                @if($isAdmin)
                    Kütüphane özeti ve hızlı erişim
                @else
                    Hoş geldiniz
                @endif
            </p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            @if($isAdmin && $stats)
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
                    <div class="bg-white border border-zinc-200 rounded-xl p-5 shadow-sm">
                        <p class="text-xs font-bold text-zinc-500 uppercase tracking-wider">Toplam Kitap</p>
                        <p class="text-3xl font-extrabold text-zinc-900 mt-2">{{ $stats['totalBooks'] }}</p>
                    </div>
                    <div class="bg-white border border-zinc-200 rounded-xl p-5 shadow-sm">
                        <p class="text-xs font-bold text-zinc-500 uppercase tracking-wider">Kategori</p>
                        <p class="text-3xl font-extrabold text-zinc-900 mt-2">{{ $stats['totalCategories'] }}</p>
                    </div>
                    <div class="bg-white border border-zinc-200 rounded-xl p-5 shadow-sm">
                        <p class="text-xs font-bold text-zinc-500 uppercase tracking-wider">Bu Ay Eklenen</p>
                        <p class="text-3xl font-extrabold text-zinc-900 mt-2">{{ $stats['booksThisMonth'] }}</p>
                    </div>
                    <a href="{{ route('admin.books.index') }}"
                       class="bg-white border border-zinc-200 rounded-xl p-5 shadow-sm hover:border-amber-300 hover:shadow-md transition-all group">
                        <p class="text-xs font-bold text-zinc-500 uppercase tracking-wider group-hover:text-amber-700">Kapaksız Kitap</p>
                        <p class="text-3xl font-extrabold text-amber-600 mt-2">{{ $stats['booksWithoutCover'] }}</p>
                    </a>
                    <a href="{{ route('admin.books.trash') }}"
                       class="bg-white border border-zinc-200 rounded-xl p-5 shadow-sm hover:border-rose-300 hover:shadow-md transition-all group">
                        <p class="text-xs font-bold text-zinc-500 uppercase tracking-wider group-hover:text-rose-700">Çöp Kutusu</p>
                        <p class="text-3xl font-extrabold text-rose-600 mt-2">{{ $stats['trashedBooks'] }}</p>
                    </a>
                </div>

                <div class="bg-white border border-zinc-200 rounded-xl p-6 shadow-sm">
                    <h3 class="text-sm font-bold text-zinc-900 mb-4">Hızlı İşlemler</h3>
                    <div class="flex flex-wrap gap-3">
                        <a href="{{ route('admin.books.create') }}"
                           class="inline-flex items-center gap-2 px-4 py-2.5 bg-zinc-900 text-white text-sm font-semibold rounded-lg hover:bg-zinc-700 transition-colors">
                            Yeni Kitap
                        </a>
                        <a href="{{ route('admin.categories.create') }}"
                           class="inline-flex items-center gap-2 px-4 py-2.5 bg-white border border-zinc-200 text-zinc-700 text-sm font-semibold rounded-lg hover:bg-zinc-50 transition-colors">
                            Yeni Kategori
                        </a>
                        <a href="{{ route('admin.books.index') }}"
                           class="inline-flex items-center gap-2 px-4 py-2.5 bg-white border border-zinc-200 text-zinc-700 text-sm font-semibold rounded-lg hover:bg-zinc-50 transition-colors">
                            Kitap Yönetimi
                        </a>
                        <a href="{{ route('catalog.index') }}" target="_blank" rel="noopener"
                           class="inline-flex items-center gap-2 px-4 py-2.5 bg-white border border-zinc-200 text-zinc-700 text-sm font-semibold rounded-lg hover:bg-zinc-50 transition-colors">
                            Kataloğu Görüntüle
                        </a>
                    </div>
                </div>
            @else
                <div class="bg-white border border-zinc-200 rounded-xl p-8 shadow-sm text-center max-w-lg mx-auto">
                    <p class="text-zinc-600 mb-6">Kütüphane kataloğuna göz atabilir veya profilinizi düzenleyebilirsiniz.</p>
                    <div class="flex flex-wrap justify-center gap-3">
                        <a href="{{ route('catalog.index') }}"
                           class="inline-flex items-center px-5 py-2.5 bg-zinc-900 text-white text-sm font-semibold rounded-lg hover:bg-zinc-700">
                            Kataloğa Git
                        </a>
                        <a href="{{ route('profile.edit') }}"
                           class="inline-flex items-center px-5 py-2.5 border border-zinc-200 text-zinc-700 text-sm font-semibold rounded-lg hover:bg-zinc-50">
                            Profil
                        </a>
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
