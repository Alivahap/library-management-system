<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <nav class="flex items-center gap-2 text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-2">
                    <a href="{{ route('admin.books.index') }}" class="hover:text-zinc-600 transition-colors">Kitap Arşivi</a>
                    <span>/</span>
                    <span class="text-zinc-600">Düzenle</span>
                </nav>
                <h2 class="font-extrabold text-2xl text-zinc-900 tracking-tight">Kitap Düzenleme</h2>
                <p class="text-sm text-zinc-500 mt-1 line-clamp-1">{{ $book->title }}</p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('catalog.show', $book) }}" target="_blank" rel="noopener"
                   class="inline-flex items-center gap-2 px-4 py-2 text-sm font-semibold text-zinc-600 bg-white border border-zinc-200 rounded-lg hover:bg-zinc-50 transition-colors">
                    Katalogda Gör
                </a>
                <a href="{{ route('admin.books.index') }}"
                   class="inline-flex items-center gap-2 px-4 py-2 text-sm font-semibold text-white bg-zinc-900 rounded-lg hover:bg-zinc-700 transition-colors">
                    Listeye Dön
                </a>
            </div>
        </div>
    </x-slot>

    <style>
        .ck-editor__editable_inline { min-height: 220px; }
        .ck-toolbar { background-color: #fafafa !important; border-color: #e4e4e7 !important; }
        .ck.ck-editor__main > .ck-editor__editable.ck-focused {
            border-color: #18181b !important;
            box-shadow: 0 0 0 1px #18181b !important;
        }
    </style>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                {{-- Sol: Önizleme & meta --}}
                <aside class="lg:col-span-4 space-y-4 lg:sticky lg:top-24">
                        <div class="bg-white border border-zinc-200 rounded-xl shadow-sm overflow-hidden">
                            <div class="px-4 py-3 border-b border-zinc-100 bg-zinc-50">
                                <h3 class="text-xs font-bold uppercase tracking-widest text-zinc-500">Önizleme</h3>
                            </div>
                            <div class="p-5">
                                <div class="mx-auto w-full max-w-[180px] aspect-[2/3] rounded-lg overflow-hidden bg-zinc-100 border border-zinc-200 shadow-md mb-4">
                                    @if($book->image_path)
                                        <img src="{{ asset('storage/' . $book->image_path) }}" alt="" class="w-full h-full object-cover">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center text-zinc-400 text-xs font-bold uppercase">Kapak yok</div>
                                    @endif
                                </div>
                                <p class="font-bold text-zinc-900 text-center leading-snug">{{ $book->title }}</p>
                                <p class="text-center text-xs text-zinc-500 mt-1">{{ $book->category->name }}</p>
                            </div>
                        </div>

                        <div class="bg-white border border-zinc-200 rounded-xl shadow-sm p-5 space-y-3 text-sm">
                            <h3 class="text-xs font-bold uppercase tracking-widest text-zinc-500 mb-3">Kayıt Bilgisi</h3>
                            <div class="flex justify-between gap-2">
                                <span class="text-zinc-500">Slug</span>
                                <code class="text-xs text-zinc-800 bg-zinc-100 px-2 py-0.5 rounded">{{ $book->slug }}</code>
                            </div>
                            <div class="flex justify-between gap-2">
                                <span class="text-zinc-500">Oluşturulma</span>
                                <span class="text-zinc-800 font-medium">{{ $book->created_at?->format('d.m.Y H:i') }}</span>
                            </div>
                            <div class="flex justify-between gap-2">
                                <span class="text-zinc-500">Son güncelleme</span>
                                <span class="text-zinc-800 font-medium">{{ $book->updated_at?->format('d.m.Y H:i') }}</span>
                            </div>
                            <div class="pt-2 border-t border-zinc-100">
                                <p class="text-xs text-zinc-400 mb-1">Public URL</p>
                                <a href="{{ route('catalog.show', $book) }}" target="_blank" rel="noopener"
                                   class="text-xs text-blue-600 hover:underline break-all">
                                    {{ route('catalog.show', $book) }}
                                </a>
                            </div>
                        </div>

                    <form action="{{ route('admin.books.destroy', $book) }}" method="POST"
                          class="book-delete-form"
                          data-book-title="{{ e($book->title) }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="w-full flex items-center justify-center gap-2 px-4 py-2.5 text-sm font-semibold text-rose-600 bg-rose-50 border border-rose-200 rounded-xl hover:bg-rose-100 transition-colors">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-4v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                            </svg>
                            Kitabı Sil
                        </button>
                    </form>
                </aside>

                {{-- Sağ: Form --}}
                <div class="lg:col-span-8 space-y-6">
                    <form id="book-form" action="{{ route('admin.books.update', $book) }}" method="POST" enctype="multipart/form-data" novalidate>
                        @csrf
                        @method('PUT')
                        <section class="bg-white border border-zinc-200 rounded-xl shadow-sm">
                            <div class="px-6 py-4 border-b border-zinc-100">
                                <h3 class="font-bold text-zinc-900">Temel Bilgiler</h3>
                                <p class="text-xs text-zinc-500 mt-0.5">Başlık, kategori ve kısa özet</p>
                            </div>
                            <div class="p-6 space-y-5">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                    <div>
                                        <label for="title" class="block text-xs font-bold text-zinc-500 uppercase tracking-wide mb-1.5">
                                            Kitap adı <span class="text-rose-500">*</span>
                                        </label>
                                        <input type="text" id="title" name="title" value="{{ old('title', $book->title) }}"
                                               required minlength="3" maxlength="255"
                                               class="w-full rounded-lg border-zinc-300 text-sm focus:border-zinc-900 focus:ring-zinc-900 @error('title') border-rose-500 @enderror">
                                        @error('title')<p class="text-rose-500 text-xs mt-1">{{ $message }}</p>@enderror
                                    </div>
                                    <div>
                                        <label for="category_id" class="block text-xs font-bold text-zinc-500 uppercase tracking-wide mb-1.5">
                                            Kategori <span class="text-rose-500">*</span>
                                        </label>
                                        <select id="category_id" name="category_id" required
                                                class="w-full rounded-lg border-zinc-300 text-sm focus:border-zinc-900 focus:ring-zinc-900 @error('category_id') border-rose-500 @enderror">
                                            @foreach($categories as $category)
                                                <option value="{{ $category->id }}" @selected(old('category_id', $book->category_id) == $category->id)>
                                                    {{ $category->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('category_id')<p class="text-rose-500 text-xs mt-1">{{ $message }}</p>@enderror
                                    </div>
                                </div>
                                <div>
                                    <div class="flex justify-between items-center mb-1.5">
                                        <label for="summary" class="block text-xs font-bold text-zinc-500 uppercase tracking-wide">
                                            Kısa özet <span class="text-rose-500">*</span>
                                        </label>
                                        <span id="summary-counter" class="text-xs text-zinc-400">0 / 500</span>
                                    </div>
                                    <textarea id="summary" name="summary" rows="3" required maxlength="500"
                                              class="w-full rounded-lg border-zinc-300 text-sm focus:border-zinc-900 focus:ring-zinc-900 resize-none @error('summary') border-rose-500 @enderror">{{ old('summary', $book->summary) }}</textarea>
                                    @error('summary')<p class="text-rose-500 text-xs mt-1">{{ $message }}</p>@enderror
                                </div>
                            </div>
                        </section>

                        <section class="bg-white border border-zinc-200 rounded-xl shadow-sm mt-6">
                            <div class="px-6 py-4 border-b border-zinc-100">
                                <h3 class="font-bold text-zinc-900">Detaylı Açıklama</h3>
                                <p class="text-xs text-zinc-500 mt-0.5">Katalog sayfasında görünen içerik</p>
                            </div>
                            <div class="p-6">
                                <label class="sr-only">Detaylı açıklama (zorunlu)</label>
                                <textarea id="editor" name="description" required>{!! \Mews\Purifier\Facades\Purifier::clean(old('description', $book->description)) !!}</textarea>
                                <p id="description-error" class="hidden text-rose-500 text-xs mt-2"></p>
                                @error('description')<p class="text-rose-500 text-xs mt-2">{{ $message }}</p>@enderror
                            </div>
                        </section>

                        <section class="bg-white border border-zinc-200 rounded-xl shadow-sm mt-6">
                            <div class="px-6 py-4 border-b border-zinc-100">
                                <h3 class="font-bold text-zinc-900">Kapak Görseli</h3>
                                <p class="text-xs text-zinc-500 mt-0.5">Boş bırakırsanız mevcut kapak korunur</p>
                            </div>
                            <div class="p-6">
                                <label for="image" class="block text-xs font-bold text-zinc-500 uppercase tracking-wide mb-2">Yeni görsel</label>
                                <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp"
                                       class="block w-full text-sm text-zinc-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-zinc-900 file:text-white hover:file:bg-zinc-700 file:cursor-pointer @error('image') border-rose-500 @enderror">
                                <p class="mt-2 text-xs text-zinc-400">JPEG, PNG veya WebP — en fazla 2 MB, min. 100×100 px</p>
                                @error('image')<p class="text-rose-500 text-xs mt-1">{{ $message }}</p>@enderror
                            </div>
                        </section>

                        <div class="flex items-center justify-end gap-3 pt-2 pb-8">
                            <a href="{{ route('admin.books.index') }}"
                               class="px-5 py-2.5 text-sm font-semibold text-zinc-600 hover:text-zinc-900">
                                İptal
                            </a>
                            <button type="submit"
                                    class="inline-flex items-center gap-2 px-6 py-2.5 bg-zinc-900 text-white text-sm font-bold rounded-lg hover:bg-zinc-700 shadow-sm transition-colors">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                Kaydet
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @include('books.partials.form-validation')

    @push('scripts')
    <script src="https://cdn.ckeditor.com/ckeditor5/41.0.0/classic/ckeditor.js"></script>
    <script>
        ClassicEditor.create(document.querySelector('#editor'), {
            toolbar: ['heading', '|', 'bold', 'italic', 'link', 'bulletedList', 'numberedList', 'blockQuote', 'undo', 'redo'],
        }).then((editor) => {
            window.bookEditor = editor;
            initBookFormValidation({ requireImage: false });
        }).catch(console.error);
    </script>
    @endpush

    @include('books.partials.swal-delete')
</x-app-layout>
