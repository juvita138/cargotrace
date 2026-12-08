<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'CargoTrace - Global Visibility & Tracking')</title>

    <!-- Google Fonts: Plus Jakarta Sans / Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind CSS Play CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'Inter', 'sans-serif'],
                    },
                    colors: {
                        pastel: {
                            lavender: '#E9D8FD',
                            lilac: '#D6BCFA',
                            purple: '#B794F4',
                            violet: '#9F7AEA',
                            plum: '#553C9A',
                            dark: '#322659',
                            surface: '#FAF7FD',
                        }
                    }
                }
            }
        }
    </script>

    <!-- Leaflet.js CSS & JS for OpenStreetMap -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

    <!-- Chart.js CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        .leaflet-container {
            font-family: inherit;
        }
        /* Custom pastel scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #F7F5FE;
        }
        ::-webkit-scrollbar-thumb {
            background: #D8B4FE;
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #C084FC;
        }
    </style>
    @stack('styles')
    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-sA+e2QvJ+Ol3c3B+1luXFMurRtpN+V6w35pTq9/+c2M=" crossorigin="" />
    </head>
<body class="bg-[#FAF7FD] text-slate-800 min-h-screen font-sans antialiased selection:bg-purple-200 selection:text-purple-900">

    <div class="min-h-screen flex flex-col md:flex-row overflow-hidden">

        @auth
        <!-- Mobile Backdrop Overlay -->
        <div id="sidebarBackdrop" onclick="toggleSidebar()" class="fixed inset-0 bg-purple-950/50 backdrop-blur-sm z-40 hidden md:hidden transition-opacity"></div>

        <!-- SIDEBAR NAVIGATION (Pastel Dominan Ungu di Samping) -->
        <aside id="sidebar" class="fixed inset-y-0 left-0 transform -translate-x-full md:translate-x-0 md:sticky top-0 h-screen w-64 md:w-72 bg-gradient-to-b from-[#2E1848] via-[#3E235D] to-[#4F2C74] text-white flex flex-col justify-between z-50 flex-shrink-0 border-r border-purple-400/20 shadow-2xl md:shadow-lg shadow-purple-950/20 transition-transform duration-300 ease-in-out">

            <!-- Top Sidebar: Brand & Menu -->
            <div class="flex flex-col flex-grow overflow-y-auto">
                <!-- Brand Header -->
                    <div class="p-6 border-b border-purple-400/20 flex items-center justify-between">
                        <a href="{{ route('dashboard') }}" class="flex items-center space-x-3 group">
                            <div class="w-10 h-10 rounded-2xl bg-gradient-to-tr from-purple-400 to-indigo-300 flex items-center justify-center font-extrabold text-white shadow-md shadow-purple-950/30 tracking-wider group-hover:scale-105 transition-transform">
                                CT
                            </div>
                            <div class="flex flex-col">
                                <span class="text-lg font-black tracking-tight text-white leading-tight">CargoTrace</span>
                                <span class="text-[10px] text-purple-200/80 font-semibold uppercase tracking-wider">Global Visibility</span>
                            </div>
                        </a>

                        {{-- Logout removed from top sidebar --}}
                {{-- Duplicate brand header removed --}}
                    {{-- Header logout duplicate removed --}}

                    <!-- Mobile Close Button -->
                    <button type="button" onclick="toggleSidebar()" class="md:hidden text-purple-200 hover:text-white p-1 rounded-lg">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

                <!-- Navigation Links List -->
                <nav class="p-4 space-y-1.5 flex-grow">
                    <div class="px-3 pb-2 pt-1 text-[10px] font-bold uppercase tracking-widest text-purple-300/60">
                        Main Menu
                    </div>

                    <!-- 1. Dashboard -->
                    <a href="{{ route('dashboard') }}" 
                        class="flex items-center space-x-3 px-3.5 py-3 rounded-2xl text-xs font-bold transition-all {{ request()->routeIs('dashboard') || request()->routeIs('home') ? 'bg-white/20 text-white shadow-md shadow-purple-950/20 border-l-4 border-purple-300 backdrop-blur-md' : 'text-purple-100/80 hover:bg-white/10 hover:text-white' }}">
                        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                        </svg>
                        <span>Dashboard</span>
                    </a>
                    {{-- Header logout duplicate removed --}}

                    <!-- 2. Shipments -->
                    <a href="{{ route('shipments.index') }}" 
                        class="flex items-center space-x-3 px-3.5 py-3 rounded-2xl text-xs font-bold transition-all {{ request()->routeIs('shipments.*') ? 'bg-white/20 text-white shadow-md shadow-purple-950/20 border-l-4 border-purple-300 backdrop-blur-md' : 'text-purple-100/80 hover:bg-white/10 hover:text-white' }}">
                        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                        </svg>
                        <span class="flex-grow">Shipments</span>
                        <span class="text-[10px] bg-purple-400/30 px-2 py-0.5 rounded-full text-purple-200 font-normal">Active</span>
                    </a>
                    {{-- Header logout duplicate removed --}}

                    <!-- 3. Carriers -->
                    <a href="{{ route('carriers.index') }}" 
                        class="flex items-center space-x-3 px-3.5 py-3 rounded-2xl text-xs font-bold transition-all {{ request()->routeIs('carriers.*') ? 'bg-white/20 text-white shadow-md shadow-purple-950/20 border-l-4 border-purple-300 backdrop-blur-md' : 'text-purple-100/80 hover:bg-white/10 hover:text-white' }}">
                        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>Carriers</span>
                    </a>
                    {{-- Header logout duplicate removed --}}

                    <!-- 4. Locations -->
                    <a href="{{ route('locations.index') }}" 
                        class="flex items-center space-x-3 px-3.5 py-3 rounded-2xl text-xs font-bold transition-all {{ request()->routeIs('locations.*') ? 'bg-white/20 text-white shadow-md shadow-purple-950/20 border-l-4 border-purple-300 backdrop-blur-md' : 'text-purple-100/80 hover:bg-white/10 hover:text-white' }}">
                        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        <span>Locations</span>
                    </a>
                    {{-- Header logout duplicate removed --}}

                    <!-- 5. Live Locations -->
                    <a href="{{ route('dashboard') }}#live-locations" 
                        class="flex items-center space-x-3 px-3.5 py-3 rounded-2xl text-xs font-bold transition-all text-purple-100/80 hover:bg-white/10 hover:text-white">
                        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7" />
                        </svg>
                        <span class="flex-grow">Live Locations</span>
                        <span class="inline-flex items-center space-x-1 text-[10px] bg-emerald-400/20 px-2 py-0.5 rounded-full text-emerald-200 font-semibold">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                            <span>Live</span>
                        </span>
                    </a>

                    @if(Auth::user()->isAdmin())
                    <!-- 5. Audit Logs (Admin Only) -->
                    <a href="{{ route('audit_logs.index') }}" 
                        class="flex items-center space-x-3 px-3.5 py-3 rounded-2xl text-xs font-bold transition-all {{ request()->routeIs('audit_logs.*') ? 'bg-white/20 text-white shadow-md shadow-purple-950/20 border-l-4 border-purple-300 backdrop-blur-md' : 'text-purple-100/80 hover:bg-white/10 hover:text-white' }}">
                        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                        </svg>
                        <span>Audit Trail</span>
                    </a>
                    <a href="{{ route('payment_reports.index') }}"
                        class="flex items-center space-x-3 px-3.5 py-3 rounded-2xl text-xs font-bold transition-all {{ request()->routeIs('payment_reports.*') ? 'bg-white/20 text-white shadow-md shadow-purple-950/20 border-l-4 border-purple-300 backdrop-blur-md' : 'text-purple-100/80 hover:bg-white/10 hover:text-white' }}">
                        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>Payment Reports</span>
                    </a>
                    @endif
                    {{-- Header logout duplicate removed --}}
                    

                    <!-- Category: Tools & Communication -->
                    <div class="px-3 pb-2 pt-4 text-[10px] font-bold uppercase tracking-widest text-purple-300/60">
                        Updates &amp; Alerts
                    </div>

                    <!-- 6. Notifications -->
                    <a href="{{ route('notifications.index') }}" 
                        class="flex items-center justify-between px-3.5 py-3 rounded-2xl text-xs font-bold transition-all {{ request()->routeIs('notifications.*') ? 'bg-white/20 text-white shadow-md shadow-purple-950/20 border-l-4 border-purple-300 backdrop-blur-md' : 'text-purple-100/80 hover:bg-white/10 hover:text-white' }}">
                        <div class="flex items-center space-x-3">
                            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                            </svg>
                            <span>Notifications</span>
                        </div>
                        @php
                            $unreadCount = Auth::user()->unreadNotifications()->count();
                        @endphp
                        @if($unreadCount > 0)
                        <span class="inline-flex items-center justify-center px-2 py-0.5 text-[10px] font-black rounded-full bg-pink-300 text-purple-950 shadow-sm animate-pulse">
                            {{ $unreadCount }}
                        </span>
                        @endif
                    </a>
                    {{-- Header logout duplicate removed --}}
                </nav>

                <!-- Multi-Currency Info Pill in Sidebar -->
                <!-- Duplicate Multi-Currency block removed -->
                <!-- Live Tracker Button -->
                <button type="button" id="toggleLiveTracker" class="mb-4 w-full flex items-center justify-center py-2 text-sm font-medium text-purple-900 bg-purple-100 rounded hover:bg-purple-200">
                    <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3"/></svg>
                    Live Tracker
                </button>
                <!-- Map container (hidden) -->
                <div id="liveTrackerMap" class="hidden mx-4 mb-4 h-48 rounded-lg overflow-hidden border border-purple-200"></div>
                <!-- Duplicate Multi-Currency block removed -->
            </div>

            <!-- Bottom Sidebar: User Profile & Logout -->
            <div class="p-4 border-t border-purple-400/20 bg-purple-950/30">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-3 overflow-hidden">
                        <div class="w-9 h-9 rounded-xl bg-purple-300 text-purple-950 font-bold flex items-center justify-center text-xs flex-shrink-0 shadow-sm">
                            {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
                        </div>
                        <div class="overflow-hidden">
                            <div class="text-xs font-bold text-white truncate leading-tight">{{ Auth::user()->name }}</div>
                            <div class="flex items-center space-x-1.5 mt-0.5">
                                <span class="w-2 h-2 rounded-full {{ Auth::user()->isAdmin() ? 'bg-purple-300' : (Auth::user()->isOperator() ? 'bg-amber-300' : 'bg-emerald-300') }}"></span>
                                <span class="text-[10px] uppercase font-bold text-purple-200 tracking-wider">{{ Auth::user()->role }}</span>
                            </div>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" title="Logout" class="p-2 text-purple-300 hover:text-white hover:bg-white/10 rounded-xl transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                            </svg>
                        </button>
                    </form>
                </div>
            </div>
        </aside>
        @endauth

        <!-- RIGHT SIDE: Top Header, Main Content, Footer -->
        <div class="flex-1 flex flex-col min-w-0 bg-[#FAF7FD]">

            <!-- Sleek Minimal Header Bar -->
            <header class="bg-white/80 backdrop-blur-md border-b border-purple-100/80 sticky top-0 z-30 px-4 sm:px-6 lg:px-8 py-3.5 flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    @auth
                    <!-- Mobile Hamburger Button -->
                    <button type="button" onclick="toggleSidebar()" class="md:hidden p-2 rounded-xl text-purple-800 hover:bg-purple-100/60 transition">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                    
        @endauth

                    <div class="flex items-center space-x-2">
                        <span class="inline-block w-2.5 h-2.5 rounded-full bg-emerald-500 animate-pulse"></span>
                        <span class="text-xs font-bold text-purple-950 uppercase tracking-wider hidden sm:inline">CargoTrace Cloud Control Tower</span>
                        <span class="text-xs font-bold text-purple-950 sm:hidden">CargoTrace</span>
                    </div>
                </div>

                <div class="flex items-center space-x-3">
                    @auth
                    <!-- Quick Notification Bell -->
                    <a href="{{ route('notifications.index') }}" class="relative p-2 rounded-xl text-purple-700 hover:text-purple-950 hover:bg-purple-100/50 transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                        </svg>
                        @php
                            $topUnread = Auth::user()->unreadNotifications()->count();
                        @endphp
                        @if($topUnread > 0)
                        <span class="absolute top-1 right-1 inline-flex items-center justify-center px-1.5 py-0.5 text-[9px] font-bold leading-none text-white bg-rose-500 rounded-full shadow-sm animate-pulse">
                            {{ $topUnread }}
                        </span>
                        @endif
                    </a>
                    {{-- Header logout duplicate removed --}}

                    <!-- Current Role Badge -->
                    <div class="flex items-center space-x-2 pl-2 border-l border-purple-200">
                        <span class="text-xs font-bold text-purple-950 hidden sm:inline">{{ Auth::user()->name }}</span>
                        <span class="text-[10px] font-black uppercase tracking-wider px-2.5 py-1 rounded-full {{ Auth::user()->isAdmin() ? 'bg-purple-100 text-purple-800 border border-purple-300' : (Auth::user()->isOperator() ? 'bg-amber-100 text-amber-800 border border-amber-300' : 'bg-emerald-100 text-emerald-800 border border-emerald-300') }}">
                            {{ Auth::user()->role }}
                        </span>
                    </div>
                    @else
                    <a href="{{ route('login') }}" class="text-xs font-bold px-4 py-2 bg-purple-600 hover:bg-purple-700 text-white rounded-xl shadow-md shadow-purple-300/40 transition">Sign In</a>
                    {{-- Header logout duplicate removed --}}
                    
        @endauth
                </div>
            </header>

            <!-- Flash Notifications -->
            <div class="px-4 sm:px-6 lg:px-8 mt-4 w-full">
                @if(session('success'))
                <div class="mb-4 bg-emerald-50/90 border border-emerald-200/80 text-emerald-800 px-4 py-3 rounded-2xl flex items-center justify-between shadow-sm shadow-emerald-100">
                    <div class="flex items-center space-x-2">
                        <svg class="w-5 h-5 text-emerald-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                        <span class="text-xs font-semibold">{{ session('success') }}</span>
                    </div>
                    <button onclick="this.parentElement.remove()" class="text-emerald-500 hover:text-emerald-700 text-sm font-bold ml-2">&times;</button>
                </div>
                @endif

                @if(session('info'))
                <div class="mb-4 bg-purple-50/90 border border-purple-200/80 text-purple-900 px-4 py-3 rounded-2xl flex items-center justify-between shadow-sm shadow-purple-100">
                    <div class="flex items-center space-x-2">
                        <svg class="w-5 h-5 text-purple-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                        </svg>
                        <span class="text-xs font-semibold">{{ session('info') }}</span>
                    </div>
                    <button onclick="this.parentElement.remove()" class="text-purple-500 hover:text-purple-700 text-sm font-bold ml-2">&times;</button>
                </div>
                @endif

                @if(session('warning'))
                <div class="mb-4 bg-amber-50/90 border border-amber-200/80 text-amber-900 px-4 py-3 rounded-2xl flex items-center justify-between shadow-sm shadow-amber-100">
                    <div class="flex items-center space-x-2">
                        <svg class="w-5 h-5 text-amber-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                        </svg>
                        <span class="text-xs font-semibold">{{ session('warning') }}</span>
                    </div>
                    <button onclick="this.parentElement.remove()" class="text-amber-500 hover:text-amber-700 text-sm font-bold ml-2">&times;</button>
                </div>
                @endif

                @if(session('error') || $errors->any())
                <div class="mb-4 bg-rose-50/90 border border-rose-200/80 text-rose-900 px-4 py-3 rounded-2xl shadow-sm shadow-rose-100">
                    <div class="flex items-center space-x-2 font-semibold text-xs">
                        <svg class="w-5 h-5 text-rose-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                        </svg>
                        <span>{{ session('error') ?? 'Terdapat kesalahan pada input data:' }}</span>
                    </div>
                    @if($errors->any())
                    <ul class="mt-2 list-disc list-inside text-xs text-rose-700 space-y-1">
                        @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                    @endif
                </div>
                @endif
            </div>

            

            <!-- Main Content Area -->
            <main class="flex-grow px-4 sm:px-6 lg:px-8 py-6 w-full">
                @yield('content')
            </main>

            <!-- Pastel Footer -->
            <footer class="bg-white/80 backdrop-blur-md border-t border-purple-100 mt-auto py-5 px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col sm:flex-row items-center justify-between text-xs text-purple-900/60 space-y-2 sm:space-y-0">
                    <div class="flex items-center space-x-2">
                        <div class="w-5 h-5 rounded-md bg-purple-200 text-purple-800 flex items-center justify-center font-bold text-[10px]">CT</div>
                        <span><strong class="text-purple-950 font-bold">CargoTrace</strong> &bull; Pastel Edition &bull; Sidebar Navigation</span>
                    </div>
                    <div class="text-[11px] text-purple-700/70">
                        Multi-Currency System &bull; Open-Meteo &bull; Leaflet.js &bull; Laravel 11
                    </div>
                </div>
            </footer>
        </div>
    </div>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const backdrop = document.getElementById('sidebarBackdrop');
            if (sidebar && backdrop) {
                if (sidebar.classList.contains('-translate-x-full')) {
                    sidebar.classList.remove('-translate-x-full');
                    sidebar.classList.add('translate-x-0');
                    backdrop.classList.remove('hidden');
                } else {
                    sidebar.classList.remove('translate-x-0');
                    sidebar.classList.add('-translate-x-full');
                    backdrop.classList.add('hidden');
                }
            }
        }
    </script>

    @stack('scripts')
    <script>
        // Live Tracker handling
        const liveBtn = document.getElementById('toggleLiveTracker');
        const mapDiv = document.getElementById('liveTrackerMap');
        let liveMap, liveMarker, animInterval;
        const path = [
            [-6.200000, 106.816666], // Jakarta
            [-6.914744, 107.609810], // Bandung
            [-7.250445, 112.768845], // Surabaya
            [-8.409518, 115.188919], // Bali
            [-8.6695, 115.2167]      // Denpasar
        ];
        let step = 0;
        function initLiveMap(){
            if (!liveMap) {
                liveMap = L.map('liveTrackerMap').setView(path[0], 6);
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '&copy; OpenStreetMap contributors'
                }).addTo(liveMap);
                liveMarker = L.marker(path[0]).addTo(liveMap);
            }
        }
        function startAnimation(){
            if (animInterval) return;
            animInterval = setInterval(()=>{
                step = (step + 1) % path.length;
                liveMarker.setLatLng(path[step]);
                liveMap.panTo(path[step]);
            }, 1500);
        }
        function stopAnimation(){
            clearInterval(animInterval);
            animInterval = null;
        }
        liveBtn.addEventListener('click',()=>{
            const isHidden = mapDiv.classList.contains('hidden');
            if (isHidden) {
                mapDiv.classList.remove('hidden');
                initLiveMap();
                startAnimation();
            } else {
                mapDiv.classList.add('hidden');
                stopAnimation();
            }
        });
    </script>
</body>
</html>
