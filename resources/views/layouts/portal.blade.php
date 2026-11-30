<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Applicant Portal') — PIPRA</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700,800,900&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full bg-slate-50 font-sans" x-data>

<div class="flex h-full min-h-screen">

    {{-- ── Sidebar ──────────────────────────────────────────────────────────── --}}
    <aside class="hidden lg:flex lg:flex-col w-64 bg-pipra-900 text-white flex-shrink-0">
        {{-- Logo --}}
        <div class="flex items-center gap-3 px-6 py-5 border-b border-pipra-800">
            <div class="w-8 h-8 bg-pipra-gold-500 rounded flex items-center justify-center">
                <span class="text-pipra-900 font-black text-xs">P</span>
            </div>
            <div>
                <div class="font-black text-sm tracking-tight">PIPRA</div>
                <div class="text-xs text-pipra-300">Applicant Portal</div>
            </div>
        </div>

        {{-- User / Org pill --}}
        @auth
        <div class="px-4 py-3 border-b border-pipra-800">
            <p class="text-xs text-pipra-300 truncate">{{ Auth::user()->name }}</p>
            @if($currentOrg = Auth::user()->primaryOrganisation())
                <p class="text-xs text-pipra-gold-400 font-semibold truncate">{{ $currentOrg->name }}</p>
            @else
                <a href="{{ route('portal.org.create') }}" class="text-xs text-amber-400 hover:text-amber-300">+ Complete organisation profile</a>
            @endif
        </div>
        @endauth

        {{-- Nav --}}
        <nav class="flex-1 px-3 py-4 space-y-1 overflow-y-auto">
            @php
                $navItems = [
                    ['route' => 'portal.dashboard', 'label' => 'Dashboard', 'icon' => '⊞'],
                    ['route' => 'portal.applications.index', 'label' => 'My Applications', 'icon' => '📄'],
                    ['route' => 'portal.applications.select_service', 'label' => 'New Application', 'icon' => '＋'],
                    ['route' => 'portal.notifications.index', 'label' => 'Notifications', 'icon' => '🔔'],
                ];
            @endphp
            @foreach($navItems as $item)
                <a href="{{ route($item['route']) }}"
                   class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm transition
                          {{ request()->routeIs(str_replace('.', '.*', $item['route'])) ? 'bg-pipra-700 text-white' : 'text-pipra-200 hover:bg-pipra-800 hover:text-white' }}">
                    <span class="text-base">{{ $item['icon'] }}</span>
                    {{ $item['label'] }}
                </a>
            @endforeach

            @if(Auth::user()?->primaryOrganisation())
                @php $org = Auth::user()->primaryOrganisation(); @endphp
                <a href="{{ route('portal.org.show', $org) }}"
                   class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm transition text-pipra-200 hover:bg-pipra-800 hover:text-white">
                    <span>🏢</span> Organisation Profile
                </a>
            @endif
        </nav>

        {{-- Footer links --}}
        <div class="p-4 border-t border-pipra-800 space-y-1">
            <a href="{{ route('home') }}" class="flex items-center gap-2 text-xs text-pipra-400 hover:text-white transition">
                ← Public Website
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="flex items-center gap-2 text-xs text-pipra-400 hover:text-red-400 transition w-full">
                    Sign out
                </button>
            </form>
        </div>
    </aside>

    {{-- ── Main content area ───────────────────────────────────────────────── --}}
    <div class="flex flex-col flex-1 overflow-hidden">

        {{-- Top bar --}}
        <header class="bg-white border-b border-slate-200 px-6 py-3 flex items-center justify-between flex-shrink-0">
            <div class="flex items-center gap-3">
                {{-- Mobile menu toggler (placeholder) --}}
                <div class="lg:hidden text-slate-500">☰</div>
                <h2 class="text-sm font-semibold text-slate-700">@yield('page_title', 'Portal')</h2>
            </div>
            <div class="flex items-center gap-4">
                <span class="text-xs text-slate-500 hidden sm:block">{{ now()->format('D, d M Y') }}</span>
                <div class="text-sm font-medium text-pipra-900">{{ Auth::user()?->name }}</div>
            </div>
        </header>

        {{-- Flash messages --}}
        @if(session('success') || session('error') || session('info'))
        <div class="px-6 pt-4">
            @if(session('success'))
                <div class="bg-green-50 border border-green-200 text-green-800 rounded-lg px-4 py-3 text-sm">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="bg-red-50 border border-red-200 text-red-800 rounded-lg px-4 py-3 text-sm">{{ session('error') }}</div>
            @endif
            @if(session('info'))
                <div class="bg-blue-50 border border-blue-200 text-blue-800 rounded-lg px-4 py-3 text-sm">{{ session('info') }}</div>
            @endif
        </div>
        @endif

        {{-- Page content --}}
        <main class="flex-1 overflow-y-auto p-6">
            @yield('content')
        </main>
    </div>
</div>

</body>
</html>
