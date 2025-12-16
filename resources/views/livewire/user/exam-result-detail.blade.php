<div class="py-12 bg-gray-50 min-h-screen">
    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
        
        <div class="bg-white overflow-hidden shadow-lg sm:rounded-xl mb-8 p-8 text-center border-t-8 {{ $examResult->score >= 70 ? 'border-green-500' : 'border-red-500' }}">
            
            <h2 class="text-2xl font-bold text-gray-800 mb-2">Evaluasi Hasil Ujian</h2>
            <p class="text-gray-500 text-sm">Detail pencapaian kompetensi Anda pada sesi ini.</p>
            
            <div class="flex justify-center items-end mt-6 mb-4">
                <span class="text-7xl font-black tracking-tighter {{ $examResult->score >= 70 ? 'text-green-600' : 'text-red-600' }}">
                    {{ round($examResult->score) }}
                </span>
                <span class="text-gray-400 text-2xl mb-3 ml-2 font-medium">/ 100</span>
            </div>

            <div class="mb-6">
                @if($examResult->score >= 70)
                    <div class="inline-flex items-center px-4 py-2 rounded-full bg-green-100 border border-green-200 text-green-800 font-bold text-sm uppercase tracking-wider shadow-sm">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        LULUS / KOMPETEN
                    </div>
                @else
                    <div class="inline-flex items-center px-4 py-2 rounded-full bg-red-100 border border-red-200 text-red-800 font-bold text-sm uppercase tracking-wider shadow-sm">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        BELUM LULUS
                    </div>
                @endif
            </div>

            <p class="text-gray-600 mb-8 font-medium">
                Anda menjawab benar <span class="font-bold text-gray-900">{{ $examResult->correct_answers }}</span> 
                dari total <span class="font-bold text-gray-900">{{ $examResult->total_questions }}</span> soal.
            </p>

            <div class="flex flex-col sm:flex-row justify-center gap-4">
                <a href="{{ route('user.dashboard') }}" class="px-6 py-3 bg-white border border-gray-300 text-gray-700 font-bold rounded-xl hover:bg-gray-50 transition shadow-sm flex items-center justify-center">
                    &larr; Kembali ke Dashboard
                </a>

                @if($examResult->score >= 70)
                    <a href="{{ route('user.certificate.download', $examResult->id) }}" target="_blank" class="px-6 py-3 bg-yellow-500 text-white font-bold rounded-xl hover:bg-yellow-600 shadow-md hover:shadow-lg transition transform hover:-translate-y-1 flex items-center justify-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                        Download Sertifikat
                    </a>
                @endif
            </div>
        </div>

        <div class="space-y-8">
            <div class="flex items-center gap-2 mb-4 px-2">
                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                <h3 class="text-xl font-bold text-gray-800">Detail Pembahasan & Bookmark</h3>
            </div>

            @foreach($examResult->answers as $index => $ans)
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl p-6 relative border-l-4 {{ $ans->is_correct ? 'border-green-500' : 'border-red-500' }}">
                    
                    <div class="flex justify-between items-start mb-4 border-b pb-3 border-gray-100">
                        <div class="flex flex-col">
                            <span class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-1">Kategori</span>
                            <span class="text-xs font-bold bg-blue-50 text-blue-700 px-2 py-1 rounded w-max">
                                {{ $ans->question->category ?? 'Umum' }}
                            </span>
                        </div>
                        @if($ans->is_correct)
                            <span class="flex items-center text-green-600 font-bold text-sm bg-green-50 px-3 py-1 rounded-full">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                BENAR
                            </span>
                        @else
                            <span class="flex items-center text-red-600 font-bold text-sm bg-red-50 px-3 py-1 rounded-full">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                SALAH
                            </span>
                        @endif
                    </div>

                    <div class="mb-6">
                        <h4 class="text-lg font-bold text-gray-900 mb-3">Soal No. {{ $index + 1 }}</h4>
                        @if($ans->question->image_url)
                            <div class="mb-4">
                                <img src="{{ $ans->question->image_url }}" class="max-h-64 rounded-lg border shadow-sm object-contain bg-gray-50">
                            </div>
                        @endif
                        <p class="text-gray-800 leading-relaxed text-base">{{ $ans->question->question_text }}</p>
                    </div>

                    <div class="grid grid-cols-1 gap-3 text-sm mb-6">
                        @foreach(['a','b','c','d'] as $opt)
                            @php
                                $text = $ans->question->{'option_'.$opt};
                                $isUserChoice = $ans->user_answer === $opt;
                                $isCorrectKey = $ans->question->correct_answer === $opt;
                                $style = "p-4 border rounded-lg flex justify-between items-center transition ";
                                if($isCorrectKey) {
                                    $style .= "bg-green-50 border-green-500 text-green-900 ring-1 ring-green-500 font-semibold shadow-sm";
                                } elseif($isUserChoice && !$isCorrectKey) {
                                    $style .= "bg-red-50 border-red-500 text-red-900 font-semibold";
                                } else {
                                    $style .= "bg-white border-gray-200 text-gray-600 opacity-80";
                                }
                            @endphp
                            <div class="{{ $style }}">
                                <div class="flex items-start">
                                    <span class="w-6 font-bold uppercase mr-2">{{ $opt }}.</span>
                                    <span>{{ $text }}</span>
                                </div>
                                @if($isUserChoice) <span class="ml-2 text-xs font-bold italic {{ $isCorrectKey ? 'text-green-700' : 'text-red-700' }}">(Jawaban Anda)</span> @endif
                            </div>
                        @endforeach
                    </div>

                    <div class="bg-blue-50 rounded-xl p-5 border border-blue-100 flex items-start gap-3 mb-4">
                        <div class="flex-shrink-0 mt-1 text-blue-500"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg></div>
                        <div>
                            <h5 class="text-sm font-bold text-blue-800 uppercase tracking-wide mb-1">Pembahasan</h5>
                            <p class="text-blue-900 text-sm leading-relaxed">{{ $ans->question->discussion ?? 'Pembahasan belum tersedia.' }}</p>
                        </div>
                    </div>

                    <div class="mt-4 pt-4 border-t border-gray-100 flex flex-wrap justify-between items-center gap-4">
                        
                        <div x-data="{ openNote: false }">
                            @php 
                                $isSaved = \App\Models\SavedQuestion::where('user_id', Auth::id())->where('question_id', $ans->question_id)->first(); 
                            @endphp

                            <div class="flex gap-4">
                                <button wire:click="toggleBookmark({{ $ans->question_id }})" class="flex items-center text-sm font-semibold transition {{ $isSaved ? 'text-yellow-600 hover:text-yellow-700' : 'text-gray-400 hover:text-yellow-500' }}">
                                    @if($isSaved)
                                        <svg class="w-5 h-5 mr-1 fill-current" viewBox="0 0 20 20"><path d="M5 4a2 2 0 012-2h6a2 2 0 012 2v14l-5-2.5L5 18V4z"/></svg> Tersimpan
                                    @else
                                        <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"></path></svg> Bookmark
                                    @endif
                                </button>

                                <button @click="openNote = !openNote" class="flex items-center text-sm font-semibold text-gray-400 hover:text-blue-500 transition">
                                    <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                    Catatan
                                </button>
                            </div>

                            <div x-show="openNote" class="mt-3 w-full sm:w-80" x-transition>
                                <textarea wire:model="noteText" class="w-full text-sm rounded-md border-gray-300 shadow-sm focus:border-blue-500" placeholder="Tulis catatan..."></textarea>
                                <div class="mt-2 flex justify-end">
                                    <button wire:click="saveNote({{ $ans->question_id }})" class="px-3 py-1 bg-blue-600 text-white text-xs font-bold rounded hover:bg-blue-700">Simpan Catatan</button>
                                </div>
                            </div>

                            @if($isSaved && $isSaved->note)
                                <div class="mt-2 text-xs text-yellow-800 bg-yellow-50 p-2 rounded border border-yellow-200 italic">"{{ $isSaved->note }}"</div>
                            @endif
                        </div>

                        <button wire:click="openReportModal({{ $ans->question_id }})" class="text-xs text-gray-400 hover:text-red-500 flex items-center transition">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                            Laporkan Masalah
                        </button>
                    </div>

                </div>
            @endforeach
        </div>
    </div>

    @if($isReportModalOpen)
    <div class="fixed inset-0 z-50 overflow-y-auto">
        <div class="flex items-center justify-center min-h-screen px-4 text-center">
            <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity"></div>
            <div class="bg-white rounded-xl text-left overflow-hidden shadow-xl transform transition-all sm:max-w-lg w-full p-6 relative z-10">
                <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center">
                    <svg class="w-6 h-6 mr-2 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    Laporkan Kesalahan Soal
                </h3>
                <form wire:submit.prevent="submitReport">
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Jenis Masalah</label>
                        <select wire:model="issue_type" class="block w-full rounded-md border-gray-300 shadow-sm focus:ring-red-500 focus:border-red-500 text-sm">
                            <option>Kunci Jawaban Salah</option>
                            <option>Typo / Salah Ketik</option>
                            <option>Gambar Tidak Muncul</option>
                            <option>Soal Membingungkan</option>
                            <option>Lainnya</option>
                        </select>
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                        <textarea wire:model="description" rows="3" class="block w-full rounded-md border-gray-300 shadow-sm focus:ring-red-500 focus:border-red-500 text-sm"></textarea>
                    </div>
                    <div class="flex justify-end gap-3 mt-6">
                        <button type="button" wire:click="closeReportModal" class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg">Batal</button>
                        <button type="submit" class="px-4 py-2 bg-red-600 text-white font-bold rounded-lg hover:bg-red-700">Kirim</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endif
</div>