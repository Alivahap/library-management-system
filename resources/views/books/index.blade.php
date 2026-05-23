<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h2 class="font-extrabold text-2xl text-zinc-900 tracking-tight">Kitap Yönetimi</h2>
                <p class="text-sm text-zinc-500 mt-1">Admin paneli — ekleme, düzenleme ve silme</p>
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
                                <th class="py-3.5 px-4 text-xs font-bold text-zinc-500 uppercase tracking-wider hidden lg:table-cell">Slug</th>
                                <th class="py-3.5 px-4 text-xs font-bold text-zinc-500 uppercase tracking-wider hidden md:table-cell">Güncelleme</th>
                                <th class="py-3.5 px-4 text-xs font-bold text-zinc-500 uppercase tracking-wider text-right">İşlemler</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-zinc-100">
                            @forelse($books as $book)
                                <tr class="hover:bg-zinc-50/80 transition-colors">
                                    <td class="py-3 px-4">
                                        <div class="w-11 h-14 rounded-md overflow-hidden bg-zinc-100 border border-zinc-200 shrink-0">
                                            @if($book->image_path)
                                                <img src="{{ asset('storage/' . $book->image_path) }}" alt="" class="w-full h-full object-cover">
                                            @else
                                                <div class="w-full h-full flex items-center justify-center text-[9px] font-bold text-zinc-400 uppercase">Yok</div>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="py-3 px-4">
                                        <a href="{{ route('admin.books.edit', $book) }}" class="font-semibold text-zinc-900 hover:text-blue-600 transition-colors">
                                            {{ $book->title }}
                                        </a>
                                        <p class="text-xs text-zinc-500 mt-0.5 line-clamp-1 max-w-xs">{{ $book->summary }}</p>
                                    </td>
                                    <td class="py-3 px-4">
                                        <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-semibold bg-zinc-100 text-zinc-700">
                                            {{ $book->category->name }}
                                        </span>
                                    </td>
                                    <td class="py-3 px-4 hidden lg:table-cell">
                                        <code class="text-xs text-zinc-600 bg-zinc-50 px-2 py-1 rounded">{{ $book->slug }}</code>
                                    </td>
                                    <td class="py-3 px-4 text-sm text-zinc-500 hidden md:table-cell whitespace-nowrap">
                                        {{ $book->updated_at?->format('d.m.Y H:i') }}
                                    </td>
                                    <td class="py-3 px-4">
                                        <div class="flex items-center justify-end gap-1">
                                            <a href="{{ route('catalog.show', $book) }}" target="_blank" rel="noopener"
                                               title="Katalogda görüntüle"
                                               class="p-2 text-zinc-500 hover:text-emerald-600 hover:bg-emerald-50 rounded-lg transition-colors">
                                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                                </svg>
                                            </a>
                                            <a href="{{ route('admin.books.edit', $book) }}"
                                               title="Düzenle"
                                               class="p-2 text-zinc-500 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-colors">
                                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                </svg>
                                            </a>
                                            <form action="{{ route('admin.books.destroy', $book) }}" method="POST"
                                                  class="book-delete-form inline"
                                                  data-book-title="{{ e($book->title) }}">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" title="Sil"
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
                                    <td colspan="6" class="py-16 text-center">
                                        <p class="text-sm font-semibold text-zinc-400">Henüz kitap eklenmemiş.</p>
                                        <a href="{{ route('admin.books.create') }}" class="inline-block mt-3 text-sm text-blue-600 hover:underline">İlk kitabı ekle</a>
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

    @include('books.partials.swal-delete')
</x-app-layout>
