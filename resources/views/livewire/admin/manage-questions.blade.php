<div class="py-12 bg-gray-100 min-h-screen">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        
        <div class="bg-white p-4 rounded-lg shadow-sm mb-6 flex flex-col md:flex-row justify-between items-center gap-4">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">Bank Soal</h2>
                <p class="text-sm text-gray-500">Kelola database soal ujian.</p>
            </div>
            
            <div class="flex flex-col md:flex-row gap-2 w-full md:w-auto">
                <select wire:model.live="filterSession" class="rounded-lg border-gray-300 text-sm">
                    <option value="">Semua Paket Ujian</option>
                    @foreach($sessions as $s)
                        <option value="{{ $s->id }}">{{ $s->title }}</option>
                    @endforeach
                </select>

                <input wire:model.live.debounce.300ms="search" type="text" placeholder="Cari isi soal..." class="rounded-lg border-gray-300 text-sm">
                
                <button wire:click="openImportModal" class="bg-green-600 text-white px-4 py-2 rounded-lg font-bold hover:bg-green-700 text-sm flex items-center justify-center">
                    <span class="mr-1">📂</span> Import Excel
                </button>
                
                <button wire:click="create" class="bg-blue-600 text-white px-4 py-2 rounded-lg font-bold hover:bg-blue-700 text-sm flex items-center justify-center">
                    <span class="mr-1">+</span> Manual
                </button>
            </div>
        </div>

        <div class="bg-white shadow-xl sm:rounded-lg overflow-hidden overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Paket Ujian</th>
                        <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Soal & Kategori</th>
                        <th class="px-6 py-3 text-right text-xs font-bold text-gray-500 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($questions as $q)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 align-top">
                                @if($q->examSession)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-blue-100 text-blue-800">
                                        {{ $q->examSession->title }}
                                    </span>
                                @else
                                    <span class="text-xs text-red-500 italic">Tanpa Paket</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <span class="bg-gray-100 text-gray-600 text-[10px] px-1.5 py-0.5 rounded uppercase font-bold tracking-wide">
                                    {{ $q->category }}
                                </span>
                                <p class="text-sm text-gray-900 mt-1 line-clamp-2">{{ $q->question_text }}</p>
                                @if($q->image_path)
                                    <span class="text-[10px] text-blue-500 flex items-center mt-1">
                                        <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                        Ada Gambar
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right space-x-2 align-top">
                                <button wire:click="edit({{ $q->id }})" class="text-indigo-600 hover:text-indigo-900 font-bold text-xs uppercase">Edit</button>
                                <button wire:click="delete({{ $q->id }})" wire:confirm="Hapus soal ini?" class="text-red-600 hover:text-red-900 font-bold text-xs uppercase">Hapus</button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="px-6 py-10 text-center text-gray-500">
                                Belum ada soal. Silakan Tambah Manual atau Import Excel.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4 px-2">{{ $questions->links() }}</div>

        @if($isModalOpen)
        <div class="fixed inset-0 z-50 overflow-y-auto">
            <div class="flex items-center justify-center min-h-screen px-4 py-4">
                <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity"></div>
                <div class="bg-white rounded-lg p-6 relative z-10 w-full max-w-2xl h-auto max-h-[90vh] overflow-y-auto shadow-xl">
                    <h3 class="text-lg font-bold mb-4 border-b pb-2">{{ $questionId ? 'Edit Soal' : 'Tambah Soal Manual' }}</h3>
                    
                    <form wire:submit.prevent="store" class="space-y-4">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold text-gray-700 uppercase">Paket Ujian</label>
                                <select wire:model="exam_session_id" class="w-full rounded border-gray-300 text-sm mt-1">
                                    <option value="">-- Pilih --</option>
                                    @foreach($sessions as $s)
                                        <option value="{{ $s->id }}">{{ $s->title }}</option>
                                    @endforeach
                                </select>
                                @error('exam_session_id') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-700 uppercase">Kategori</label>
                                <input type="text" wire:model="category" placeholder="Cth: Kardiologi" class="w-full rounded border-gray-300 text-sm mt-1">
                                @error('category') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase">Pertanyaan (Vignette)</label>
                            <textarea wire:model="question_text" rows="4" class="w-full rounded border-gray-300 text-sm mt-1"></textarea>
                            @error('question_text') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase">Gambar (Opsional)</label>
                            <input type="file" wire:model="image" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 mt-1">
                            @if ($image)
                                <img src="{{ $image->temporaryUrl() }}" class="h-20 mt-2 rounded border">
                            @elseif($image_path)
                                <img src="{{ asset('storage/'.$image_path) }}" class="h-20 mt-2 rounded border">
                            @endif
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 bg-gray-50 p-3 rounded">
                            <div><input type="text" wire:model="option_a" placeholder="Opsi A" class="w-full rounded border-gray-300 text-sm"></div>
                            <div><input type="text" wire:model="option_b" placeholder="Opsi B" class="w-full rounded border-gray-300 text-sm"></div>
                            <div><input type="text" wire:model="option_c" placeholder="Opsi C" class="w-full rounded border-gray-300 text-sm"></div>
                            <div><input type="text" wire:model="option_d" placeholder="Opsi D" class="w-full rounded border-gray-300 text-sm"></div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase">Kunci Jawaban</label>
                            <select wire:model="correct_answer" class="w-full rounded border-gray-300 text-sm mt-1">
                                <option value="">Pilih...</option>
                                <option value="a">A</option>
                                <option value="b">B</option>
                                <option value="c">C</option>
                                <option value="d">D</option>
                            </select>
                            @error('correct_answer') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase">Pembahasan</label>
                            <textarea wire:model="discussion" rows="2" class="w-full rounded border-gray-300 text-sm mt-1"></textarea>
                        </div>

                        <div class="flex justify-end gap-2 pt-2 border-t mt-2">
                            <button type="button" wire:click="$set('isModalOpen', false)" class="px-4 py-2 bg-gray-200 rounded text-sm font-medium">Batal</button>
                            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded text-sm font-bold hover:bg-blue-700">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        @endif

        @if($isImportModalOpen)
        <div class="fixed inset-0 z-50 overflow-y-auto">
            <div class="flex items-center justify-center min-h-screen px-4">
                <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity"></div>
                <div class="bg-white rounded-lg p-6 relative z-10 w-full max-w-md shadow-xl">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-bold text-gray-900">Import Soal Excel</h3>
                        <button wire:click="$set('isImportModalOpen', false)" class="text-gray-400 hover:text-gray-500">&times;</button>
                    </div>
                    
                    <form wire:submit.prevent="import">
                        
                        <div class="mb-4">
                            <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Target Paket Ujian</label>
                            <select wire:model="exam_session_id" class="w-full rounded border-gray-300 text-sm">
                                <option value="">-- Pilih Paket --</option>
                                @foreach($sessions as $s)
                                    <option value="{{ $s->id }}">{{ $s->title }}</option>
                                @endforeach
                            </select>
                            @error('exam_session_id') <span class="text-red-500 text-xs block mt-1">{{ $message }}</span> @enderror
                        </div>

                        <div class="mb-4">
                            <label class="block text-xs font-bold text-gray-700 uppercase mb-1">File Excel (.xlsx / .xls)</label>
                            <div class="flex items-center justify-center w-full">
                                <label class="flex flex-col w-full h-32 border-2 border-blue-200 border-dashed rounded cursor-pointer hover:bg-blue-50">
                                    <div class="flex flex-col items-center justify-center pt-7">
                                        <svg class="w-8 h-8 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path></svg>
                                        <p class="pt-1 text-sm tracking-wider text-gray-400 group-hover:text-blue-600">
                                            @if($importFile) {{ $importFile->getClientOriginalName() }} @else Pilih File @endif
                                        </p>
                                    </div>
                                    <input type="file" wire:model="importFile" class="opacity-0" />
                                </label>
                            </div>
                            @error('importFile') <span class="text-red-500 text-xs block mt-1">{{ $message }}</span> @enderror
                        </div>

                        <div class="bg-yellow-50 border-l-4 border-yellow-400 p-3 mb-4 rounded-r">
                            <div class="flex">
                                <div class="ml-1">
                                    <p class="text-xs text-yellow-700 font-bold">Format Kolom Excel (Baris 1 Judul, Baris 2 Data):</p>
                                    <p class="text-[10px] text-yellow-600 mt-1">
                                        Kolom A: Kategori | B: Soal | C: Opsi A | D: Opsi B | E: Opsi C | F: Opsi D | G: Kunci (a/b/c/d) | H: Pembahasan
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="flex justify-end gap-2 pt-2 border-t">
                            <button type="button" wire:click="$set('isImportModalOpen', false)" class="px-4 py-2 bg-gray-200 rounded text-sm font-medium">Batal</button>
                            <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded text-sm font-bold hover:bg-green-700 disabled:opacity-50" wire:loading.attr="disabled" wire:target="import">
                                <span wire:loading.remove wire:target="import">Upload & Import</span>
                                <span wire:loading wire:target="import">Memproses...</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        @endif

    </div>
</div>