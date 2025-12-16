<div class="py-12 bg-gray-50 min-h-screen">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        
        <div class="mb-8 px-4 sm:px-0 flex flex-col sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-3xl font-bold text-gray-800">Halo, {{ Auth::user()->name }}</h2>
                <p class="text-gray-500 mt-1">Selamat datang di Dashboard Peserta.</p>
            </div>
            <div class="mt-4 sm:mt-0">
                <div class="inline-flex items-center px-4 py-2 bg-white border border-gray-200 rounded-lg shadow-sm text-sm font-medium text-gray-500">
                    <span class="relative flex h-3 w-3 mr-2">
                      <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                      <span class="relative inline-flex rounded-full h-3 w-3 bg-green-500"></span>
                    </span>
                    Status Akun: <span class="text-gray-900 font-bold ml-1">Aktif</span>
                </div>
            </div>
        </div>

        @if($announcements->count() > 0)
            <div class="mb-8 space-y-4 px-4 sm:px-0">
                @foreach($announcements as $ann)
                    @php
                        $colors = [
                            'info' => 'bg-blue-50 border-blue-200 text-blue-800',
                            'warning' => 'bg-yellow-50 border-yellow-200 text-yellow-800',
                            'danger' => 'bg-red-50 border-red-200 text-red-800',
                            'success' => 'bg-green-50 border-green-200 text-green-800',
                        ];
                        $style = $colors[$ann->type] ?? $colors['info'];
                    @endphp
                    <div class="{{ $style }} border-l-4 p-4 rounded-r shadow-sm flex items-start">
                        <div>
                            <h3 class="font-bold text-sm uppercase tracking-wide">{{ $ann->title }}</h3>
                            <p class="text-sm mt-1 leading-relaxed opacity-90">{{ $ann->content }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 px-4 sm:px-0">

            <div class="lg:col-span-2 space-y-8">
                
                <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
                    <h3 class="font-bold text-gray-800 mb-4">Analisis Penguasaan Materi</h3>
                    <div id="chart-performance" style="min-height: 300px;"></div>
                    <script>
                        document.addEventListener('livewire:initialized', () => {
                            var options = { series: [{ name: 'Akurasi (%)', data: {!! $chartScores !!} }], chart: { type: 'bar', height: 300, toolbar: { show: false } }, plotOptions: { bar: { borderRadius: 6, horizontal: true, distributed: true } }, colors: ['#3B82F6', '#10B981', '#F59E0B', '#EF4444', '#8B5CF6'], xaxis: { categories: {!! $chartCategories !!}, max: 100 } };
                            var chart = new ApexCharts(document.querySelector("#chart-performance"), options); chart.render();
                        });
                    </script>
                </div>

                <div>
                    <h3 class="font-bold text-gray-800 mb-4 text-lg flex items-center">
                        <svg class="w-6 h-6 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                        Paket Ujian Tersedia
                    </h3>
                    
                    <div class="grid grid-cols-1 gap-4">
                        @forelse($exams as $exam)
                            <div class="bg-white rounded-xl p-6 border border-gray-200 shadow-sm hover:shadow-md transition flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                                <div>
                                    <div class="flex items-center gap-2 flex-wrap">
                                        <h4 class="font-bold text-xl text-gray-900">{{ $exam->title }}</h4>
                                        
                                        @if($exam->examType)
                                            <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-{{ $exam->examType->color }}-100 text-{{ $exam->examType->color }}-800 border border-{{ $exam->examType->color }}-200">
                                                {{ $exam->examType->name }}
                                            </span>
                                        @endif
                                    </div>

                                    <p class="text-sm text-gray-500 mt-1">{{ $exam->description ?? 'Ujian kompetensi standar.' }}</p>
                                    
                                    <div class="flex items-center text-sm text-gray-500 mt-3 gap-4">
                                        <span class="flex items-center bg-gray-100 px-2 py-1 rounded text-xs font-semibold text-gray-600">
                                            {{ $exam->duration }} Menit
                                        </span>
                                        <span class="flex items-center bg-gray-100 px-2 py-1 rounded text-xs font-semibold text-gray-600">
                                            {{ $exam->questions->count() }} Soal
                                        </span>
                                    </div>
                                </div>
                                
                                <a href="{{ route('user.exam.start', $exam->id) }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-lg shadow transition w-full sm:w-auto text-center">
                                    Mulai Ujian &rarr;
                                </a>
                            </div>
                        @empty
                            <div class="p-8 bg-white border border-dashed border-gray-300 rounded-xl text-center text-gray-500">
                                Belum ada paket ujian yang aktif.
                            </div>
                        @endforelse
                    </div>
                </div>

            </div>

            <div class="lg:col-span-1 space-y-6">
                <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
                    <h3 class="font-bold text-gray-800 mb-4">Riwayat Terakhir</h3>
                    @forelse($histories as $h)
                        <a href="{{ route('user.exam.result', $h->id) }}" class="block p-3 mb-2 bg-gray-50 rounded hover:bg-blue-50 transition border border-gray-100">
                            <div class="flex justify-between">
                                <span class="text-xs text-gray-500">{{ $h->created_at->format('d M') }}</span>
                                <span class="font-bold {{ $h->score>=70?'text-green-600':'text-red-600' }}">{{ round($h->score) }}</span>
                            </div>
                            <p class="text-sm font-semibold text-gray-800 truncate">{{ $h->examSession->title ?? 'Ujian' }}</p>
                        </a>
                    @empty
                        <p class="text-gray-400 text-sm text-center">Belum ada data.</p>
                    @endforelse
                </div>

                <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
                    <h3 class="font-bold text-gray-800 mb-4">Menu Lainnya</h3>
                    <div class="space-y-3">
                        <a href="{{ route('user.logbook') }}" class="flex items-center p-3 rounded-lg bg-teal-50 text-teal-800 border border-teal-100"><span class="mr-3">📝</span> Logbook</a>
                        <a href="{{ route('user.library') }}" class="flex items-center p-3 rounded-lg bg-indigo-50 text-indigo-800 border border-indigo-100"><span class="mr-3">📚</span> E-Library</a>
                        <a href="{{ route('user.leaderboard') }}" class="flex items-center p-3 rounded-lg bg-yellow-50 text-yellow-800 border border-yellow-100"><span class="mr-3">🏆</span> Peringkat</a>
                        <a href="{{ route('user.bookmarks') }}" class="flex items-center p-3 rounded-lg bg-pink-50 text-pink-800 border border-pink-100"><span class="mr-3">📌</span> Bookmark</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>