<div class="py-12 bg-gray-50 min-h-screen">
    <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
        
        <div class="text-center mb-10">
            <h2 class="text-3xl font-extrabold text-gray-900">Peringkat Nasional</h2>
            <p class="mt-2 text-gray-600">Top 10 Calon Dokter Spesialis dengan Skor Tertinggi</p>
        </div>

        <div class="bg-white overflow-hidden shadow-xl sm:rounded-2xl border border-gray-100">
            
            <div class="bg-blue-600 p-6 text-white flex justify-between items-center">
                <div class="flex items-center">
                    <div class="h-12 w-12 rounded-full bg-white text-blue-600 flex items-center justify-center font-bold text-xl mr-4 border-4 border-blue-400">
                        {{ substr(Auth::user()->name, 0, 1) }}
                    </div>
                    <div>
                        <h4 class="font-bold text-lg">{{ Auth::user()->name }}</h4>
                        <p class="text-blue-100 text-sm">Peringkat Anda saat ini</p>
                    </div>
                </div>
                <div class="text-right">
                    <span class="block text-3xl font-black">#{{ $myRank }}</span>
                </div>
            </div>

            <div class="p-6">
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="text-left text-xs font-semibold tracking-wide text-gray-500 uppercase border-b bg-gray-50">
                                <th class="px-4 py-3">Rank</th>
                                <th class="px-4 py-3">Nama Dokter</th>
                                <th class="px-4 py-3">Skor Tertinggi</th>
                                <th class="px-4 py-3">Waktu Ujian</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach($leaders as $index => $leader)
                                @php $rank = $index + 1; @endphp
                                <tr class="hover:bg-gray-50 transition {{ $leader->user_id == auth()->id() ? 'bg-yellow-50' : '' }}">
                                    <td class="px-4 py-4">
                                        @if($rank == 1)
                                            <span class="text-2xl">🥇</span>
                                        @elseif($rank == 2)
                                            <span class="text-2xl">🥈</span>
                                        @elseif($rank == 3)
                                            <span class="text-2xl">🥉</span>
                                        @else
                                            <span class="font-bold text-gray-500 ml-2">#{{ $rank }}</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-4">
                                        <div class="flex items-center">
                                            <div class="mr-3">
                                                <p class="font-bold text-gray-900">{{ $leader->user->name }}</p>
                                                @if($leader->user_id == auth()->id())
                                                    <span class="text-xs text-blue-600 font-bold">(Anda)</span>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-4 py-4">
                                        <span class="inline-flex px-3 py-1 font-bold leading-5 text-green-700 bg-green-100 rounded-full text-lg">
                                            {{ round($leader->score) }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-4 text-sm text-gray-500">
                                        {{ $leader->created_at->diffForHumans() }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        
    </div>
</div>