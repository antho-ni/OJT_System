<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ $title ?? 'Student Dashboard' }} · OJT System</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <!-- Custom scrollbar for sidebar -->
        <style>
            .sidebar-scroll::-webkit-scrollbar { width: 4px; }
            .sidebar-scroll::-webkit-scrollbar-track { background: transparent; }
            .sidebar-scroll::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.15); border-radius: 2px; }
        </style>
    </head>
    <body class="font-sans antialiased bg-[#f0f5f0] min-h-screen">

        <!-- Top Navigation removed for student dashboard -->

        <div class="flex min-h-[calc(100vh-4rem)]">

            <!-- ============================================
                 LEFT SIDEBAR (hidden on mobile, shows as overlay)
                 ============================================ -->
            <aside id="student-sidebar"
                   class="bg-[#006633] text-white flex flex-col border-r border-[#004d26] hidden lg:flex lg:w-64 sidebar-scroll z-20">

                <!-- School / App Header -->
                <div class="px-6 py-6 border-b border-[#004d26]">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 bg-white rounded bg-[#004d26] flex items-center justify-center">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-sm font-semibold text-white leading-tight">OJT System</h3>
                            <p class="text-xs text-[#bfe3bf] leading-tight">Student Portal</p>
                        </div>
                    </div>
                </div>

                <!-- Navigation Links -->
                <nav class="flex-1 py-4 overflow-y-auto">
                    @include('components.student.sidebar', ['activePage' => $activePage ?? 'dashboard'])
                </nav>

                <!-- Bottom: User profile -->
                <div class="px-6 py-4 border-t border-[#004d26] bg-[#004d26]">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-[#bfe3bf] flex items-center justify-center text-[#006633] font-bold text-sm">
                            {{ strtoupper(substr(Auth::user()->first_name, 0, 1) . substr(Auth::user()->last_name, 0, 1)) }}
                        </div>
                        <div>
                            <p class="text-sm font-medium text-white">{{ Auth::user()->first_name }} {{ Auth::user()->last_name }}</p>
                            <p class="text-xs text-[#bfe3bf]">{{ Auth::user()->role }}</p>
                        </div>
                    </div>
                    <div class="mt-3 pt-3 border-t border-[#1a4d2e]">
                        <a href="{{ route('logout') }}"
                           class="w-full flex items-center gap-2 text-xs text-[#bfe3bf] hover:text-white transition-colors"
                           onclick="event.preventDefault(); const f = document.getElementById('logout-form'); f.querySelector('input[name=\"_token\"]').value = document.querySelector('meta[name=\"csrf-token\"]').content; f.submit();">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 013-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                            </svg>
                            Log out
                        </a>
                    </div>
                </div>
            </aside>

            <!-- Logout form (hidden) -->
            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
                @csrf
            </form>

            <!-- Mobile sidebar overlay backdrop -->
            <div class="lg:hidden fixed inset-0 z-40 hidden" x-data="{ open: false }" @click.away="open = false">
                <div class="fixed inset-0 bg-black/60" :class="open ? 'block' : 'hidden'"></div>

                <div class="fixed inset-y-0 left-0 z-50 w-64 bg-[#006633] text-white transform transition-transform duration-300"
                     :class="open ? 'translate-x-0' : '-translate-x-full'">
                    <div class="flex items-center justify-between px-6 py-4 border-b border-[#004d26]">
                        <span class="font-semibold text-white">Menu</span>
                        <button @click="open = false" class="text-white">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>
                    <nav class="p-4 space-y-2">
                        @include('components.student.sidebar-mobile-links', ['activePage' => $activePage ?? 'dashboard'])
                    </nav>
                    <div class="px-6 py-4 border-t border-[#004d26] mt-4">
                           <a href="{{ route('logout') }}"
                              class="flex items-center gap-2 text-xs text-[#bfe3bf] hover:text-white"
                              onclick="event.preventDefault(); const f = document.getElementById('logout-form'); f.querySelector('input[name=\"_token\"]').value = document.querySelector('meta[name=\"csrf-token\"]').content; f.submit();">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 013-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                            </svg>
                            Log out
                        </a>
                    </div>
                </div>
            </div>

            <!-- ============================================
                 MAIN COLUMN + RIGHT WIDGETS COLUMN
                 ============================================ -->
            <div class="flex-1 overflow-y-auto p-4 lg:p-6 min-h-0">
                <div class="grid lg:grid-cols-12 gap-6 min-h-0">
                    <!-- Main Content Column (existing cards) -->
                    <main class="col-span-12 lg:col-span-8 space-y-6 min-h-0">
                        @yield('content')
                    </main>

                    <!-- Right Widgets Column -->
                    <aside class="col-span-12 lg:col-span-4 space-y-6 min-h-0">
                        @yield('widgets')
                    </aside>
                </div>
            </div>
        </div>

        <!-- Mobile hamburger menu button -->
        <div class="lg:hidden fixed top-4 left-4 z-50">
            <button @click="open = true" class="bg-[#006633] text-white p-3 rounded-lg shadow-lg">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                </svg>
            </button>
        </div>

    </body>
</html>
