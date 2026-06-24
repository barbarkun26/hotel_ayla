<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Hotel AYLA - {{ $title ?? 'Management System' }}</title>

        <!-- Fonts (Outfit) -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

        <!-- Scripts & Tailwind -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            body {
                font-family: 'Outfit', sans-serif;
            }
            /* Custom Scrollbar */
            ::-webkit-scrollbar {
                width: 6px;
                height: 6px;
            }
            ::-webkit-scrollbar-track {
                background: #0f172a;
            }
            ::-webkit-scrollbar-thumb {
                background: #334155;
                border-radius: 4px;
            }
            ::-webkit-scrollbar-thumb:hover {
                background: #475569;
            }
        </style>
    </head>
    <body class="bg-slate-950 text-slate-100 antialiased min-h-screen flex flex-col md:flex-row overflow-x-hidden">
        <!-- Sidebar Navigation -->
        <aside class="w-full md:w-64 bg-slate-900/60 backdrop-blur-xl border-b md:border-b-0 md:border-r border-slate-800 flex flex-col shrink-0">
            <!-- Brand -->
            <div class="p-6 border-b border-slate-800 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl bg-gradient-to-tr from-teal-500 to-emerald-400 flex items-center justify-center font-bold text-slate-950 text-lg shadow-lg shadow-teal-500/20">
                        O
                    </div>
                    <div>
                        <h1 class="font-extrabold text-lg tracking-wider text-transparent bg-clip-text bg-gradient-to-r from-teal-400 to-emerald-400">HOTEL AYLA</h1>
                        <p class="text-xs text-slate-400">Management System</p>
                    </div>
                </div>
            </div>

            <!-- User Info -->
            <div class="px-6 py-4 border-b border-slate-800 bg-slate-950/20">
                <p class="text-xs text-slate-400">Logged in as</p>
                <p class="font-semibold text-slate-200 truncate">{{ auth()->user()->name }}</p>
                <div class="mt-1 flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    <span class="text-xs font-medium text-teal-400 uppercase tracking-wider">{{ auth()->user()->role->name }}</span>
                </div>
            </div>

            <!-- Nav Links -->
            <nav class="p-4 flex-1 space-y-1">
                @php
                    $roleId = auth()->user()->role_id;
                    $isAdmin = auth()->user()->isAdmin();
                    $isFO = auth()->user()->isFO();
                    $isHK = auth()->user()->isHK();
                    $isFB = auth()->user()->isFB();

                    // Sidebar navigation badges counts
                    $fbCount = \App\Models\FoodOrder::whereIn('status', ['pending', 'accepted', 'processing'])->count();
                    $hkCount = \App\Models\HousekeepingInspection::where('status', 'pending')->count() + \App\Models\LaundryRequest::whereIn('status', ['pending', 'processing'])->count();
                    $foCount = \App\Models\Booking::where('status', 'checkout_pending')->count();

                    // Retrieve notifications for dropdown
                    $unreadNotifications = \App\Models\Notification::where(function($query) use ($roleId) {
                        $query->where('role_id', $roleId)
                              ->orWhereNull('role_id');
                    })
                    ->where('is_read', false)
                    ->orderBy('id', 'desc')
                    ->get();
                @endphp

                <!-- Dashboards -->
                @if ($isAdmin)
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl transition text-slate-300 hover:bg-slate-800 hover:text-white {{ request()->routeIs('admin.dashboard') ? 'bg-teal-500/10 text-teal-400 font-semibold border-l-4 border-teal-500' : '' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        Admin Panel
                    </a>
                @endif

                @if ($isAdmin || $isFO)
                    <a href="{{ route('fo.dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl transition text-slate-300 hover:bg-slate-800 hover:text-white {{ request()->routeIs('fo.dashboard') ? 'bg-teal-500/10 text-teal-400 font-semibold border-l-4 border-teal-500' : '' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        Front Office
                        @if ($foCount > 0)
                            <span class="ml-auto bg-amber-500/10 text-amber-400 border border-amber-500/20 text-[10px] font-bold px-2 py-0.5 rounded-full animate-pulse">{{ $foCount }}</span>
                        @endif
                    </a>
                @endif

                @if ($isAdmin || $isHK)
                    <a href="{{ route('hk.dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl transition text-slate-300 hover:bg-slate-800 hover:text-white {{ request()->routeIs('hk.dashboard') ? 'bg-teal-500/10 text-teal-400 font-semibold border-l-4 border-teal-500' : '' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                        Housekeeping
                        @if ($hkCount > 0)
                            <span class="ml-auto bg-teal-500/10 text-teal-400 border border-teal-500/20 text-[10px] font-bold px-2 py-0.5 rounded-full">{{ $hkCount }}</span>
                        @endif
                    </a>
                @endif

                @if ($isAdmin || $isFB)
                    <a href="{{ route('fb.dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl transition text-slate-300 hover:bg-slate-800 hover:text-white {{ request()->routeIs('fb.dashboard') ? 'bg-teal-500/10 text-teal-400 font-semibold border-l-4 border-teal-500' : '' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                        Food & Beverage
                        @if ($fbCount > 0)
                            <span class="ml-auto bg-teal-500/10 text-teal-400 border border-teal-500/20 text-[10px] font-bold px-2 py-0.5 rounded-full">{{ $fbCount }}</span>
                        @endif
                    </a>
                @endif

                @if ($isAdmin || $isFO || $isHK || $isFB)
                    <a href="{{ route('reports.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl transition text-slate-300 hover:bg-slate-800 hover:text-white {{ request()->routeIs('reports.*') ? 'bg-teal-500/10 text-teal-400 font-semibold border-l-4 border-teal-500' : '' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                        Reports
                    </a>
                @endif
            </nav>

            <!-- Logout -->
            <div class="p-4 border-t border-slate-800">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full flex items-center gap-3 px-4 py-3 rounded-xl text-rose-400 hover:bg-rose-500/10 transition font-medium">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                        Log Out
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content Area -->
        <div class="flex-1 flex flex-col min-w-0">
            <!-- Header for mobile / stats bar -->
            <header class="h-16 bg-slate-900/40 backdrop-blur-xl border-b border-slate-800 px-8 flex items-center justify-between hidden md:flex shrink-0">
                <div class="text-sm font-medium text-slate-400">
                    Welcome back, <span class="text-slate-200 font-semibold">{{ auth()->user()->name }}</span>
                </div>
                <div class="flex items-center gap-4">
                    <!-- Notification Dropdown -->
                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open" class="p-2 text-slate-400 hover:text-slate-200 hover:bg-slate-800 rounded-xl relative transition flex items-center justify-center border border-slate-800 bg-slate-950/20">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                            </svg>
                            @if ($unreadNotifications->count() > 0)
                                <span class="absolute -top-1 -right-1 flex h-4 w-4 items-center justify-center rounded-full bg-rose-500 text-[10px] font-bold text-white leading-none">
                                    {{ $unreadNotifications->count() }}
                                </span>
                            @endif
                        </button>

                        <div x-show="open" @click.away="open = false" x-transition:enter="transition ease-out duration-250" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100" class="absolute right-0 mt-3 w-80 bg-slate-900 border border-slate-800 rounded-2xl shadow-2xl z-50 p-4 space-y-3" style="display: none;">
                            <div class="flex justify-between items-center border-b border-slate-800 pb-2">
                                <h3 class="font-bold text-sm text-slate-200">Notifications</h3>
                                <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-teal-500/10 text-teal-400 border border-teal-500/20">
                                    {{ $unreadNotifications->count() }} new
                                </span>
                            </div>
                            <div class="max-h-60 overflow-y-auto space-y-2 pr-1">
                                @forelse ($unreadNotifications as $notif)
                                    <div class="p-3 rounded-xl bg-slate-950/40 border border-slate-850 text-xs flex justify-between items-start gap-2.5">
                                        <div class="space-y-1">
                                            <p class="text-slate-300 leading-normal font-medium">{{ $notif->message }}</p>
                                            <p class="text-[9px] text-slate-500">{{ $notif->created_at->diffForHumans() }}</p>
                                        </div>
                                        <form method="POST" action="{{ route('notifications.read', $notif->id) }}" class="shrink-0">
                                            @csrf
                                            <button type="submit" class="text-[10px] text-rose-450 hover:text-rose-350 font-bold px-1.5 py-0.5 rounded hover:bg-rose-500/10 transition">
                                                ×
                                            </button>
                                        </form>
                                    </div>
                                @empty
                                    <p class="text-center text-slate-500 text-xs py-6">No new notifications</p>
                                @endforelse
                            </div>
                        </div>
                    </div>

                    <!-- Current Date Time Display -->
                    <div class="text-xs text-slate-400 bg-slate-950/40 px-3 py-1.5 rounded-lg border border-slate-800">
                        {{ now()->format('l, d F Y') }}
                    </div>
                </div>
            </header>

            <main class="flex-1 p-6 md:p-8 overflow-y-auto">
                <!-- Notifications/Alerts -->
                @if (session('success'))
                    <div class="mb-6 p-4 rounded-xl bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 flex items-center gap-3 shadow-lg shadow-emerald-500/5 animate-fade-in">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span class="text-sm font-medium">{{ session('success') }}</span>
                    </div>
                @endif

                @if (session('error') || $errors->any())
                    <div class="mb-6 p-4 rounded-xl bg-rose-500/10 border border-rose-500/20 text-rose-400 flex items-center gap-3 shadow-lg shadow-rose-500/5 animate-fade-in">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <div class="text-sm font-medium">
                            @if (session('error'))
                                {{ session('error') }}
                            @else
                                <ul class="list-disc list-inside">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>
                    </div>
                @endif

                {{ $slot }}
            </main>
        </div>
    </body>
</html>
