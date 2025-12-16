<div class="py-12 bg-gray-50 min-h-screen">
    <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
        
        <div class="mb-8 px-4 sm:px-0">
            <h2 class="text-3xl font-bold text-gray-900">Bookmark & Catatan</h2>
            <p class="text-gray-500 mt-1">Kumpulan soal yang Anda simpan untuk dipelajari ulang.</p>
        </div>

        <div class="space-y-6 px-4 sm:px-0">
            @forelse($bookmarks as $item)
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 relative transition hover:shadow-md">
                    
                    <span class="inline-block bg-blue-100 text-blue-800 text-xs font-bold px-2 py-1 rounded uppercase mb-3">
                        {{ $item->question->category }}
                    </span>

                    <h3 class="text-gray-900 font-medium text-lg mb-4 leading-relaxed">
                        {{ Str::limit($item->question->question_text, 250) }}
                    </h3>

                    <div x-data="{ showAnswer: false }" class="mb-4">
                        <button @click="showAnswer = !showAnswer" class="text-sm font-semibold text-blue-600 hover:text-blue-800 flex items-center">
                            <span x-text="showAnswer ? 'Sembunyikan Kunci Jawaban' : 'Lihat Kunci Jawaban'"></span>
                        </button>

                        <div x-show="showAnswer" class="mt-3 p-4 bg-green-50 rounded-lg border border-green-100 text-sm" style="display: none;">
                            <p class="font-bold text-green-800 mb-1">Jawaban Benar: <span class="uppercase">{{ $item->question->correct_answer }}</span></p>
                            <p class="text-green-700">{{ $item->question->discussion ?? 'Tidak ada pembahasan.' }}</p>
                        </div>
                    </div>

                    @if($item->note)
                        <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 rounded-r-lg mb-4">
                            <p class="text-xs font-bold text-yellow-600 uppercase mb-1">Catatan Anda:</p>
                            <p class="text-sm text-yellow-900 italic">"{{ $item->note }}"</p>
                        </div>
                    @endif

                    <div class="flex justify-between items-center border-t pt-4 mt-2">
                        <span class="text-xs text-gray-400">Disimpan pada {{ $item->created_at->format('d M Y') }}</span>
                        
                        <button wire:click="remove({{ $item->id }})" wire:confirm="Hapus soal ini dari bookmark?" class="text-red-500 hover:text-red-700 text-sm font-bold flex items-center">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                            Hapus Bookmark
                        </button>
                    </div>

                </div>
            @empty
                <div class="text-center py-16 bg-white rounded-xl border border-dashed border-gray-300">
                    <div class="inline-block p-4 rounded-full bg-gray-50 mb-3">
                        <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"></path></svg>
                    </div>
                    <h3 class="text-lg font-medium text-gray-900">Belum ada soal disimpan</h3>
                    <p class="text-gray-500 mt-1">Gunakan tombol "Simpan Soal" saat melihat hasil ujian.</p>
                </div>
            @endforelse

            <div class="mt-4">{{ $bookmarks->links() }}</div>

        </div>
    </div>
</div>