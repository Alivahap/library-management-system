<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h2 class="font-extrabold text-2xl text-zinc-900 tracking-tight">Kategori Yönetimi</h2>
                <p class="text-sm text-zinc-500 mt-1">Admin paneli — ekleme, düzenleme ve silme</p>
            </div>
            <a href="{{ route('admin.categories.create') }}"
               class="inline-flex items-center gap-2 px-5 py-2.5 bg-zinc-900 text-white rounded-lg text-sm font-semibold hover:bg-zinc-700 transition-colors shadow-sm">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4" />
                </svg>
                Yeni Kategori
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white border border-zinc-200 rounded-xl shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse min-w-[640px]">
                        <thead>
                            <tr class="bg-zinc-50 border-b border-zinc-200">
                                <th class="py-3.5 px-4 text-xs font-bold text-zinc-500 uppercase tracking-wider w-16"></th>
                                <th class="py-3.5 px-4 text-xs font-bold text-zinc-500 uppercase tracking-wider">Kategori</th>
                                <th class="py-3.5 px-4 text-xs font-bold text-zinc-500 uppercase tracking-wider hidden lg:table-cell">Slug</th>
                                <th class="py-3.5 px-4 text-xs font-bold text-zinc-500 uppercase tracking-wider">Kitap Sayısı</th>
                                <th class="py-3.5 px-4 text-xs font-bold text-zinc-500 uppercase tracking-wider hidden md:table-cell">Güncelleme</th>
                                <th class="py-3.5 px-4 text-xs font-bold text-zinc-500 uppercase tracking-wider text-right">İşlemler</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-zinc-100">
                            @forelse($categories as $category)
                                <tr class="hover:bg-zinc-50/80 transition-colors">
                                    <td class="py-3 px-4">
                                        <div class="w-11 h-11 rounded-md bg-zinc-100 border border-zinc-200 flex items-center justify-center text-zinc-400">
                                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                                            </svg>
                                        </div>
                                    </td>
                                    <td class="py-3 px-4">
                                        <a href="{{ route('admin.categories.edit', $category) }}" class="font-semibold text-zinc-900 hover:text-blue-600 transition-colors">
                                            {{ $category->name }}
                                        </a>
                                    </td>
                                    <td class="py-3 px-4 hidden lg:table-cell">
                                        <code class="text-xs text-zinc-600 bg-zinc-50 px-2 py-1 rounded">{{ $category->slug }}</code>
                                    </td>
                                    <td class="py-3 px-4">
                                        <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-semibold {{ $category->books_count > 0 ? 'bg-blue-50 text-blue-700' : 'bg-zinc-100 text-zinc-600' }}">
                                            {{ $category->books_count }} kitap
                                        </span>
                                    </td>
                                    <td class="py-3 px-4 text-sm text-zinc-500 hidden md:table-cell whitespace-nowrap">
                                        {{ $category->updated_at?->format('d.m.Y H:i') }}
                                    </td>
                                    <td class="py-3 px-4">
                                        <div class="flex items-center justify-end gap-1">
                                            <a href="{{ route('admin.categories.edit', $category) }}"
                                               title="Düzenle"
                                               class="p-2 text-zinc-500 hover:text-blue-600 hover:bg-blue-50 rounded-lg transition-colors">
                                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                </svg>
                                            </a>
                                            <form action="{{ route('admin.categories.destroy', $category) }}" method="POST"
                                                  class="category-delete-form inline"
                                                  data-category-name="{{ e($category->name) }}">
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
                                        <p class="text-sm font-semibold text-zinc-400">Henüz kategori eklenmemiş.</p>
                                        <a href="{{ route('admin.categories.create') }}" class="inline-block mt-3 text-sm text-blue-600 hover:underline">İlk kategoriyi ekle</a>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    @include('categories.partials.swal-delete')
</x-app-layout>
