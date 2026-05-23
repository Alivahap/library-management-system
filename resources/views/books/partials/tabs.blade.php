@php
    $trashCount = $trashCount ?? \App\Models\Book::onlyTrashed()->count();
@endphp
<nav class="flex gap-1 p-1 bg-zinc-100 rounded-lg w-fit mb-6">
    <a href="{{ route('admin.books.index') }}"
       class="px-4 py-2 text-sm font-semibold rounded-md transition-colors {{ request()->routeIs('admin.books.index') ? 'bg-white text-zinc-900 shadow-sm' : 'text-zinc-600 hover:text-zinc-900' }}">
        Tüm Kitaplar
    </a>
    <a href="{{ route('admin.books.trash') }}"
       class="inline-flex items-center gap-2 px-4 py-2 text-sm font-semibold rounded-md transition-colors {{ request()->routeIs('admin.books.trash') ? 'bg-white text-zinc-900 shadow-sm' : 'text-zinc-600 hover:text-zinc-900' }}">
        Çöp Kutusu
        @if($trashCount > 0)
            <span class="inline-flex items-center justify-center min-w-[1.25rem] h-5 px-1.5 text-xs font-bold rounded-full {{ request()->routeIs('admin.books.trash') ? 'bg-rose-100 text-rose-700' : 'bg-zinc-200 text-zinc-600' }}">
                {{ $trashCount }}
            </span>
        @endif
    </a>
</nav>
