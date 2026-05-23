<x-catalog-layout>
    <div class="py-12 bg-[#f8f9fa] min-h-[calc(100vh-4rem)]">
        <div class="max-w-[90rem] mx-auto sm:px-6 lg:px-8">
            <div class="mb-10 text-center sm:text-left">
                <h1 class="font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-zinc-900 to-zinc-500 text-4xl tracking-tight">
                    Kitap Kataloğu
                </h1>
                <p class="text-sm text-zinc-500 font-medium mt-2">Kütüphanemizdeki tüm eserler</p>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-6 xl:gap-8">
                @forelse($books as $book)
                    <div class="group relative flex flex-col w-full aspect-[2/3] rounded-2xl overflow-hidden bg-zinc-100 shadow-[0_8px_30px_rgb(0,0,0,0.04)] hover:shadow-[0_20px_40px_rgb(0,0,0,0.15)] transition-all duration-500 ease-out transform hover:-translate-y-1.5">
                        <a href="{{ route('catalog.show', $book) }}" class="absolute inset-0 z-10">
                            <span class="sr-only">{{ $book->title }} — detay</span>
                        </a>

                        @if($book->image_path)
                            <img src="{{ asset('storage/' . $book->image_path) }}"
                                 alt="{{ $book->title }}"
                                 class="absolute inset-0 w-full h-full object-cover group-hover:scale-110 transition-transform duration-700 ease-in-out z-0">
                        @else
                            <div class="absolute inset-0 w-full h-full flex items-center justify-center bg-zinc-200 z-0">
                                <span class="text-xs font-bold tracking-widest text-zinc-400 uppercase">Resim Yok</span>
                            </div>
                        @endif

                        <div class="absolute inset-0 bg-gradient-to-t from-black/95 via-black/30 to-black/10 opacity-70 group-hover:opacity-95 transition-opacity duration-500 z-0"></div>

                        <div class="absolute top-4 inset-x-4 z-20 pointer-events-none">
                            <span class="px-3 py-1 bg-white/20 backdrop-blur-md border border-white/20 text-white rounded-full text-[10px] font-extrabold tracking-widest uppercase shadow-sm">
                                {{ $book->category->name }}
                            </span>
                        </div>

                        <div class="absolute inset-x-0 bottom-0 p-5 flex flex-col justify-end z-20 pointer-events-none">
                            <h2 class="font-bold text-lg md:text-xl leading-tight tracking-tight text-white drop-shadow-md mb-1 group-hover:text-indigo-300 transition-colors duration-300">
                                {{ $book->title }}
                            </h2>
                            @if($book->summary)
                                <div class="grid grid-rows-[0fr] group-hover:grid-rows-[1fr] transition-all duration-500 ease-in-out opacity-0 group-hover:opacity-100">
                                    <div class="overflow-hidden">
                                        <p class="text-xs text-zinc-300 font-medium line-clamp-3 leading-relaxed mt-2 drop-shadow-sm">
                                            {{ $book->summary }}
                                        </p>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="col-span-full py-24 flex flex-col items-center justify-center bg-white rounded-3xl border border-dashed border-zinc-200">
                        <p class="text-sm font-bold tracking-widest text-zinc-400 uppercase">Henüz kitap eklenmemiş</p>
                    </div>
                @endforelse
            </div>

            <div class="mt-12 pt-6 flex justify-center">
                {{ $books->links() }}
            </div>
        </div>
    </div>
</x-catalog-layout>
