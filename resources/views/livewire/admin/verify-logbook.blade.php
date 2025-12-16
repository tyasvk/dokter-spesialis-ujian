<div class="py-12 bg-gray-100 min-h-screen">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">Verifikasi Logbook Residen</h2>
        
        <div class="bg-white shadow-sm rounded-lg overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Residen</th>
                        <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Kasus</th>
                        <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Detail</th>
                        <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase">Status</th>
                        <th class="px-6 py-3 text-right text-xs font-bold text-gray-500 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($logs as $log)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4">
                                <div class="font-bold text-gray-900">{{ $log->user->name }}</div>
                                <div class="text-xs text-gray-500">{{ $log->case_date->format('d M Y') }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm font-medium">{{ $log->diagnosis }}</div>
                                <div class="text-xs text-blue-600">{{ $log->procedure }} ({{ $log->role }})</div>
                            </td>
                            <td class="px-6 py-4 text-xs text-gray-500">
                                <p>Pasien: {{ $log->patient_initials }} (RM: {{ $log->mr_number }})</p>
                                <p>Supv: {{ $log->supervisor }}</p>
                            </td>
                            <td class="px-6 py-4">
                                @if($log->status == 'pending')
                                    <span class="bg-yellow-100 text-yellow-800 text-xs px-2 py-1 rounded font-bold">Butuh Verifikasi</span>
                                @elseif($log->status == 'verified')
                                    <span class="bg-green-100 text-green-800 text-xs px-2 py-1 rounded font-bold">OK</span>
                                @else
                                    <span class="bg-red-100 text-red-800 text-xs px-2 py-1 rounded font-bold">Ditolak</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right space-x-2">
                                @if($log->status == 'pending')
                                    <button wire:click="verify({{ $log->id }})" class="text-green-600 font-bold hover:underline">Terima</button>
                                    <button wire:click="reject({{ $log->id }})" class="text-red-600 hover:underline">Tolak</button>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $logs->links() }}</div>
    </div>
</div>