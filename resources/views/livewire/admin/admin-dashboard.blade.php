<div class="min-h-screen bg-gray-50/50">
    
    <div class="bg-white border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div class="md:flex md:items-center md:justify-between">
                <div class="min-w-0 flex-1">
                    <h2 class="text-2xl font-bold leading-7 text-gray-900 sm:truncate sm:text-3xl sm:tracking-tight">
                        Dashboard Administrator
                    </h2>
                    <p class="mt-1 text-sm text-gray-500">
                        Overview statistik dan manajemen sistem CBT & Logbook PPDS.
                    </p>
                </div>
                <div class="mt-4 flex md:ml-4 md:mt-0">
                    <span class="text-sm text-gray-500 bg-gray-100 px-3 py-1 rounded-full font-medium flex items-center">
                        <span class="w-2 h-2 bg-green-500 rounded-full mr-2 animate-pulse"></span>
                        System Online
                    </span>
                </div>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        
        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4 mb-8">
            
            <div class="bg-white overflow-hidden rounded-xl shadow-sm border border-gray-100 hover:shadow-md transition duration-300">
                <div class="p-5">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="bg-indigo-100 text-indigo-600 rounded-lg p-3">
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                            </div>
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-500 truncate">Total Residen</dt>
                                <dd>
                                    <div class="text-2xl font-bold text-gray-900">{{ $stats['users'] }}</div>
                                </dd>
                            </dl>
                        </div>
                    </div>
                </div>
                <div class="bg-gray-50 px-5 py-3">
                    <div class="text-sm">
                        <a href="{{ route('admin.users') }}" class="font-medium text-indigo-700 hover:text-indigo-900">Lihat semua residen &rarr;</a>
                    </div>
                </div>
            </div>

            <div class="bg-white overflow-hidden rounded-xl shadow-sm border border-gray-100 hover:shadow-md transition duration-300">
                <div class="p-5">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="bg-blue-100 text-blue-600 rounded-lg p-3">
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                            </div>
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-500 truncate">Total Soal</dt>
                                <dd>
                                    <div class="text-2xl font-bold text-gray-900">{{ $stats['questions'] }}</div>
                                </dd>
                            </dl>
                        </div>
                    </div>
                </div>
                <div class="bg-gray-50 px-5 py-3">
                    <div class="text-sm">
                        <a href="{{ route('admin.questions') }}" class="font-medium text-blue-700 hover:text-blue-900">Kelola Bank Soal &rarr;</a>
                    </div>
                </div>
            </div>

            <div class="bg-white overflow-hidden rounded-xl shadow-sm border border-gray-100 hover:shadow-md transition duration-300 relative">
                @if($stats['pending_logs'] > 0)
                    <span class="absolute top-2 right-2 h-3 w-3">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-3 w-3 bg-red-500"></span>
                    </span>
                @endif
                <div class="p-5">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="bg-red-100 text-red-600 rounded-lg p-3">
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                            </div>
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-500 truncate">Verifikasi Logbook</dt>
                                <dd>
                                    <div class="text-2xl font-bold text-gray-900">{{ $stats['pending_logs'] }}</div>
                                </dd>
                            </dl>
                        </div>
                    </div>
                </div>
                <div class="bg-gray-50 px-5 py-3">
                    <div class="text-sm">
                        <a href="{{ route('admin.logbook') }}" class="font-medium text-red-700 hover:text-red-900">
                            {{ $stats['pending_logs'] > 0 ? 'Segera Verifikasi' : 'Semua Beres' }} &rarr;
                        </a>
                    </div>
                </div>
            </div>

            <div class="bg-white overflow-hidden rounded-xl shadow-sm border border-gray-100 hover:shadow-md transition duration-300">
                <div class="p-5">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="bg-green-100 text-green-600 rounded-lg p-3">
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </div>
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-500 truncate">Ujian Aktif</dt>
                                <dd>
                                    <div class="text-2xl font-bold text-gray-900">{{ $stats['active_exams'] }}</div>
                                </dd>
                            </dl>
                        </div>
                    </div>
                </div>
                <div class="bg-gray-50 px-5 py-3">
                    <div class="text-sm">
                        <a href="{{ route('admin.sessions') }}" class="font-medium text-green-700 hover:text-green-900">Kelola Ujian &rarr;</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <div class="lg:col-span-2">
                <div class="bg-white rounded-xl shadow-sm border border-gray-200">
                    <div class="px-6 py-5 border-b border-gray-200 flex justify-between items-center">
                        <h3 class="text-lg font-bold text-gray-900">
                            Logbook Masuk
                            <span class="ml-2 inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                Butuh Approval
                            </span>
                        </h3>
                        <a href="{{ route('admin.logbook') }}" class="text-sm text-blue-600 hover:text-blue-800 hover:underline">Lihat Semua</a>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Residen</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kegiatan</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse($recentLogs as $log)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="flex items-center">
                                                <div class="h-8 w-8 rounded-full bg-gray-200 flex items-center justify-center text-xs font-bold text-gray-600">
                                                    {{ substr($log->user->name, 0, 2) }}
                                                </div>
                                                <div class="ml-4">
                                                    <div class="text-sm font-medium text-gray-900">{{ $log->user->name }}</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="text-sm text-gray-900 font-medium">{{ $log->procedure }}</div>
                                            <div class="text-xs text-gray-500">{{ $log->diagnosis }}</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            {{ $log->case_date->format('d M') }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                            <a href="{{ route('admin.logbook') }}" class="text-blue-600 hover:text-blue-900 font-bold">Review</a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="px-6 py-10 text-center text-gray-500 text-sm">
                                            Tidak ada logbook pending saat ini.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                
                <div class="mt-8 bg-white rounded-xl shadow-sm border border-gray-200">
                    <div class="px-6 py-5 border-b border-gray-200">
                        <h3 class="text-lg font-bold text-gray-900">Ujian Aktif Saat Ini</h3>
                    </div>
                    <ul class="divide-y divide-gray-200">
                        @forelse($activeExams as $exam)
                            <li class="px-6 py-4 flex items-center justify-between hover:bg-gray-50">
                                <div>
                                    <p class="text-sm font-bold text-gray-900">{{ $exam->title }}</p>
                                    <div class="flex items-center gap-2 mt-1">
                                        @if($exam->examType)
                                            <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-{{ $exam->examType->color }}-100 text-{{ $exam->examType->color }}-800">
                                                {{ $exam->examType->name }}
                                            </span>
                                        @endif
                                        <span class="text-xs text-gray-500">{{ $exam->duration }} Menit</span>
                                    </div>
                                </div>
                                <div class="flex items-center">
                                    <span class="h-2.5 w-2.5 rounded-full bg-green-500 mr-2 animate-pulse"></span>
                                    <span class="text-xs text-green-700 font-bold">LIVE</span>
                                </div>
                            </li>
                        @empty
                             <li class="px-6 py-4 text-sm text-gray-500 text-center">Tidak ada ujian aktif.</li>
                        @endforelse
                    </ul>
                </div>
            </div>

            <div class="space-y-6">
                
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                    <h3 class="text-gray-900 font-bold text-lg mb-4">Akses Cepat</h3>
                    <div class="grid grid-cols-2 gap-4">
                        
                        <a href="{{ route('admin.questions') }}" class="flex flex-col items-center justify-center p-4 bg-blue-50 rounded-xl hover:bg-blue-100 transition text-center group border border-blue-100">
                            <span class="text-2xl mb-2 group-hover:scale-110 transition">📝</span>
                            <span class="text-xs font-bold text-blue-800">Bank Soal</span>
                        </a>

                        <a href="{{ route('admin.sessions') }}" class="flex flex-col items-center justify-center p-4 bg-green-50 rounded-xl hover:bg-green-100 transition text-center group border border-green-100">
                            <span class="text-2xl mb-2 group-hover:scale-110 transition">⏱️</span>
                            <span class="text-xs font-bold text-green-800">Paket Ujian</span>
                        </a>

                        <a href="{{ route('admin.monitor') }}" class="flex flex-col items-center justify-center p-4 bg-purple-50 rounded-xl hover:bg-purple-100 transition text-center group border border-purple-100">
                            <span class="text-2xl mb-2 group-hover:scale-110 transition">📊</span>
                            <span class="text-xs font-bold text-purple-800">Monitoring</span>
                        </a>

                        <a href="{{ route('admin.users') }}" class="flex flex-col items-center justify-center p-4 bg-orange-50 rounded-xl hover:bg-orange-100 transition text-center group border border-orange-100">
                            <span class="text-2xl mb-2 group-hover:scale-110 transition">👥</span>
                            <span class="text-xs font-bold text-orange-800">Data User</span>
                        </a>
                        
                        <a href="{{ route('admin.materials') }}" class="flex flex-col items-center justify-center p-4 bg-indigo-50 rounded-xl hover:bg-indigo-100 transition text-center group border border-indigo-100">
                            <span class="text-2xl mb-2 group-hover:scale-110 transition">📚</span>
                            <span class="text-xs font-bold text-indigo-800">E-Library</span>
                        </a>

                        <a href="{{ route('admin.announcements') }}" class="flex flex-col items-center justify-center p-4 bg-pink-50 rounded-xl hover:bg-pink-100 transition text-center group border border-pink-100">
                            <span class="text-2xl mb-2 group-hover:scale-110 transition">📢</span>
                            <span class="text-xs font-bold text-pink-800">Info</span>
                        </a>

                    </div>
                </div>

                <div class="bg-gradient-to-br from-gray-800 to-gray-900 rounded-xl shadow-lg p-6 text-white relative overflow-hidden">
                    <div class="relative z-10">
                        <h4 class="font-bold text-lg mb-2">Panel Admin</h4>
                        <p class="text-gray-300 text-sm mb-4">Pastikan untuk rutin mengecek logbook dan feedback laporan soal.</p>
                        <a href="{{ route('admin.reports') }}" class="inline-block bg-white text-gray-900 text-xs font-bold px-4 py-2 rounded-lg hover:bg-gray-100 transition">
                            Cek Laporan Soal
                        </a>
                    </div>
                    <div class="absolute right-0 bottom-0 opacity-10">
                        <svg class="w-32 h-32" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-6h2v6zm0-8h-2V7h2v2z"/></svg>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>