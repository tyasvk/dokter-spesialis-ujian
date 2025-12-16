<div class="py-12 bg-gray-50 min-h-screen">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        
        <div class="flex flex-col md:flex-row justify-between items-center mb-8 px-4">
            <div>
                <h2 class="text-3xl font-extrabold text-gray-900">Materi Pembelajaran</h2>
                <p class="text-gray-500 mt-1">Akses jurnal dan panduan klinis untuk persiapan ujian.</p>
            </div>
            
            <div class="mt-4 md:mt-0">
                <select wire:model.live="filter" class="rounded-lg border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500">
                    <option value="">Semua Kategori</option>
                    <option value="Kardiologi">Kardiologi</option>
                    <option value="Pediatri">Pediatri</option>
                    <option value="Bedah">Bedah</option>
                    <option value="Panduan Klinis">Panduan Klinis</option>
                </select>
            </div>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-6 px-4">
            @forelse($materials as $book)
                <div class="group relative bg-white rounded-xl shadow-sm hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1">
                    
                    <div class="aspect-[2/3] w-full bg-gray-200 rounded-t-xl overflow-hidden relative">
                        <img src="{{ $book->cover_url }}" class="w-full h-full object-cover">
                        
                        <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-40 transition-all duration-300 flex items-center justify-center">
                            <a href="{{ $book->file_url }}" target="_blank" class="opacity-0 group-hover:opacity-100 bg-white text-gray-900 font-bold py-2 px-4 rounded-full transform scale-75 group-hover:scale-100 transition shadow-lg">
                                Baca Sekarang
                            </a>
                        </div>
                    </div>

                    <div class="p-4">
                        <span class="text-xs font-bold text-blue-600 uppercase tracking-wide">{{ $book->category }}</span>
                        <h3 class="font-bold text-gray-900 text-sm mt-1 leading-snug line-clamp-2" title="{{ $book->title }}">
                            {{ $book->title }}
                        </h3>
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-20">
                    <div class="inline-block p-4 rounded-full bg-gray-100 mb-3">
                        <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                    </div>
                    <p class="text-gray-500 font-medium">Belum ada materi pada kategori ini.</p>
                </div>
            @endforelse
        </div>

    </div>
</div>