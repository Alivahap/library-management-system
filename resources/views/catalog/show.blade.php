<x-catalog-layout>
    <div class="py-12 bg-[#f8f9fa] min-h-[calc(100vh-4rem)]">
        <div class="max-w-[70rem] mx-auto sm:px-6 lg:px-8">
            <div class="mb-8">
                <a href="{{ route('catalog.index') }}"
                   class="inline-flex items-center gap-2 text-sm font-semibold text-zinc-500 hover:text-zinc-900 transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Kataloğa Dön
                </a>
            </div>

            <div class="bg-white rounded-[2rem] shadow-[0_8px_30px_rgb(0,0,0,0.04)] overflow-hidden border border-zinc-100 flex flex-col md:flex-row">
                <div class="w-full md:w-2/5 lg:w-1/3 bg-zinc-50/50 p-8 lg:p-12 border-r border-zinc-100 flex flex-col items-center">
                    <div class="relative w-full aspect-[2/3] rounded-2xl overflow-hidden shadow-2xl mb-8 group">
                        @if($book->image_path)
                            <img src="{{ asset('storage/' . e($book->image_path)) }}"
                                 alt="{{ $book->title }}"
                                 class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-105">
                        @else
                            <div class="absolute inset-0 w-full h-full bg-zinc-200 flex items-center justify-center">
                                <span class="text-sm font-bold tracking-widest text-zinc-400 uppercase">Resim Yok</span>
                            </div>
                        @endif
                    </div>

                    <span class="px-4 py-1.5 bg-zinc-900 text-white rounded-full text-xs font-bold tracking-widest uppercase shadow-md">
                        {{ $book->category->name }}
                    </span>
                </div>

                <div class="w-full md:w-3/5 lg:w-2/3 p-8 lg:p-12 flex flex-col">
                    <h1 class="text-4xl md:text-5xl font-extrabold text-zinc-900 tracking-tight leading-tight mb-8">
                        {{ $book->title }}
                    </h1>

                    @if($book->summary)
                        <div class="mb-10">
                            <h2 class="text-xs font-bold tracking-widest text-zinc-400 uppercase mb-4">Kısa Özet</h2>
                            <div class="relative bg-zinc-50 rounded-2xl p-6 border border-zinc-100">
                                <p class="text-zinc-600 text-lg leading-relaxed">
                                    {{ $book->summary }}
                                </p>
                            </div>
                        </div>
                    @endif

                    <div class="flex-grow">
                        <h2 class="text-xs font-bold tracking-widest text-zinc-400 uppercase mb-4">Detaylı Açıklama</h2>
                        <div class="prose prose-zinc prose-lg max-w-none text-zinc-700
                                    prose-headings:font-bold prose-headings:text-zinc-900
                                    prose-a:text-blue-600 prose-img:rounded-xl prose-img:shadow-lg">
                            {!! Mews\Purifier\Facades\Purifier::clean($book->description) !!}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-catalog-layout>
