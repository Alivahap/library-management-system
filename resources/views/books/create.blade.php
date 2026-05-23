<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 pb-2">
            <div>
                <h2 class="font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-zinc-900 to-zinc-500 text-3xl tracking-tight">Yeni Kitap Yükle</h2>
                <p class="text-sm text-zinc-500 font-medium mt-1">Sisteme yeni bir eser ekleyin ve detaylarını belirleyin.</p>
            </div>
            
            <div class="flex items-center gap-3">
                <a href="{{ route('admin.books.index') }}" 
                   class="inline-flex items-center gap-2 px-5 py-2.5 bg-white border border-zinc-200 text-zinc-700 rounded-full text-sm font-semibold tracking-wide shadow-sm hover:shadow-md hover:bg-zinc-50 hover:-translate-y-0.5 transition-all duration-300">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    İptal Et ve Geri Dön
                </a>
            </div>
        </div>
    </x-slot>

    <!-- CKEditor için Tema Özelleştirmeleri -->
    <style>
        .ck-editor__editable_inline {
            min-height: 250px;
            border-bottom-left-radius: 0.75rem !important;
            border-bottom-right-radius: 0.75rem !important;
        }
        .ck-toolbar {
            border-top-left-radius: 0.75rem !important;
            border-top-right-radius: 0.75rem !important;
            background-color: #fafafa !important;
            border-color: #e4e4e7 !important;
        }
        .ck.ck-editor__main>.ck-editor__editable:not(.ck-focused) {
            border-color: #e4e4e7 !important;
        }
        .ck.ck-editor__main>.ck-editor__editable.ck-focused {
            border-color: #18181b !important; /* zinc-900 */
            box-shadow: 0 0 0 1px #18181b !important;
        }
    </style>

    <div class="py-12 bg-[#f8f9fa] min-h-screen">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            
            <div class="bg-white rounded-[2rem] shadow-[0_8px_30px_rgb(0,0,0,0.04)] overflow-hidden border border-zinc-100 p-8 md:p-12">
                <form id="book-form" action="{{ route('admin.books.store') }}" method="POST" enctype="multipart/form-data" class="space-y-8" novalidate>
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div>
                            <label for="title" class="block text-xs font-bold tracking-widest text-zinc-500 uppercase mb-2">
                                Kitap Adı <span class="text-rose-500">*</span>
                            </label>
                            <input type="text" id="title" name="title" value="{{ old('title') }}"
                                   class="w-full rounded-xl border-zinc-200 bg-zinc-50/50 px-4 py-3 text-zinc-700 transition-all focus:border-zinc-900 focus:bg-white focus:ring-1 focus:ring-zinc-900 outline-none @error('title') border-rose-500 @enderror"
                                   placeholder="Örn: Suç ve Ceza"
                                   required minlength="3" maxlength="255">
                            @error('title')<p class="text-rose-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label for="category_id" class="block text-xs font-bold tracking-widest text-zinc-500 uppercase mb-2">
                                Kategori <span class="text-rose-500">*</span>
                            </label>
                            <select id="category_id" name="category_id" required
                                    class="w-full rounded-xl border-zinc-200 bg-zinc-50/50 px-4 py-3 text-zinc-700 transition-all focus:border-zinc-900 focus:bg-white focus:ring-1 focus:ring-zinc-900 outline-none appearance-none cursor-pointer @error('category_id') border-rose-500 @enderror">
                                <option value="" disabled @selected(!old('category_id'))>Bir kategori seçin...</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id')<p class="text-rose-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    <div>
                        <div class="flex justify-between items-center mb-2">
                            <label for="summary" class="block text-xs font-bold tracking-widest text-zinc-500 uppercase">
                                Kısa Özet <span class="text-rose-500">*</span>
                            </label>
                            <span id="summary-counter" class="text-xs text-zinc-400">0 / 500</span>
                        </div>
                        <textarea id="summary" name="summary" rows="3" required maxlength="500"
                                  class="w-full rounded-xl border-zinc-200 bg-zinc-50/50 px-4 py-3 text-zinc-700 transition-all focus:border-zinc-900 focus:bg-white focus:ring-1 focus:ring-zinc-900 outline-none resize-none @error('summary') border-rose-500 @enderror"
                                  placeholder="Kitabın arka kapak yazısı veya kısa bir özeti...">{{ old('summary') }}</textarea>
                        @error('summary')<p class="text-rose-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label class="block text-xs font-bold tracking-widest text-zinc-500 uppercase mb-2">
                            Detaylı Kitap Açıklaması <span class="text-rose-500">*</span>
                        </label>
                        <div class="editor-container rounded-xl overflow-hidden transition-all">
                            <textarea id="editor" name="description" required>{!! \Mews\Purifier\Facades\Purifier::clean(old('description', '')) !!}</textarea>
                        </div>
                        <p id="description-error" class="hidden text-rose-500 text-xs mt-2"></p>
                        @error('description')<p class="text-rose-500 text-xs mt-2">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="image" class="block text-xs font-bold tracking-widest text-zinc-500 uppercase mb-3">
                            Kitap Kapak Resmi <span class="text-rose-500">*</span>
                        </label>
                        <div class="flex flex-col items-center justify-center w-full bg-zinc-50/50 border-2 border-dashed border-zinc-200 rounded-2xl p-8 hover:bg-zinc-50 transition-colors group">
                            <div class="flex flex-col justify-center items-center w-full text-center">
                                <div class="mb-4 text-zinc-400 group-hover:text-zinc-600 transition-colors">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                </div>
                                <input type="file" id="image" name="image" required
                                       accept="image/jpeg,image/png,image/webp"
                                       class="block text-sm text-zinc-500 mx-auto file:mr-4 file:py-2.5 file:px-6 file:rounded-full file:border-0 file:text-sm file:font-bold file:bg-zinc-900 file:text-white hover:file:bg-zinc-700 hover:file:cursor-pointer @error('image') border-rose-500 @enderror">
                                <p class="mt-3 text-xs text-zinc-400 font-medium tracking-wide">
                                    JPEG, PNG veya WebP — en fazla 2 MB, min. 100×100 px
                                </p>
                                @error('image')<p class="text-rose-500 text-xs mt-2">{{ $message }}</p>@enderror
                            </div>
                        </div>
                    </div>

                    <!-- Alt Kısım: Aksiyon Butonları -->
                    <div class="pt-6 mt-6 border-t border-zinc-100 flex items-center justify-end gap-4">
                        <button type="submit" class="group relative inline-flex items-center gap-2 px-8 py-3.5 bg-zinc-900 text-white rounded-full text-sm font-bold tracking-wide overflow-hidden shadow-lg hover:shadow-zinc-900/30 transition-all duration-300 hover:-translate-y-0.5">
                            <span class="absolute inset-0 bg-white/20 translate-y-full group-hover:translate-y-0 transition-transform duration-300 ease-out"></span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 relative z-10" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                            </svg>
                            <span class="relative z-10">Kitabı Yayınla</span>
                        </button>
                    </div>

                </form>
            </div>

        </div>
    </div>

    @include('books.partials.form-validation')

    @push('scripts')
    <script src="https://cdn.ckeditor.com/ckeditor5/41.0.0/classic/ckeditor.js"></script>
    <script>
        ClassicEditor.create(document.querySelector('#editor'), {
            toolbar: ['heading', '|', 'bold', 'italic', 'link', 'bulletedList', 'numberedList', 'blockQuote', 'undo', 'redo'],
            placeholder: 'Kitap hakkında detaylı bilgiler ekleyin...',
        }).then((editor) => {
            window.bookEditor = editor;
            initBookFormValidation({ requireImage: true });
        }).catch(console.error);
    </script>
    @endpush
</x-app-layout>