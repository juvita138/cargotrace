<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'CargoTrace') - Global Shipment Visibility & Tracking Platform</title>

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        pastel: {
                            50: '#FAF7FD',
                            100: '#F4EDFC',
                            200: '#E9DCF8',
                            300: '#D6C0F2',
                            400: '#BC9AE8',
                            500: '#A072DC',
                            600: '#8651CC',
                            700: '#6E38B2',
                            800: '#572A8F',
                            900: '#431F70',
                        },
                        lavender: {
                            50: '#F7F5FE',
                            100: '#EFEAFC',
                            200: '#DFD5F9',
                            300: '#C7B5F5',
                            400: '#A98DEE',
                            500: '#8E66E5',
                            600: '#7545D7',
                            700: '#6031BC',
                            800: '#4D249B',
                            900: '#3D1B7D',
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
</head>
<body class="bg-[#FAF7FD] text-slate-800 min-h-screen flex flex-col font-sans antialiased selection:bg-purple-200 selection:text-purple-900">

    <!-- Top Navigation Bar: Dominan Pastel Ungu -->
    <nav class="bg-gradient-to-r from-[#3F255C] via-[#54347A] to-[#694297] text-white shadow-md shadow-purple-950/10 border-b border-purple-400/20 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <!-- Left: Brand & Navigation Links -->
                <div class="flex items-center space-x-8">
                    <a href="{{ route('dashboard') }}" class="flex items-center space-x-3 group">
                        <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-purple-400 to-indigo-300 flex items-center justify-center font-extrabold text-white shadow-md shadow-purple-950/20 tracking-wider group-hover:scale-105 transition-transform">
                            CT
                        </div>
                        <div class="flex flex-col">
                            <span class="text-lg font-bold tracking-tight text-white leading-none">CargoTrace</span>
                            <span class="text-[10px] text-purple-200 font-medium uppercase tracking-wider">Pastel Logistics Visibility</span>
                        </div>
                    </a>

                    @auth
                    <div class="hidden md:flex items-center space-x-1">
                        <a href="{{ route('dashboard') }}" class="px-3.5 py-2 rounded-xl text-xs font-semibold tracking-wide transition {{ request()->routeIs('dashboard') ? 'bg-white/20 text-white backdrop-blur-md shadow-inner border border-white/20' : 'text-purple-100/90 hover:bg-white/10 hover:text-white' }}">
                            Dashboard
                        </a>
                        <a href="{{ route('shipments.index') }}" class="px-3.5 py-2 rounded-xl text-xs font-semibold tracking-wide transition {{ request()->routeIs('shipments.*') ? 'bg-white/20 text-white backdrop-blur-md shadow-inner border border-white/20' : 'text-purple-100/90 hover:bg-white/10 hover:text-white' }}">
                            Shipments
                        </a>
                        <a href="{{ route('carriers.index') }}" class="px-3.5 py-2 rounded-xl text-xs font-semibold tracking-wide transition {{ request()->routeIs('carriers.*') ? 'bg-white/20 text-white backdrop-blur-md shadow-inner border border-white/20' : 'text-purple-100/90 hover:bg-white/10 hover:text-white' }}">
                            Carriers
                        </a>
                        <a href="{{ route('locations.index') }}" class="px-3.5 py-2 rounded-xl text-xs font-semibold tracking-wide transition {{ request()->routeIs('locations.*') ? 'bg-white/20 text-white backdrop-blur-md shadow-inner border border-white/20' : 'text-purple-100/90 hover:bg-white/10 hover:text-white' }}">
                            Locations
                        </a>
                        @if(Auth::user()->isAdmin())
                        <a href="{{ route('audit_logs.index') }}" class="px-3.5 py-2 rounded-xl text-xs font-semibold tracking-wide transition {{ request()->routeIs('audit_logs.*') ? 'bg-white/20 text-white backdrop-blur-md shadow-inner border border-white/20' : 'text-purple-100/90 hover:bg-white/10 hover:text-white' }}">
                            Audit Logs
                        </a>
                        @endif
                    </div>
                    @endauth
                </div>

                <!-- Right: Notifications & User Profile -->
                <div class="flex items-center space-x-4">
                    @auth
                    <!-- Notifications Link -->
                    <a href="{{ route('notifications.index') }}" class="relative p-2 rounded-xl text-purple-200 hover:text-white hover:bg-white/10 transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                        </svg>
                        @php
                            $unreadCount = Auth::user()->unreadNotifications()->count();
                        @endphp
                        @if($unreadCount > 0)
                        <span class="absolute top-1 right-1 inline-flex items-center justify-center px-1.5 py-0.5 text-[10px] font-bold leading-none text-purple-900 bg-pink-200 border border-pink-300 rounded-full shadow-sm animate-pulse">
                            {{ $unreadCount }}
                        </span>
                        @endif
                    </a>

                    <!-- User Identity Badge & Logout -->
                    <div class="flex items-center space-x-3 pl-3 border-l border-purple-400/30">
                        <div class="text-right hidden sm:block">
                            <div class="text-xs font-bold text-white leading-tight">{{ Auth::user()->name }}</div>
                            <div class="flex items-center justify-end space-x-1.5 mt-0.5">
                                <span class="inline-block w-2 h-2 rounded-full {{ Auth::user()->isAdmin() ? 'bg-purple-300' : (Auth::user()->isOperator() ? 'bg-amber-300' : 'bg-emerald-300') }}"></span>
                                <span class="text-[10px] uppercase tracking-wider text-purple-200 font-bold">{{ Auth::user()->role }}</span>
                            </div>
                        </div>

                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" title="Logout" class="p-2 text-purple-200 hover:text-white hover:bg-white/10 rounded-xl transition">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                </svg>
                            </button>
                        </form>
                    </div>
                    @else
                    <a href="{{ route('login') }}" class="text-xs font-bold px-4 py-2 bg-white/20 hover:bg-white/30 text-white rounded-xl backdrop-blur-md transition">Sign In</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Flash Notifications (Pastel Themed) -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4 w-full">
        @if(session('success'))
        <div class="mb-4 bg-emerald-50/90 border border-emerald-200/80 text-emerald-800 px-4 py-3 rounded-2xl flex items-center justify-between shadow-sm shadow-emerald-100">
            <div class="flex items-center space-x-2">
                <svg class="w-5 h-5 text-emerald-500" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                </svg>
                <span class="text-xs font-semibold">{{ session('success') }}</span>
            </div>
            <button onclick="this.parentElement.remove()" class="text-emerald-500 hover:text-emerald-700 text-sm font-bold">&times;</button>
        </div>
        @endif

        @if(session('warning'))
        <div class="mb-4 bg-amber-50/90 border border-amber-200/80 text-amber-900 px-4 py-3 rounded-2xl flex items-center justify-between shadow-sm shadow-amber-100">
            <div class="flex items-center space-x-2">
                <svg class="w-5 h-5 text-amber-500" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                </svg>
                <span class="text-xs font-semibold">{{ session('warning') }}</span>
            </div>
            <button onclick="this.parentElement.remove()" class="text-amber-500 hover:text-amber-700 text-sm font-bold">&times;</button>
        </div>
        @endif

        @if(session('error') || $errors->any())
        <div class="mb-4 bg-rose-50/90 border border-rose-200/80 text-rose-900 px-4 py-3 rounded-2xl shadow-sm shadow-rose-100">
            <div class="flex items-center space-x-2 font-semibold text-xs">
                <svg class="w-5 h-5 text-rose-500" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                </svg>
                <span>{{ session('error') ?? 'Please correct the highlighted errors below:' }}</span>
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

    <!-- Main Content -->
    <main class="flex-grow max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-6">
        @yield('content')
    </main>

    <!-- Footer Pastel -->
    <footer class="bg-white/80 backdrop-blur-md border-t border-purple-100 mt-auto py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row items-center justify-between text-xs text-purple-900/60 space-y-2 md:space-y-0">
            <div class="flex items-center space-x-2">
                <div class="w-5 h-5 rounded-md bg-purple-200 text-purple-800 flex items-center justify-center font-bold text-[10px]">CT</div>
                <span><strong class="text-purple-900 font-bold">CargoTrace</strong> &bull; Pastel Edition &bull; Web Programming 2 UAS</span>
            </div>
            <div class="text-[11px] text-purple-700/70">
                Powered by Laravel 11 &bull; MySQL &bull; Leaflet.js &bull; Open-Meteo &bull; Pastel Theme
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
