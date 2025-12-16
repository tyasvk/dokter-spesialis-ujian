<div class="py-12 bg-gray-100 min-h-screen">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        
        <div class="mb-6">
            <h2 class="text-2xl font-bold text-gray-800">Laporan Masalah Soal</h2>
            <p class="text-gray-500">Feedback dari peserta terkait kualitas soal.</p>
        </div>

        <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Pelapor</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Masalah</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Soal Terkait</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($reports as $rpt)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4">
                                <div class="text-sm font-bold text-gray-900">{{ $rpt->user->name }}</div>
                                <div class="text-xs text-gray-500">{{ $rpt->created_at->diffForHumans() }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-2 py-1 text-xs font-bold rounded bg-red-100 text-red-800">
                                    {{ $rpt->issue_type }}
                                </span>
                                <p class="text-sm text-gray-600 mt-1 italic">"{{ $rpt->description }}"</p>
                            </td>
                            <td class="px-6 py-4">
                                <p class="text-sm text-gray-500 line-clamp-2 max-w-xs">{{ $rpt->question->question_text }}</p>
                                <a href="#" class="text-xs text-blue-600 hover:underline">ID Soal: {{ $rpt->question_id }}</a>
                            </td>
                            <td class="px-6 py-4">
                                @if($rpt->status == 'pending')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                        Pending
                                    </span>
                                @elseif($rpt->status == 'resolved')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                        Selesai
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                        Diabaikan
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right text-sm font-medium space-x-2">
                                @if($rpt->status == 'pending')
                                    <button wire:click="markAsResolved({{ $rpt->id }})" class="text-green-600 hover:text-green-900 font-bold">✓ Fix</button>
                                    <button wire:click="markAsIgnored({{ $rpt->id }})" class="text-gray-500 hover:text-gray-900">Abaikan</button>
                                @endif
                                <button wire:click="delete({{ $rpt->id }})" wire:confirm="Hapus laporan ini?" class="text-red-600 hover:text-red-900">Hapus</button>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center py-6 text-gray-500">Tidak ada laporan masuk.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="mt-4">{{ $reports->links() }}</div>
    </div>
</div>