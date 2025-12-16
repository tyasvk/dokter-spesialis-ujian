<div class="py-12 bg-gray-100 min-h-screen">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-gray-800">Perpustakaan Digital</h2>
            <button wire:click="create" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg shadow flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                Upload Materi Baru
            </button>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            @forelse($materials as $item)
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden flex flex-col group hover:shadow-lg transition">
                    <div class="h-40 bg-gray-100 relative overflow-hidden">
                        <img src="{{ $item->cover_url }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                        <div class="absolute top-2 right-2 bg-blue-600 text-white text-xs font-bold px-2 py-1 rounded shadow">
                            {{ $item->category }}
                        </div>
                    </div>
                    <div class="p-4 flex-1 flex flex-col">
                        <h3 class="font-bold text-gray-800 mb-2 line-clamp-2">{{ $item->title }}</h3>
                        <p class="text-gray-500 text-xs mb-4 flex-1">{{ Str::limit($item->description, 60) }}</p>
                        
                        <div class="flex justify-between items-center pt-4 border-t">
                            <a href="{{ $item->file_url }}" target="_blank" class="text-blue-600 hover:text-blue-800 text-sm font-semibold flex items-center">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                Lihat PDF
                            </a>
                            <button wire:click="delete({{ $item->id }})" wire:confirm="Hapus materi ini?" class="text-red-500 hover:text-red-700">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                            </button>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-12 text-gray-500">Belum ada materi yang diupload.</div>
            @endforelse
        </div>
        
        <div class="mt-6">{{ $materials->links() }}</div>

        @if($isModalOpen)
            <div class="fixed inset-0 z-50 overflow-y-auto">
                <div class="flex items-center justify-center min-h-screen px-4 text-center">
                    <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity"></div>
                    <div class="bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:max-w-lg w-full p-6 relative z-10">
                        <h3 class="text-lg font-medium leading-6 text-gray-900 mb-4">Upload Materi Baru</h3>
                        
                        <form wire:submit.prevent="store" class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Judul Buku / Jurnal</label>
                                <input type="text" wire:model="title" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                @error('title') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">Kategori</label>
                                <select wire:model="category" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                    <option value="">Pilih...</option>
                                    <option value="Kardiologi">Kardiologi</option>
                                    <option value="Pediatri">Pediatri</option>
                                    <option value="Bedah">Bedah</option>
                                    <option value="Panduan Klinis">Panduan Klinis</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">Deskripsi Singkat</label>
                                <textarea wire:model="description" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"></textarea>
                            </div>

                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">File PDF (Max 10MB)</label>
                                    <input type="file" wire:model="pdf_file" class="mt-1 text-sm text-gray-500">
                                    @error('pdf_file') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Cover Image (Opsional)</label>
                                    <input type="file" wire:model="cover_image" class="mt-1 text-sm text-gray-500">
                                </div>
                            </div>

                            <div class="mt-6 flex justify-end gap-3">
                                <button type="button" wire:click="$set('isModalOpen', false)" class="px-4 py-2 bg-gray-200 rounded-lg hover:bg-gray-300 text-gray-700">Batal</button>
                                <button type="submit" class="px-4 py-2 bg-blue-600 rounded-lg hover:bg-blue-700 text-white flex items-center">
                                    <span wire:loading.remove wire:target="store">Simpan & Upload</span>
                                    <span wire:loading wire:target="store">Mengupload...</span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @endif

    </div>
</div>