<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h2 class="font-extrabold text-2xl text-zinc-900 tracking-tight">Kitap Yönetimi</h2>
                <p class="text-sm text-zinc-500 mt-1">Silinmiş kitaplar — geri yükle veya kalıcı sil</p>
            </div>
            <a href="{{ route('admin.books.create') }}"
               class="inline-flex items-center gap-2 px-5 py-2.5 bg-zinc-900 text-white rounded-lg text-sm font-semibold hover:bg-zinc-700 transition-colors shadow-sm">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4" />
                </svg>
                Yeni Kitap
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @include('books.partials.tabs')

            <div class="bg-white border border-zinc-200 rounded-xl shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse min-w-[800px]">
                        <thead>
                            <tr class="bg-zinc-50 border-b border-zinc-200">
                                <th class="py-3.5 px-4 text-xs font-bold text-zinc-500 uppercase tracking-wider w-16">Kapak</th>
                                <th class="py-3.5 px-4 text-xs font-bold text-zinc-500 uppercase tracking-wider">Kitap</th>
                                <th class="py-3.5 px-4 text-xs font-bold text-zinc-500 uppercase tracking-wider">Kategori</th>
                                <th class="py-3.5 px-4 text-xs font-bold text-zinc-500 uppercase tracking-wider hidden md:table-cell">Silinme</th>
                                <th class="py-3.5 px-4 text-xs font-bold text-zinc-500 uppercase tracking-wider text-right">İşlemler</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-zinc-100">
                            @forelse($books as $book)
                                <tr class="hover:bg-zinc-50/80 transition-colors opacity-90">
                                    <td class="py-3 px-4">
                                        <div class="w-11 h-14 rounded-md overflow-hidden bg-zinc-100 border border-zinc-200 grayscale">
                                            @if($book->image_path)
                                                <img src="{{ asset('storage/' . $book->image_path) }}" alt="" class="w-full h-full object-cover">
                                            @else
                                                <div class="w-full h-full flex items-center justify-center text-[9px] font-bold text-zinc-400 uppercase">Yok</div>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="py-3 px-4">
                                        <span class="font-semibold text-zinc-700">{{ $book->title }}</span>
                                        <p class="text-xs text-zinc-400 mt-0.5 line-clamp-1 max-w-xs">{{ $book->summary }}</p>
                                    </td>
                                    <td class="py-3 px-4">
                                        <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-semibold bg-zinc-100 text-zinc-600">
                                            {{ $book->category?->name ?? '—' }}
                                        </span>
                                    </td>
                                    <td class="py-3 px-4 text-sm text-zinc-500 hidden md:table-cell whitespace-nowrap">
                                        {{ $book->deleted_at?->format('d.m.Y H:i') }}
                                    </td>
                                    <td class="py-3 px-4">
                                        <div class="flex items-center justify-end gap-1">
                                            <form action="{{ route('admin.books.restore', $book->id) }}" method="POST" class="inline">
                                                @csrf
                                                <button type="submit" title="Geri yükle"
                                                        class="p-2 text-zinc-500 hover:text-emerald-600 hover:bg-emerald-50 rounded-lg transition-colors">
                                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                                                    </svg>
                                                </button>
                                            </form>
                                            <form action="{{ route('admin.books.force-destroy', $book->id) }}" method="POST"
                                                  class="book-force-delete-form inline"
                                                  data-book-title="{{ e($book->title) }}">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" title="Kalıcı sil"
                                                        class="p-2 text-zinc-500 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition-colors">
                                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-4v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                    </svg>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-16 text-center">
                                        <p class="text-sm font-semibold text-zinc-400">Çöp kutusu boş.</p>
                                        <a href="{{ route('admin.books.index') }}" class="inline-block mt-3 text-sm text-blue-600 hover:underline">Kitaplara dön</a>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($books->hasPages())
                    <div class="px-4 py-4 border-t border-zinc-100 bg-zinc-50/50">
                        {{ $books->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>

    @include('books.partials.swal-force-delete')
</x-app-layout>
