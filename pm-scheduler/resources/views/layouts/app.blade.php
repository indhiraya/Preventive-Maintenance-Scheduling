<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Laravel') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-gray-50 h-full overflow-hidden" x-data="{ sidebarOpen: true }">
    <div class="h-full flex overflow-hidden">
        
        @include('layouts.navigation')

        <div class="flex-1 flex flex-col min-w-0">
            
            <header class="bg-white border-b border-gray-100 px-8 py-4 flex items-center justify-between shadow-sm z-20">
                <div class="flex items-center gap-4">
                    <h2 class="text-xl font-bold text-gray-800 leading-tight">
                        {{ $header }}
                    </h2>
                </div>

                <div class="flex items-center pr-4">
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button class="flex items-center gap-3 focus:outline-none group transition">
                                <div class="text-right hidden sm:block">
                                    <p class="text-[10px] text-gray-400 font-bold uppercase tracking-wider">Hi, welcome</p>
                                    <p class="text-sm font-bold text-[#083338] group-hover:text-pm-primary">
                                        {{ Auth::user()->name }}
                                    </p>
                                </div>
                                <div class="w-10 h-10 bg-pm-primary text-white flex items-center justify-center rounded-full font-bold shadow-sm group-hover:bg-pm-dark transition">
                                    {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
                                </div>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <x-dropdown-link :href="route('profile.edit')">{{ __('Account Settings') }}</x-dropdown-link>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();" class="text-red-600">
                                    {{ __('Log Out') }}
                                </x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>
                </div>
            </header>

            <main class="flex-1 flex flex-col overflow-hidden bg-gray-50">
                {{ $slot }}
            </main>

        </div>
    </div>
</body>
</html>