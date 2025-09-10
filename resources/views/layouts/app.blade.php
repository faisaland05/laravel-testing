<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>
        
        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}" />

        {{-- <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script> --}}
        {{-- <script src="https://cdn.tailwindcss.com"></script> --}}

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        {{-- @livewireStyles --}}
    </head>

    <body class="bg-gray-100"
        x-data="{ collapsed: window.innerWidth >= 768 ? false : true, mobileOpen: false, dropdown:false }"
        @resize.window="if (window.innerWidth < 768) { collapsed = true; mobileOpen = false }">

        <!-- Mobile overlay -->
        <div x-show="mobileOpen" class="fixed inset-0 bg-black/50 z-30 md:hidden" @click="mobileOpen=false"></div>

        <!-- ===== Left: FIXED Sidebar (column 1) ===== -->
        <aside
            class="fixed inset-y-0 left-0 z-40 h-screen w-64 bg-blue-700 text-white overflow-y-auto transition-all duration-300 transform -translate-x-full md:translate-x-0"
            :class="[
            collapsed ? 'md:w-16' : 'md:w-64',
            mobileOpen ? 'translate-x-0' : ''
            ]"
        >
            @include('layouts.inc.side_nav')
        </aside>

        <!-- ===== Right: BODY (column 2) ===== -->
        <div class="min-h-screen transition-all duration-300 md:pl-0" :class="collapsed ? 'md:ml-16' : 'md:ml-64'">
            {{-- @yield('content') --}}
            @include('layouts.inc.admin_top_message')

            {{ $slot ?? '' }}
            @yield('content')

            <!-- Page content -->
            {{-- <main class="p-4 md:p-6">
                <div class="bg-white rounded-lg shadow p-6 min-h-[800px]">
                    <p class="text-gray-700">Your content goes here…</p>
                </div>
            </main> --}}
        </div>

        
        {{-- FIXED SURVEY BUTTON --}}
        @if ( !request()->routeIs('survey.*') )
            <a href="" title="Create New Sample" class="fixed bottom-5 right-5 p-5 rounded-full bg-blue-600 text-white shadow-lg hover:opacity-100 transition-colors opacity-50">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="size-20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 1 0 0-16 8 8 0 0 0 0 16Zm.75-11.25a.75.75 0 0 0-1.5 0v2.5h-2.5a.75.75 0 0 0 0 1.5h2.5v2.5a.75.75 0 0 0 1.5 0v-2.5h2.5a.75.75 0 0 0 0-1.5h-2.5v-2.5Z" clip-rule="evenodd" />
                </svg>
            </a>
        @endif
        
        <!-- Add this inside <body> -->
        <button id="pwa-install-btn" style="display:none; position: fixed; bottom: 20px; right: 20px; padding: 10px 20px; background-color: #007bff; color: white; border: none; border-radius: 8px; z-index: 1000;">
        Install App
        </button>
        
        

        @stack('scripts')
    </body>    
</html>
