<aside 
    :class="sidebarOpen ? 'w-64' : 'w-20'" 
    class="bg-pm-primary text-white flex flex-col shadow-xl min-h-screen transition-all duration-300 ease-in-out border-r border-white/10">
    
    <div class="p-6 flex items-center gap-4 overflow-hidden">
        <button @click="sidebarOpen = !sidebarOpen" 
            class="bg-pm-dark/30 text-white hover:bg-pm-dark/50 p-2 rounded-lg transition-all flex-shrink-0 shadow-inner">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
            </svg>
        </button>

        <span x-show="sidebarOpen" x-transition.opacity class="text-xl font-black text-white tracking-wider whitespace-nowrap">
            PM System
        </span>
    </div>

    <nav class="flex-1 px-4 space-y-2 mt-6 overflow-hidden">
        <p x-show="sidebarOpen" class="px-4 text-[10px] font-bold text-white/60 uppercase tracking-widest mb-4">
            Menu Utama
        </p>
        
        <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
            </svg>
            <span x-show="sidebarOpen" x-transition.opacity class="ml-3 whitespace-nowrap">{{ __('Dashboard') }}</span>
        </x-nav-link>

        <x-nav-link :href="route('maintenance.show')" :active="request()->routeIs('maintenance.show')">
            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
            </svg>
            <span x-show="sidebarOpen" x-transition.opacity class="ml-3 whitespace-nowrap">{{ __('History') }}</span>
        </x-nav-link>

        <x-nav-link :href="route('next_pm.index')" :active="request()->routeIs('next_pm.index')">
            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
            </svg>
            <span x-show="sidebarOpen" x-transition.opacity class="ml-3 whitespace-nowrap">{{ __('Next PM') }}</span>
        </x-nav-link>
    </nav>

    <div class="p-4 border-t border-white/10">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="flex items-center w-full px-4 py-2 text-sm text-white/70 hover:text-white transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                </svg>
                <span x-show="sidebarOpen" class="ml-3">Keluar</span>
            </button>
        </form>
    </div>
</aside>