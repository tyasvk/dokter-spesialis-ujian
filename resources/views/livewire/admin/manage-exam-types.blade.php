<div class="py-12 bg-gray-100 min-h-screen">
    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
        
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-gray-800">Master Jenis Ujian</h2>
            <button wire:click="create" class="bg-blue-600 text-white px-4 py-2 rounded-lg font-bold hover:bg-blue-700 shadow">+ Jenis Baru</button>
        </div>

        <div class="bg-white shadow-sm rounded-lg overflow-hidden">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Nama Jenis</th>
                        <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Warna Badge</th>
                        <th class="px-6 py-3 text-right text-xs font-bold text-gray-500 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($types as $t)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 font-bold">{{ $t->name }}</td>
                            <td class="px-6 py-4">
                                <span class="px-3 py-1 rounded text-xs font-bold bg-{{ $t->color }}-100 text-{{ $t->color }}-800 border border-{{ $t->color }}-200">
                                    CONTOH BADGE
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right space-x-2">
                                <button wire:click="edit({{ $t->id }})" class="text-blue-600 hover:underline">Edit</button>
                                <button wire:click="delete({{ $t->id }})" class="text-red-600 hover:underline">Hapus</button>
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
                    <div class="bg-white rounded-lg p-6 relative z-10 w-full max-w-md">
                        <h3 class="text-lg font-bold mb-4">{{ $typeId ? 'Edit' : 'Tambah' }} Jenis Ujian</h3>
                        <form wire:submit.prevent="store">
                            <div class="mb-4">
                                <label class="block text-xs font-bold text-gray-500 mb-1">Nama Jenis</label>
                                <input type="text" wire:model="name" class="w-full rounded border-gray-300" placeholder="Misal: Tryout Nasional">
                            </div>
                            <div class="mb-4">
                                <label class="block text-xs font-bold text-gray-500 mb-1">Warna Badge</label>
                                <select wire:model="color" class="w-full rounded border-gray-300">
                                    <option value="blue">Biru (Blue)</option>
                                    <option value="red">Merah (Red)</option>
                                    <option value="green">Hijau (Green)</option>
                                    <option value="yellow">Kuning (Yellow)</option>
                                    <option value="purple">Ungu (Purple)</option>
                                    <option value="gray">Abu-abu (Gray)</option>
                                </select>
                            </div>
                            <div class="flex justify-end gap-2">
                                <button type="button" wire:click="$set('isModalOpen', false)" class="px-4 py-2 bg-gray-200 rounded">Batal</button>
                                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">Simpan</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>