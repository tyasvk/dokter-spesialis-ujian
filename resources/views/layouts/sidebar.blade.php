<div class="flex flex-col flex-shrink-0 w-64 text-gray-700 bg-white border-r border-gray-200 h-full">
    
    <div class="flex items-center justify-center h-16 flex-shrink-0 px-8 border-b border-gray-200 bg-blue-600">
        <a href="{{ route('dashboard') }}" class="flex items-center gap-2 text-white font-bold text-xl">
            <div class="bg-white text-blue-600 p-1.5 rounded-lg text-sm">CBT</div>
            <span>PPDS</span>
        </a>
    </div>

    <div class="flex-grow flex flex-col overflow-y-auto">
        <nav class="flex-1 px-2 py-4 space-y-1">

            <a href="{{ route('dashboard') }}" 
               class="group flex items-center px-2 py-2 text-sm font-medium rounded-md {{ request()->routeIs('dashboard') || request()->routeIs('admin.dashboard') || request()->routeIs('user.dashboard') ? 'bg-blue-50 text-blue-600' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                <svg class="mr-3 h-6 w-6 {{ request()->routeIs('dashboard') ? 'text-blue-500' : 'text-gray-400 group-hover:text-gray-500' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                Dashboard
            </a>

            @if(auth()->user()->role === 'admin')
                
                <div class="pt-4 pb-2">
                    <p class="px-2 text-xs font-semibold text-gray-400 uppercase tracking-wider">Akademik</p>
                </div>

                <a href="{{ route('admin.exam-types') }}" class="group flex items-center px-2 py-2 text-sm font-medium rounded-md {{ request()->routeIs('admin.exam-types') ? 'bg-blue-50 text-blue-600' : 'text-gray-600 hover:bg-gray-50' }}">
                    <span class="mr-3 text-lg w-6 text-center">🏷️</span> Jenis Ujian
                </a>
                <a href="{{ route('admin.sessions') }}" class="group flex items-center px-2 py-2 text-sm font-medium rounded-md {{ request()->routeIs('admin.sessions') ? 'bg-blue-50 text-blue-600' : 'text-gray-600 hover:bg-gray-50' }}">
                    <span class="mr-3 text-lg w-6 text-center">📦</span> Paket Ujian
                </a>
                <a href="{{ route('admin.questions') }}" class="group flex items-center px-2 py-2 text-sm font-medium rounded-md {{ request()->routeIs('admin.questions') ? 'bg-blue-50 text-blue-600' : 'text-gray-600 hover:bg-gray-50' }}">
                    <span class="mr-3 text-lg w-6 text-center">📝</span> Bank Soal
                </a>
                <a href="{{ route('admin.materials') }}" class="group flex items-center px-2 py-2 text-sm font-medium rounded-md {{ request()->routeIs('admin.materials') ? 'bg-blue-50 text-blue-600' : 'text-gray-600 hover:bg-gray-50' }}">
                    <span class="mr-3 text-lg w-6 text-center">📚</span> E-Library
                </a>

                <div class="pt-4 pb-2">
                    <p class="px-2 text-xs font-semibold text-gray-400 uppercase tracking-wider">Kontrol</p>
                </div>

                <a href="{{ route('admin.monitor') }}" class="group flex items-center px-2 py-2 text-sm font-medium rounded-md {{ request()->routeIs('admin.monitor') ? 'bg-blue-50 text-blue-600' : 'text-gray-600 hover:bg-gray-50' }}">
                    <span class="mr-3 text-lg w-6 text-center">📊</span> Hasil Ujian
                </a>
                <a href="{{ route('admin.logbook') }}" class="group flex items-center px-2 py-2 text-sm font-medium rounded-md {{ request()->routeIs('admin.logbook') ? 'bg-blue-50 text-blue-600' : 'text-gray-600 hover:bg-gray-50' }}">
                    <span class="mr-3 text-lg w-6 text-center">✅</span> Verifikasi Log
                </a>
                <a href="{{ route('admin.reports') }}" class="group flex items-center px-2 py-2 text-sm font-medium rounded-md {{ request()->routeIs('admin.reports') ? 'bg-blue-50 text-blue-600' : 'text-gray-600 hover:bg-gray-50' }}">
                    <span class="mr-3 text-lg w-6 text-center">🚩</span> Laporan Soal
                </a>

                <div class="pt-4 pb-2">
                    <p class="px-2 text-xs font-semibold text-gray-400 uppercase tracking-wider">Sistem</p>
                </div>

                <a href="{{ route('admin.users') }}" class="group flex items-center px-2 py-2 text-sm font-medium rounded-md {{ request()->routeIs('admin.users') ? 'bg-blue-50 text-blue-600' : 'text-gray-600 hover:bg-gray-50' }}">
                    <span class="mr-3 text-lg w-6 text-center">👥</span> User
                </a>
                <a href="{{ route('admin.announcements') }}" class="group flex items-center px-2 py-2 text-sm font-medium rounded-md {{ request()->routeIs('admin.announcements') ? 'bg-blue-50 text-blue-600' : 'text-gray-600 hover:bg-gray-50' }}">
                    <span class="mr-3 text-lg w-6 text-center">📢</span> Pengumuman
                </a>

            @endif

            @if(auth()->user()->role === 'user')
                
                <div class="pt-4 pb-2">
                    <p class="px-2 text-xs font-semibold text-gray-400 uppercase tracking-wider">Kegiatan</p>
                </div>

                <a href="{{ route('user.logbook') }}" class="group flex items-center px-2 py-2 text-sm font-medium rounded-md {{ request()->routeIs('user.logbook') ? 'bg-blue-50 text-blue-600' : 'text-gray-600 hover:bg-gray-50' }}">
                    <span class="mr-3 text-lg w-6 text-center">📝</span> Logbook Kasus
                </a>
                <a href="{{ route('user.library') }}" class="group flex items-center px-2 py-2 text-sm font-medium rounded-md {{ request()->routeIs('user.library') ? 'bg-blue-50 text-blue-600' : 'text-gray-600 hover:bg-gray-50' }}">
                    <span class="mr-3 text-lg w-6 text-center">📚</span> E-Library
                </a>
                <a href="{{ route('user.bookmarks') }}" class="group flex items-center px-2 py-2 text-sm font-medium rounded-md {{ request()->routeIs('user.bookmarks') ? 'bg-blue-50 text-blue-600' : 'text-gray-600 hover:bg-gray-50' }}">
                    <span class="mr-3 text-lg w-6 text-center">📌</span> Bookmark
                </a>

                <div class="pt-4 pb-2">
                    <p class="px-2 text-xs font-semibold text-gray-400 uppercase tracking-wider">Prestasi</p>
                </div>

                <a href="{{ route('user.leaderboard') }}" class="group flex items-center px-2 py-2 text-sm font-medium rounded-md {{ request()->routeIs('user.leaderboard') ? 'bg-blue-50 text-blue-600' : 'text-gray-600 hover:bg-gray-50' }}">
                    <span class="mr-3 text-lg w-6 text-center">🏆</span> Peringkat
                </a>

            @endif

        </nav>
    </div>

    <div class="border-t border-gray-200 p-4">
        <div class="flex items-center">
            <div class="w-8 h-8 rounded-full bg-blue-500 flex items-center justify-center text-white font-bold text-xs">
                {{ substr(auth()->user()->name, 0, 2) }}
            </div>
            <div class="ml-3">
                <p class="text-sm font-medium text-gray-700 group-hover:text-gray-900">{{ auth()->user()->name }}</p>
                <p class="text-xs font-medium text-gray-500 group-hover:text-gray-700">{{ ucfirst(auth()->user()->role) }}</p>
            </div>
        </div>
    </div>
</div>