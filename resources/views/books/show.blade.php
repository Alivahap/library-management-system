<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 pb-2">
            <div>
                <h2 class="font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-zinc-900 to-zinc-500 text-3xl tracking-tight">Kitap Detayı</h2>
                <p class="text-sm text-zinc-500 font-medium mt-1">{{ $book->title }}</p>
            </div>
            
            <div class="flex items-center gap-3">
                <a href="{{ route('admin.books.index') }}" 
                   class="inline-flex items-center gap-2 px-5 py-2.5 bg-white border border-zinc-200 text-zinc-700 rounded-full text-sm font-semibold tracking-wide shadow-sm hover:shadow-md hover:bg-zinc-50 hover:-translate-y-0.5 transition-all duration-300">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Arşive Dön
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12 bg-[#f8f9fa] min-h-screen">
        <div class="max-w-[70rem] mx-auto sm:px-6 lg:px-8">
            
            <!-- Ana Kart -->
            <div class="bg-white rounded-[2rem] shadow-[0_8px_30px_rgb(0,0,0,0.04)] overflow-hidden border border-zinc-100 flex flex-col md:flex-row">
                
                <!-- Sol Taraf: Vitrin / Kitap Kapağı -->
                <div class="w-full md:w-2/5 lg:w-1/3 bg-zinc-50/50 p-8 lg:p-12 border-r border-zinc-100 flex flex-col items-center">
                    
                    <!-- Kitap Kapağı -->
                    <div class="relative w-full aspect-[2/3] rounded-2xl overflow-hidden shadow-2xl mb-8 group">
                        @if($book->image_path)
                            <img src="{{ asset('storage/' . e($book->image_path)) }}" 
                                 class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-105">
                        @else
                            <div class="absolute inset-0 w-full h-full bg-zinc-200 flex items-center justify-center">
                                <span class="text-sm font-bold tracking-widest text-zinc-400 uppercase">Resim Yok</span>
                            </div>
                        @endif
                    </div>

                    <!-- Kategori Etiketi -->
                    <span class="px-4 py-1.5 bg-zinc-900 text-white rounded-full text-xs font-bold tracking-widest uppercase shadow-md mb-6 inline-block text-center">
                        {{ $book->category->name }}
                    </span>

                    <!-- Yönetici Butonları -->
                    @can('manage-library')
                        <div class="w-full border-t border-zinc-200 pt-6 mt-auto">
                            <p class="text-xs font-semibold text-zinc-400 uppercase tracking-wider mb-3 text-center">Yönetim</p>
                            <div class="flex gap-2">
                                <a href="{{ route('catalog.show', $book) }}" target="_blank" rel="noopener" class="flex-1 flex justify-center items-center gap-2 bg-white border border-zinc-200 text-zinc-700 px-4 py-2.5 rounded-xl text-sm font-semibold hover:bg-emerald-50 hover:text-emerald-600 hover:border-emerald-200 transition-colors">
                                    Site
                                </a>
                                <a href="{{ route('admin.books.edit', $book) }}" class="flex-1 flex justify-center items-center gap-2 bg-white border border-zinc-200 text-zinc-700 px-4 py-2.5 rounded-xl text-sm font-semibold hover:bg-blue-50 hover:text-blue-600 hover:border-blue-200 transition-colors">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                    Düzenle
                                </a>
                                
                                <form action="{{ route('admin.books.destroy', $book) }}" method="POST"
                                      class="book-delete-form flex-1 m-0"
                                      data-book-title="{{ e($book->title) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="w-full flex justify-center items-center gap-2 bg-white border border-zinc-200 text-zinc-700 px-4 py-2.5 rounded-xl text-sm font-semibold hover:bg-rose-50 hover:text-rose-600 hover:border-rose-200 transition-colors">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-4v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                        Sil
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endcan
                </div>

                <!-- Sağ Taraf: İçerik / Detaylar -->
                <div class="w-full md:w-3/5 lg:w-2/3 p-8 lg:p-12 flex flex-col">
                    
                    <div class="mb-8">
                        <h1 class="text-4xl md:text-5xl font-extrabold text-zinc-900 tracking-tight leading-tight mb-3">
                            {{ $book->title }}
                        </h1>
                        <p class="text-sm text-zinc-500">
                            <a href="{{ route('catalog.show', $book) }}" target="_blank" rel="noopener" class="text-blue-600 hover:underline">
                                {{ route('catalog.show', $book) }}
                            </a>
                        </p>
                    </div>

                    @if($book->summary)
                        <div class="mb-10">
                            <h3 class="text-xs font-bold tracking-widest text-zinc-400 uppercase mb-4">Kısa Özet</h3>
                            <div class="relative bg-zinc-50 rounded-2xl p-6 border border-zinc-100">
                                <!-- Dekoratif tırnak işareti -->
                                <svg class="absolute top-4 left-4 w-8 h-8 text-zinc-200" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z" />
                                </svg>
                                <p class="relative z-10 text-zinc-600 text-lg leading-relaxed italic pl-8">
                                    {{ $book->summary }}
                                </p>
                            </div>
                        </div>
                    @endif

                    <div class="flex-grow">
                        <h3 class="text-xs font-bold tracking-widest text-zinc-400 uppercase mb-4">Detaylı Açıklama</h3>
                        
                        <!-- Rich Text (Prose) Alanı -->
                        <div class="prose prose-zinc prose-lg max-w-none text-zinc-700 
                                    prose-headings:font-bold prose-headings:text-zinc-900 
                                    prose-a:text-blue-600 prose-a:decoration-blue-300 hover:prose-a:decoration-blue-600
                                    prose-img:rounded-xl prose-img:shadow-lg">
                            {!! Mews\Purifier\Facades\Purifier::clean($book->description) !!}
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>

    @include('books.partials.swal-delete')
</x-app-layout>