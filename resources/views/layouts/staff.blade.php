<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Staff Back Office') — PIPRA</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700,800,900&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full bg-slate-100 font-sans text-slate-900" x-data>

<div class="flex h-full min-h-screen">

    {{-- Sidebar --}}
    <aside class="hidden lg:flex lg:flex-col w-64 bg-slate-900 text-white flex-shrink-0 border-r border-slate-800">
        {{-- Logo & Brand --}}
        <div class="flex items-center gap-3 px-6 py-5 border-b border-slate-800 bg-slate-950">
            <div class="w-8 h-8 bg-pipra-600 rounded flex items-center justify-center shadow-xs">
                <span class="text-white font-black text-xs">P</span>
            </div>
            <div>
                <div class="font-black text-sm tracking-tight text-white">PIPRA</div>
                <div class="text-[10px] uppercase tracking-wider text-pipra-gold-400 font-semibold">Regulatory Back Office</div>
            </div>
        </div>

        {{-- Active Staff Profile --}}
        @auth
        <div class="px-5 py-3 border-b border-slate-800 bg-slate-900/60">
            <p class="text-xs font-bold text-white truncate">{{ Auth::user()->name }}</p>
            <p class="text-[11px] text-slate-400 truncate">{{ Auth::user()->designation ?? 'Regulatory Officer' }}</p>
            <span class="inline-block mt-1 px-2 py-0.5 rounded text-[10px] font-mono font-bold bg-pipra-950 text-pipra-300 border border-pipra-800">
                {{ Auth::user()->department ?? 'Operations & Screening' }}
            </span>
        </div>
        @endauth

        {{-- Navigation Menu --}}
        <nav class="flex-1 px-3 py-4 space-y-1 overflow-y-auto">
            @php
                $navItems = [
                    ['route' => 'staff.dashboard', 'label' => 'Operations Dashboard', 'icon' => '⊞'],
                    ['route' => 'staff.applications.index', 'label' => 'Regulatory Queue', 'icon' => '📋'],
                    ['route' => 'staff.permits.index', 'label' => 'Issued Permits Register', 'icon' => '📜'],
                    ['route' => 'staff.ppp.projects.index', 'label' => 'PPP Project Pipeline', 'icon' => '🏗️'],
                    ['route' => 'staff.ppp.enquiries.index', 'label' => 'Investor Inquiries', 'icon' => '💼'],
                    ['route' => 'staff.reports.index', 'label' => 'Executive Analytics', 'icon' => '📊'],
                    ['route' => 'staff.grm.index', 'label' => 'Grievance Redress (GRM)', 'icon' => '⚖️'],
                    ['route' => 'staff.notifications.index', 'label' => 'Dispatch Alerts', 'icon' => '🔔'],
                ];
                if (Auth::user()?->hasPermission('cms.manage') || Auth::user()?->hasRole(['system_admin', 'content_editor'])) {
                    $navItems[] = ['route' => 'staff.resources.index', 'label' => 'Resource Library', 'icon' => '📚'];
                }
            @endphp
            @foreach($navItems as $item)
                <a href="{{ route($item['route']) }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-xs font-semibold transition
                          {{ request()->routeIs(str_replace('.', '.*', $item['route'])) ? 'bg-pipra-700 text-white shadow-xs' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    <span class="text-sm">{{ $item['icon'] }}</span>
                    {{ $item['label'] }}
                </a>
            @endforeach
        </nav>

        {{-- Footer Controls --}}
        <div class="p-4 border-t border-slate-800 bg-slate-950 space-y-2">
            <a href="{{ route('home') }}" target="_blank" class="flex items-center gap-2 text-xs text-slate-400 hover:text-white transition">
                <span>🌐</span> Public Portal &rarr;
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="flex items-center gap-2 text-xs text-red-400 hover:text-red-300 transition w-full">
                    <span>🚪</span> Sign Out
                </button>
            </form>
        </div>
    </aside>

    {{-- Main Workspace --}}
    <div class="flex flex-col flex-1 overflow-hidden">

        {{-- Top Bar --}}
        <header class="bg-white border-b border-slate-200 px-6 py-3.5 flex items-center justify-between flex-shrink-0 shadow-xs">
            <div class="flex items-center gap-3">
                <h1 class="text-sm font-bold text-slate-800">@yield('page_title', 'Staff Back Office')</h1>
                <span class="hidden sm:inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-slate-100 text-slate-600 border border-slate-200">
                    Plateau State Law 2017
                </span>
            </div>

            <div class="flex items-center gap-4">
                <span class="text-xs text-slate-500 hidden sm:block">
                    {{ now()->format('l, d F Y') }}
                </span>
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-800 border border-emerald-200">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    SLA Clock Active
                </span>
            </div>
        </header>

        {{-- Flash Alerts --}}
        @if(session('success') || session('error') || session('warning') || session('info'))
        <div class="px-6 pt-4">
            @if(session('success'))
                <div class="bg-emerald-50 border border-emerald-300 text-emerald-900 rounded-lg px-4 py-3 text-xs flex items-center justify-between shadow-xs">
                    <div class="flex items-center gap-2">
                        <span>✓</span>
                        <span>{{ session('success') }}</span>
                    </div>
                </div>
            @endif
            @if(session('warning'))
                <div class="bg-amber-50 border border-amber-300 text-amber-900 rounded-lg px-4 py-3 text-xs flex items-center justify-between shadow-xs">
                    <div class="flex items-center gap-2">
                        <span>⚠️</span>
                        <span>{{ session('warning') }}</span>
                    </div>
                </div>
            @endif
            @if(session('error'))
                <div class="bg-red-50 border border-red-300 text-red-900 rounded-lg px-4 py-3 text-xs flex items-center justify-between shadow-xs">
                    <div class="flex items-center gap-2">
                        <span>✕</span>
                        <span>{{ session('error') }}</span>
                    </div>
                </div>
            @endif
            @if(session('info'))
                <div class="bg-blue-50 border border-blue-300 text-blue-900 rounded-lg px-4 py-3 text-xs flex items-center justify-between shadow-xs">
                    <div class="flex items-center gap-2">
                        <span>ℹ</span>
                        <span>{{ session('info') }}</span>
                    </div>
                </div>
            @endif
        </div>
        @endif

        {{-- Main Page Body --}}
        <main class="flex-1 overflow-y-auto p-6">
            @yield('content')
        </main>
    </div>

</div>

</body>
</html>
