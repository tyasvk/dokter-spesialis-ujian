<div class="py-12 bg-gray-100 min-h-screen">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-gray-800">Papan Pengumuman</h2>
            <button wire:click="create" class="bg-blue-600 text-white px-4 py-2 rounded-lg font-bold hover:bg-blue-700 shadow">+ Buat Info</button>
        </div>

        <div class="bg-white shadow-sm rounded-lg overflow-hidden">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Judul & Isi</th>
                        <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Tipe</th>
                        <th class="px-6 py-3 text-right text-xs font-bold text-gray-500 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($announcements as $ann)
                        <tr>
                            <td class="px-6 py-4">
                                <button wire:click="toggleStatus({{ $ann->id }})" class="px-2 py-1 rounded text-xs font-bold {{ $ann->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                    {{ $ann->is_active ? 'Aktif' : 'Non-Aktif' }}
                                </button>
                            </td>
                            <td class="px-6 py-4">
                                <div class="font-bold text-gray-900">{{ $ann->title }}</div>
                                <div class="text-sm text-gray-500">{{ Str::limit($ann->content, 50) }}</div>
                                <div class="text-xs text-gray-400 mt-1">{{ $ann->created_at->format('d M Y') }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="uppercase text-xs font-bold px-2 py-1 rounded
                                    @if($ann->type == 'info') bg-blue-100 text-blue-800
                                    @elseif($ann->type == 'warning') bg-yellow-100 text-yellow-800
                                    @elseif($ann->type == 'danger') bg-red-100 text-red-800
                                    @elseif($ann->type == 'success') bg-green-100 text-green-800
                                    @endif">
                                    {{ $ann->type }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right space-x-2">
                                <button wire:click="edit({{ $ann->id }})" class="text-blue-600 hover:underline">Edit</button>
                                <button wire:click="delete({{ $ann->id }})" wire:confirm="Hapus info ini?" class="text-red-600 hover:underline">Hapus</button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if($isModalOpen)
            <div class="fixed inset-0 z-50 overflow-y-auto">
                <div class="flex items-center justify-center min-h-screen px-4">
                    <div class="fixed inset-0 bg-gray-500 bg-opacity-75"></div>
                    <div class="bg-white rounded-lg p-6 relative z-10 w-full max-w-lg">
                        <h3 class="text-lg font-bold mb-4">Form Pengumuman</h3>
                        <div class="space-y-4">
                            <div>
                                <label class="text-xs font-bold text-gray-500">Judul</label>
                                <input type="text" wire:model="title" class="w-full rounded border-gray-300">
                            </div>
                            <div>
                                <label class="text-xs font-bold text-gray-500">Tipe Banner</label>
                                <select wire:model="type" class="w-full rounded border-gray-300">
                                    <option value="info">Info (Biru)</option>
                                    <option value="warning">Peringatan (Kuning)</option>
                                    <option value="danger">Penting/Bahaya (Merah)</option>
                                    <option value="success">Berita Bagus (Hijau)</option>
                                </select>
                            </div>
                            <div>
                                <label class="text-xs font-bold text-gray-500">Isi Pengumuman</label>
                                <textarea wire:model="content" rows="4" class="w-full rounded border-gray-300"></textarea>
                            </div>
                            <div class="flex justify-end gap-2">
                                <button wire:click="$set('isModalOpen', false)" class="px-4 py-2 bg-gray-200 rounded">Batal</button>
                                <button wire:click="store" class="px-4 py-2 bg-blue-600 text-white rounded">Simpan</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>