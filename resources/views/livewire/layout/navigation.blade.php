<?php

use App\Livewire\Actions\Logout;
use Livewire\Volt\Component;

new class extends Component
{
    /**
     * Log the current user out of the application.
     */
    public function logout(Logout $logout): void
    {
        $logout();
        $this->redirect('/', navigate: true);
    }
}; ?>

<nav x-data="{ open: false }" class="bg-white border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" wire:navigate>
                        <div class="flex items-center gap-2">
                            <div class="bg-blue-600 text-white p-1.5 rounded-lg font-bold text-lg">CBT</div>
                            <span class="font-bold text-gray-700 hidden md:block">PPDS</span>
                        </div>
                    </a>
                </div>

                <div class="hidden space-x-8 sm:-my-px sm:ml-10 sm:flex">
                    
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard') || request()->routeIs('admin.dashboard') || request()->routeIs('user.dashboard')" wire:navigate>
                        {{ __('Dashboard') }}
                    </x-nav-link>

                    @if(auth()->user()->role === 'admin')
                        
                        <div class="hidden sm:flex sm:items-center">
                            <x-dropdown align="right" width="48">
                                <x-slot name="trigger">
                                    <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition ease-in-out duration-150">
                                        <div>Akademik</div>
                                        <div class="ml-1">
                                            <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                            </svg>
                                        </div>
                                    </button>
                                </x-slot>
                                <x-slot name="content">
                                    <div class="px-4 py-2 text-xs text-gray-400 font-bold uppercase">Manajemen Ujian</div>
                                    <x-dropdown-link :href="route('admin.exam-types')" wire:navigate>{{ __('Jenis Ujian') }}</x-dropdown-link>
                                    <x-dropdown-link :href="route('admin.sessions')" wire:navigate>{{ __('Paket Ujian') }}</x-dropdown-link>
                                    <x-dropdown-link :href="route('admin.questions')" wire:navigate>{{ __('Bank Soal') }}</x-dropdown-link>
                                    <div class="border-t border-gray-100 my-1"></div>
                                    <div class="px-4 py-2 text-xs text-gray-400 font-bold uppercase">Materi</div>
                                    <x-dropdown-link :href="route('admin.materials')" wire:navigate>{{ __('E-Library') }}</x-dropdown-link>
                                </x-slot>
                            </x-dropdown>
                        </div>

                        <div class="hidden sm:flex sm:items-center">
                            <x-dropdown align="right" width="48">
                                <x-slot name="trigger">
                                    <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition ease-in-out duration-150">
                                        <div>Kontrol</div>
                                        <div class="ml-1">
                                            <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                            </svg>
                                        </div>
                                    </button>
                                </x-slot>
                                <x-slot name="content">
                                    <x-dropdown-link :href="route('admin.monitor')" wire:navigate>{{ __('Hasil Ujian') }}</x-dropdown-link>
                                    <x-dropdown-link :href="route('admin.logbook')" wire:navigate>{{ __('Verifikasi Log') }}</x-dropdown-link>
                                    <x-dropdown-link :href="route('admin.reports')" wire:navigate>{{ __('Laporan Soal') }}</x-dropdown-link>
                                </x-slot>
                            </x-dropdown>
                        </div>

                        <x-nav-link :href="route('admin.users')" :active="request()->routeIs('admin.users')" wire:navigate>
                            {{ __('Users') }}
                        </x-nav-link>
                        
                        <x-nav-link :href="route('admin.announcements')" :active="request()->routeIs('admin.announcements')" wire:navigate>
                            {{ __('Info') }}
                        </x-nav-link>

                    @endif

                    @if(auth()->user()->role === 'user')
                        
                        <x-nav-link :href="route('user.library')" :active="request()->routeIs('user.library')" wire:navigate>
                            {{ __('Materi') }}
                        </x-nav-link>
                        
                        <x-nav-link :href="route('user.logbook')" :active="request()->routeIs('user.logbook')" wire:navigate>
                            {{ __('Logbook') }}
                        </x-nav-link>

                        <x-nav-link :href="route('user.leaderboard')" :active="request()->routeIs('user.leaderboard')" wire:navigate>
                            {{ __('Peringkat') }}
                        </x-nav-link>

                        <x-nav-link :href="route('user.bookmarks')" :active="request()->routeIs('user.bookmarks')" wire:navigate>
                            {{ __('Bookmark') }}
                        </x-nav-link>

                    @endif

                </div>
            </div>

            <div class="hidden sm:flex sm:items-center sm:ml-6">
                
                @livewire('shared.notification-bell')

                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition ease-in-out duration-150 ml-2">
                            <div x-data="{{ json_encode(['name' => auth()->user()->name]) }}" x-text="name" x-on:profile-updated.window="name = $event.detail.name"></div>

                            <div class="ml-1">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        @if(auth()->user()->role === 'user')
                            <x-dropdown-link :href="route('user.settings')" wire:navigate>
                                {{ __('Pengaturan Akun') }}
                            </x-dropdown-link>
                        @endif

                        <x-dropdown-link :href="route('profile')" wire:navigate>
                            {{ __('Profile Developer') }}
                        </x-dropdown-link>

                        <button wire:click="logout" class="w-full text-left">
                            <x-dropdown-link>
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                        </button>
                    </x-slot>
                </x-dropdown>
            </div>

            <div class="-mr-2 flex items-center sm:hidden">
                <div class="mr-2">
                    @livewire('shared.notification-bell')
                </div>

                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 focus:text-gray-500 transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden">
        <div class="pt-2 pb-3 space-y-1">
            
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" wire:navigate>
                {{ __('Dashboard') }}
            </x-responsive-nav-link>

            @if(auth()->user()->role === 'admin')
                <div class="pt-2 pb-1 border-t border-gray-100">
                    <div class="px-4 text-xs font-bold text-gray-400 uppercase">Akademik & Ujian</div>
                </div>
                <x-responsive-nav-link :href="route('admin.exam-types')" :active="request()->routeIs('admin.exam-types')" wire:navigate class="pl-8 text-sm">
                    {{ __('Jenis Ujian') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.sessions')" :active="request()->routeIs('admin.sessions')" wire:navigate class="pl-8 text-sm">
                    {{ __('Paket Ujian') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.questions')" :active="request()->routeIs('admin.questions')" wire:navigate class="pl-8 text-sm">
                    {{ __('Bank Soal') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.materials')" :active="request()->routeIs('admin.materials')" wire:navigate class="pl-8 text-sm">
                    {{ __('E-Library') }}
                </x-responsive-nav-link>

                <div class="pt-2 pb-1 border-t border-gray-100 mt-2">
                    <div class="px-4 text-xs font-bold text-gray-400 uppercase">Kontrol & Monitoring</div>
                </div>
                <x-responsive-nav-link :href="route('admin.monitor')" :active="request()->routeIs('admin.monitor')" wire:navigate class="pl-8 text-sm">
                    {{ __('Hasil Ujian') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.logbook')" :active="request()->routeIs('admin.logbook')" wire:navigate class="pl-8 text-sm">
                    {{ __('Verifikasi Log') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.reports')" :active="request()->routeIs('admin.reports')" wire:navigate class="pl-8 text-sm">
                    {{ __('Laporan Soal') }}
                </x-responsive-nav-link>
                
                <div class="pt-2 pb-1 border-t border-gray-100 mt-2">
                    <div class="px-4 text-xs font-bold text-gray-400 uppercase">Sistem</div>
                </div>
                <x-responsive-nav-link :href="route('admin.users')" :active="request()->routeIs('admin.users')" wire:navigate class="pl-8 text-sm">
                    {{ __('Manajemen User') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.announcements')" :active="request()->routeIs('admin.announcements')" wire:navigate class="pl-8 text-sm">
                    {{ __('Pengumuman') }}
                </x-responsive-nav-link>
            @endif

            @if(auth()->user()->role === 'user')
                <x-responsive-nav-link :href="route('user.library')" :active="request()->routeIs('user.library')" wire:navigate>
                    {{ __('Materi Belajar') }}
                </x-responsive-nav-link>
                
                <x-responsive-nav-link :href="route('user.logbook')" :active="request()->routeIs('user.logbook')" wire:navigate>
                    {{ __('Logbook Kasus') }}
                </x-responsive-nav-link>

                <x-responsive-nav-link :href="route('user.leaderboard')" :active="request()->routeIs('user.leaderboard')" wire:navigate>
                    {{ __('Peringkat Nasional') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('user.bookmarks')" :active="request()->routeIs('user.bookmarks')" wire:navigate>
                    {{ __('Bookmark & Catatan') }}
                </x-responsive-nav-link>
            @endif

        </div>

        <div class="pt-4 pb-1 border-t border-gray-200">
            <div class="px-4">
                <div class="font-medium text-base text-gray-800" x-data="{{ json_encode(['name' => auth()->user()->name]) }}" x-text="name" x-on:profile-updated.window="name = $event.detail.name"></div>
                <div class="font-medium text-sm text-gray-500">{{ auth()->user()->email }}</div>
            </div>

            <div class="mt-3 space-y-1">
                @if(auth()->user()->role === 'user')
                    <x-responsive-nav-link :href="route('user.settings')" wire:navigate>
                        {{ __('Pengaturan Akun') }}
                    </x-responsive-nav-link>
                @endif
                
                <x-responsive-nav-link :href="route('profile')" wire:navigate>
                    {{ __('Profile Developer') }}
                </x-responsive-nav-link>

                <button wire:click="logout" class="w-full text-left">
                    <x-responsive-nav-link>
                        {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </button>
            </div>
        </div>
    </div>
</nav>