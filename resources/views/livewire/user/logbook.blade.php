<div class="py-12 bg-gray-50 min-h-screen">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        
        <div class="flex flex-col md:flex-row justify-between items-center mb-6 px-4 sm:px-0">
            <div>
                <h2 class="text-3xl font-bold text-gray-900">E-Logbook Kasus</h2>
                <p class="text-gray-500">Rekapitulasi kegiatan klinis harian.</p>
            </div>
            <button wire:click="create" class="mt-4 md:mt-0 bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-lg shadow-lg flex items-center">
                <span class="text-xl mr-2">+</span> Tambah Kasus
            </button>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6 px-4 sm:px-0">
            <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex items-center justify-between">
                <div>
                    <p class="text-xs text-gray-400 uppercase font-bold">Total Kasus</p>
                    <p class="text-2xl font-bold text-gray-800">{{ $stats['total'] }}</p>
                </div>
                <div class="p-2 bg-blue-50 rounded-lg text-blue-600">🗂️</div>
            </div>
            <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex items-center justify-between">
                <div>
                    <p class="text-xs text-gray-400 uppercase font-bold">Sebagai Operator</p>
                    <p class="text-2xl font-bold text-gray-800">{{ $stats['operator'] }}</p>
                </div>
                <div class="p-2 bg-green-50 rounded-lg text-green-600">👨‍⚕️</div>
            </div>
            <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 flex items-center justify-between">
                <div>
                    <p class="text-xs text-gray-400 uppercase font-bold">Terverifikasi</p>
                    <p class="text-2xl font-bold text-gray-800">{{ $stats['verified'] }}</p>
                </div>
                <div class="p-2 bg-purple-50 rounded-lg text-purple-600">✅</div>
            </div>
        </div>

        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Pasien (RM)</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Diagnosa & Tindakan</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Peran</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Supervisor</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($logs as $log)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                {{ $log->case_date->format('d/m/Y') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="font-bold text-gray-900">{{ $log->patient_initials }}</div>
                                <div class="text-xs text-gray-500">#{{ $log->mr_number }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm font-medium text-gray-900">{{ $log->diagnosis }}</div>
                                <div class="text-xs text-blue-600">{{ $log->procedure }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                <span class="px-2 py-1 rounded text-xs font-semibold
                                    {{ $log->role == 'Operator' ? 'bg-green-100 text-green-800' : 
                                       ($log->role == 'Asisten' ? 'bg-yellow-100 text-yellow-800' : 'bg-gray-100 text-gray-800') }}">
                                    {{ $log->role }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                Dr. {{ $log->supervisor }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($log->status == 'verified')
                                    <span class="text-green-600 font-bold text-xs flex items-center">
                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg> Verified
                                    </span>
                                @elseif($log->status == 'rejected')
                                    <span class="text-red-600 font-bold text-xs">Ditolak</span>
                                @else
                                    <span class="text-yellow-600 font-bold text-xs">Pending</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center py-6 text-gray-500">Belum ada data kasus.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4 px-4 sm:px-0">{{ $logs->links() }}</div>

        @if($isModalOpen)
            <div class="fixed inset-0 z-50 overflow-y-auto">
                <div class="flex items-center justify-center min-h-screen px-4 text-center">
                    <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity"></div>
                    <div class="bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:max-w-lg w-full p-6 relative z-10">
                        <h3 class="text-lg font-bold text-gray-900 mb-4">Input Kasus Baru</h3>
                        
                        <form wire:submit.prevent="store" class="space-y-4">
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="text-xs font-bold text-gray-500">Tanggal</label>
                                    <input type="date" wire:model="case_date" class="w-full rounded border-gray-300 text-sm">
                                </div>
                                <div>
                                    <label class="text-xs font-bold text-gray-500">No. RM</label>
                                    <input type="text" wire:model="mr_number" class="w-full rounded border-gray-300 text-sm" placeholder="123456">
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="text-xs font-bold text-gray-500">Inisial Pasien</label>
                                    <input type="text" wire:model="patient_initials" class="w-full rounded border-gray-300 text-sm" placeholder="Tn. X">
                                </div>
                                <div>
                                    <label class="text-xs font-bold text-gray-500">Peran</label>
                                    <select wire:model="role" class="w-full rounded border-gray-300 text-sm">
                                        <option value="">Pilih...</option>
                                        <option>Operator</option>
                                        <option>Asisten</option>
                                        <option>Observer</option>
                                    </select>
                                </div>
                            </div>

                            <div>
                                <label class="text-xs font-bold text-gray-500">Diagnosa</label>
                                <input type="text" wire:model="diagnosis" class="w-full rounded border-gray-300 text-sm" placeholder="Contoh: Appendicitis Akut">
                            </div>

                            <div>
                                <label class="text-xs font-bold text-gray-500">Tindakan / Prosedur</label>
                                <input type="text" wire:model="procedure" class="w-full rounded border-gray-300 text-sm" placeholder="Contoh: Appendectomy Laparoscopic">
                            </div>

                            <div>
                                <label class="text-xs font-bold text-gray-500">Supervisor (Konsulen)</label>
                                <input type="text" wire:model="supervisor" class="w-full rounded border-gray-300 text-sm" placeholder="Nama Dokter Konsulen">
                            </div>

                            <div class="flex justify-end gap-2 mt-4">
                                <button type="button" wire:click="$set('isModalOpen', false)" class="px-4 py-2 bg-gray-200 rounded text-sm font-bold">Batal</button>
                                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded text-sm font-bold hover:bg-blue-700">Simpan</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>