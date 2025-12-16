<div x-data="{ open: false }" class="relative ml-3">
    
    <button @click="open = !open" class="relative p-1 rounded-full text-gray-400 hover:text-gray-500 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
        <span class="sr-only">View notifications</span>
        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
        </svg>

        @if($count > 0)
            <span class="absolute top-0 right-0 block h-2.5 w-2.5 rounded-full bg-red-500 ring-2 ring-white animate-pulse"></span>
        @endif
    </button>

    <div x-show="open" 
         @click.away="open = false"
         x-transition:enter="transition ease-out duration-100"
         x-transition:enter-start="transform opacity-0 scale-95"
         x-transition:enter-end="transform opacity-100 scale-100"
         x-transition:leave="transition ease-in duration-75"
         x-transition:leave-start="transform opacity-100 scale-100"
         x-transition:leave-end="transform opacity-0 scale-95"
         class="origin-top-right absolute right-0 mt-2 w-80 rounded-md shadow-lg bg-white ring-1 ring-black ring-opacity-5 focus:outline-none z-50">
        
        <div class="py-1">
            <div class="px-4 py-2 border-b border-gray-100 flex justify-between items-center">
                <span class="text-xs font-bold text-gray-500 uppercase">Notifikasi ({{ $count }})</span>
                @if($count > 0)
                    <button wire:click="markAllRead" class="text-xs text-blue-600 hover:underline">Tandai Baca Semua</button>
                @endif
            </div>

            @forelse($notifications as $notif)
                <button wire:click="markAsRead('{{ $notif->id }}', '{{ $notif->data['link'] }}')" class="w-full text-left px-4 py-3 hover:bg-gray-50 transition border-b border-gray-50 flex items-start">
                    <div class="flex-shrink-0 mr-3">
                        <div class="h-8 w-8 rounded-full bg-{{ $notif->data['color'] ?? 'blue' }}-100 flex items-center justify-center text-{{ $notif->data['color'] ?? 'blue' }}-600">
                            @if(($notif->data['icon'] ?? '') == 'check')
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            @else
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            @endif
                        </div>
                    </div>
                    <div>
                        <p class="text-sm font-bold text-gray-900">{{ $notif->data['title'] }}</p>
                        <p class="text-xs text-gray-500 mt-1 line-clamp-2">{{ $notif->data['message'] }}</p>
                        <p class="text-[10px] text-gray-400 mt-1">{{ $notif->created_at->diffForHumans() }}</p>
                    </div>
                </button>
            @empty
                <div class="px-4 py-6 text-center text-gray-500 text-sm">
                    Tidak ada notifikasi baru.
                </div>
            @endforelse
        </div>
    </div>
</div>