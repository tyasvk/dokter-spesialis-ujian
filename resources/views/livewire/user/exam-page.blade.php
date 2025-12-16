<div class="min-h-screen bg-gray-50 flex flex-col" x-data="examTimer({{ $timeLeft }})">
    
    <div class="lg:hidden fixed top-0 left-0 right-0 bg-white border-b border-gray-200 z-20 px-4 py-3 flex justify-between items-center shadow-sm">
        <div>
            <span class="text-xs font-bold text-gray-500 uppercase">Sisa Waktu</span>
            <div class="text-xl font-mono font-bold text-blue-600 leading-none mt-1" x-text="formattedTime">00:00:00</div>
        </div>
        <div class="text-right">
            <span class="text-xs text-gray-500 block">Soal No.</span>
            <span class="text-lg font-bold text-gray-900">{{ $currentQuestionIndex + 1 }} <span class="text-gray-400 text-sm">/ {{ $totalQuestions }}</span></span>
        </div>
    </div>

    <div class="hidden lg:block bg-white border-b border-gray-200 px-8 py-4 mb-6">
        <div class="max-w-7xl mx-auto flex justify-between items-center">
            <div>
                <h1 class="text-xl font-bold text-gray-900 truncate max-w-md">{{ $currentQuestion->examSession->title ?? 'Ujian Berlangsung' }}</h1>
                <p class="text-sm text-gray-500 mt-1">{{ Auth::user()->name }} | PPDS CBT System</p>
            </div>
            <div class="flex items-center gap-4">
                <div class="text-right bg-blue-50 px-4 py-2 rounded-lg border border-blue-100">
                    <span class="text-xs font-bold text-blue-600 uppercase block">Sisa Waktu</span>
                    <span class="text-2xl font-mono font-bold text-blue-800" x-text="formattedTime">00:00:00</span>
                </div>
                <button wire:click="finishExam" wire:confirm="Yakin ingin mengakhiri ujian? Pastikan semua jawaban sudah terisi." class="px-4 py-2 bg-red-100 text-red-700 rounded-lg font-bold hover:bg-red-200 transition text-sm">
                    Akhiri Ujian
                </button>
            </div>
        </div>
    </div>
    
    <div class="lg:hidden h-[72px]"></div>


    <div class="flex-1 max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 py-6 lg:py-0 mb-20 lg:mb-8">
        <div class="grid grid-cols-1 lg:grid-cols-4 gap-6 h-full">
            
            <div class="lg:col-span-3 flex flex-col">
                <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden flex-1 flex flex-col">
                    
                    <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
                        <span class="text-sm font-bold text-gray-500">
                            Soal Nomor <span class="text-gray-900 text-lg ml-1">{{ $currentQuestionIndex + 1 }}</span>
                        </span>
                        @if($currentQuestion->category)
                            <span class="bg-indigo-100 text-indigo-700 text-[10px] uppercase font-bold px-2 py-1 rounded-full tracking-wider">
                                {{ $currentQuestion->category }}
                            </span>
                        @endif
                    </div>

                    <div class="p-6 overflow-y-auto flex-1">
                        <div class="prose max-w-none text-gray-800 text-base lg:text-lg leading-relaxed mb-6 font-serif">
                            {!! nl2br(e($currentQuestion->question_text)) !!}
                        </div>

                        @if($currentQuestion->image_path)
                            <div class="mb-8">
                                <img src="{{ asset('storage/' . $currentQuestion->image_path) }}" class="max-h-80 w-auto mx-auto rounded-lg border shadow-sm object-contain bg-gray-100">
                                <p class="text-center text-xs text-gray-500 mt-2 italic">Klik gambar untuk memperbesar (jika didukung browser)</p>
                            </div>
                        @endif

                        <div class="space-y-3">
                            @php 
                                $options = ['a', 'b', 'c', 'd']; 
                                $currentAnswer = $answers[$currentQuestion->id] ?? null;
                            @endphp

                            @foreach($options as $opt)
                                <label class="group flex items-start p-4 border-2 rounded-xl cursor-pointer transition-all duration-200 {{ $currentAnswer == $opt ? 'border-blue-500 bg-blue-50/50 shadow-sm ring-1 ring-blue-500' : 'border-gray-200 hover:border-blue-300 hover:bg-gray-50' }}">
                                    <div class="flex items-center h-5">
                                        <input type="radio" 
                                               name="question_{{ $currentQuestion->id }}" 
                                               value="{{ $opt }}" 
                                               wire:click="saveAnswer({{ $currentQuestion->id }}, '{{ $opt }}')"
                                               {{ $currentAnswer == $opt ? 'checked' : '' }}
                                               class="h-5 w-5 text-blue-600 border-gray-300 focus:ring-blue-500 cursor-pointer">
                                    </div>
                                    <div class="ml-4 text-base text-gray-700 group-hover:text-gray-900 leading-snug">
                                        <span class="font-bold mr-2 uppercase {{ $currentAnswer == $opt ? 'text-blue-700' : 'text-gray-500' }}">{{ $opt }}.</span>
                                        {{ $currentQuestion->{'option_'.$opt} }}
                                    </div>
                                </label>
                            @endforeach
                        </div>
                    </div>

                </div>
            </div>


            <div class="hidden lg:block lg:col-span-1 space-y-6">
                
                <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6 sticky top-6 max-h-[calc(100vh-150px)] overflow-y-auto">
                    <h3 class="font-bold text-gray-800 mb-4 text-sm uppercase tracking-wider flex justify-between items-center">
                        Navigasi Soal
                        <span class="text-xs font-normal text-gray-500 lowercase">{{ count($answers) }} dari {{ $totalQuestions }} dijawab</span>
                    </h3>
                    
                    <div class="grid grid-cols-5 gap-2">
                        @foreach($questions as $index => $q)
                            @php
                                $isAnswered = isset($answers[$q->id]);
                                $isActive = $index === $currentQuestionIndex;
                                
                                // Logic Warna Button Navigasi
                                $btnClass = 'bg-white border-2 border-gray-200 text-gray-600 hover:border-blue-300 hover:text-blue-600 hover:bg-blue-50'; // Default (Belum dijawab)
                                if ($isAnswered) $btnClass = 'bg-green-500 text-white border-2 border-green-600 font-bold'; // Sudah dijawab (Hijau)
                                if ($isActive) $btnClass = 'bg-blue-600 text-white border-2 border-blue-700 ring-2 ring-blue-200 font-bold scale-110 z-10 shadow-md'; // Sedang dibuka (Biru & Besar)
                            @endphp

                            <button wire:click="jumpToQuestion({{ $index }})" 
                                    class="w-10 h-10 flex items-center justify-center text-sm rounded-lg transition-all duration-200 {{ $btnClass }}">
                                {{ $index + 1 }}
                            </button>
                        @endforeach
                    </div>
                    
                    <div class="mt-6 pt-4 border-t border-gray-100 text-xs text-gray-500 space-y-2 font-medium">
                        <div class="flex items-center"><div class="w-3 h-3 bg-green-500 rounded-sm mr-2 border border-green-600"></div> Sudah Dijawab</div>
                        <div class="flex items-center"><div class="w-3 h-3 bg-blue-600 rounded-sm mr-2 border border-blue-700"></div> Sedang Dikerjakan</div>
                        <div class="flex items-center"><div class="w-3 h-3 bg-white border-2 border-gray-300 rounded-sm mr-2"></div> Belum Dijawab</div>
                    </div>

                </div>
            </div>

        </div>
    </div>


    <div class="lg:hidden fixed bottom-0 left-0 right-0 bg-white border-t border-gray-200 p-3 z-20 shadow-[0_-4px_6px_-1px_rgba(0,0,0,0.05)]">
        <div class="flex justify-between items-center gap-3 max-w-md mx-auto">
            
            <button wire:click="prevQuestion" 
                    class="flex-1 px-4 py-3 bg-gray-100 text-gray-700 rounded-xl hover:bg-gray-200 disabled:opacity-50 disabled:cursor-not-allowed font-bold text-sm flex items-center justify-center transition active:scale-95"
                    {{ $currentQuestionIndex == 0 ? 'disabled' : '' }}>
                <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                Prev
            </button>
            
            @if($currentQuestionIndex == $totalQuestions - 1)
                <button wire:click="finishExam" 
                        wire:confirm="Yakin ingin mengakhiri ujian? Pastikan semua jawaban sudah terisi."
                        class="flex-[2] px-4 py-3 bg-red-600 text-white rounded-xl hover:bg-red-700 font-bold text-sm shadow-md transition active:scale-95 flex items-center justify-center">
                    Selesai Ujian
                    <svg class="w-5 h-5 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                </button>
            @else
                <button wire:click="nextQuestion" 
                        class="flex-[2] px-4 py-3 bg-blue-600 text-white rounded-xl hover:bg-blue-700 font-bold text-sm shadow-md transition active:scale-95 flex items-center justify-center">
                    Next
                    <svg class="w-5 h-5 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                </button>
            @endif

            <button onclick="alert('Fitur Grid Mobile akan segera hadir!')" class="flex-none w-12 h-12 bg-gray-100 text-gray-600 rounded-xl flex items-center justify-center border border-gray-200">
                 <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
            </button>
        </div>
    </div>

</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('examTimer', (initialSeconds) => ({
            timeLeft: initialSeconds,
            formattedTime: '00:00:00',
            timerInterval: null,
            
            init() {
                if (this.timeLeft <= 0) {
                    this.formattedTime = "Waktu Habis";
                    return;
                }
                this.updateFormat();
                this.timerInterval = setInterval(() => {
                    if (this.timeLeft > 0) {
                        this.timeLeft--;
                        this.updateFormat();
                    } else {
                        clearInterval(this.timerInterval);
                        this.formattedTime = "Waktu Habis";
                        // Opsional: Auto-submit via LivewireJS
                        // Livewire.dispatch('finishExam'); 
                        // alert('Waktu Habis! Jawaban tersimpan otomatis.');
                    }
                }, 1000);
            },

            updateFormat() {
                let h = Math.floor(this.timeLeft / 3600);
                let m = Math.floor((this.timeLeft % 3600) / 60);
                let s = this.timeLeft % 60;
                // Format HH:MM:SS
                this.formattedTime = 
                    (h < 10 ? "0" + h : h) + ":" + 
                    (m < 10 ? "0" + m : m) + ":" + 
                    (s < 10 ? "0" + s : s);
            }
        }))
    })
</script>