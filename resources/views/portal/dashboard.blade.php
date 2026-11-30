@extends('layouts.portal')

@section('title', 'Dashboard')
@section('page_title', 'Applicant Dashboard')

@section('content')
<div class="max-w-7xl mx-auto space-y-6">

    {{-- Welcome Banner --}}
    <div class="bg-gradient-to-r from-pipra-900 to-pipra-700 rounded-xl p-6 text-white">
        <h1 class="text-xl font-bold">Welcome back, {{ $user->name }}</h1>
        @if($org)
            <p class="text-pipra-200 text-sm mt-1">
                {{ $org->legal_name }}
                <span class="inline-flex items-center ml-2 px-2 py-0.5 rounded-full text-xs font-medium
                    {{ $org->kyc_status === 'approved' ? 'bg-green-600 text-white' : 'bg-amber-500 text-white' }}">
                    KYC: {{ ucfirst($org->kyc_status) }}
                </span>
            </p>
        @else
            <div class="mt-3">
                <a href="{{ route('portal.org.create') }}"
                   class="inline-flex items-center gap-2 bg-pipra-gold-500 hover:bg-pipra-gold-400 text-pipra-900 font-semibold text-sm px-4 py-2 rounded-lg transition">
                    + Complete Organisation Profile to Apply
                </a>
            </div>
        @endif
    </div>

    {{-- Deficiency Alert --}}
    @if($pendingDeficiencies > 0)
    <div class="bg-amber-50 border border-amber-300 rounded-lg px-5 py-4 flex items-start gap-3">
        <span class="text-amber-500 text-xl mt-0.5">⚠</span>
        <div>
            <p class="text-sm font-semibold text-amber-900">
                {{ $pendingDeficiencies }} application{{ $pendingDeficiencies > 1 ? 's require' : ' requires' }} your attention
            </p>
            <p class="text-xs text-amber-700 mt-0.5">
                A Deficiency Notice has been issued — please respond with the requested documents or information to continue processing.
            </p>
        </div>
    </div>
    @endif

    {{-- Stats Strip --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        @php
            $statCards = [
                ['label' => 'Total Applications',  'value' => $stats['total_applications'],   'color' => 'text-pipra-700'],
                ['label' => 'Active / In Progress', 'value' => $stats['active_applications'],  'color' => 'text-blue-600'],
                ['label' => 'Active Permits',       'value' => $stats['active_permits'],        'color' => 'text-green-600'],
                ['label' => 'Pending Deficiencies', 'value' => $stats['pending_deficiencies'],  'color' => 'text-amber-600'],
            ];
        @endphp
        @foreach($statCards as $card)
        <div class="bg-white rounded-lg border border-slate-200 p-5 shadow-xs">
            <p class="text-xs text-slate-500 uppercase tracking-wider font-medium">{{ $card['label'] }}</p>
            <p class="text-3xl font-black {{ $card['color'] }} mt-1">{{ $card['value'] }}</p>
        </div>
        @endforeach
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Recent Applications --}}
        <div class="lg:col-span-2 bg-white rounded-xl border border-slate-200 shadow-xs">
            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                <h2 class="text-sm font-bold text-slate-800">Recent Applications</h2>
                <a href="{{ route('apply.start') }}" class="text-xs font-semibold text-pipra-600 hover:text-pipra-700">+ New Application</a>
            </div>
            @if($recentApplications->isEmpty())
            <div class="px-6 py-12 text-center">
                <p class="text-sm text-slate-500">No applications yet.</p>
                <a href="{{ route('apply.start') }}"
                   class="mt-4 inline-flex items-center gap-2 bg-pipra-800 text-white text-sm font-semibold px-5 py-2 rounded-lg hover:bg-pipra-700 transition">
                    Submit Your First Application
                </a>
            </div>
            @else
            <div class="divide-y divide-slate-100">
                @foreach($recentApplications as $app)
                <div class="px-6 py-4 flex items-center justify-between gap-4">
                    <div class="min-w-0">
                        <p class="text-sm font-semibold text-slate-800 truncate">{{ $app->reference_number }}</p>
                        <p class="text-xs text-slate-500 truncate">{{ $app->service?->name ?? '—' }}</p>
                        <p class="text-xs text-slate-400">{{ $app->created_at->format('d M Y') }}</p>
                    </div>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium whitespace-nowrap
                        @if(in_array($app->status, ['approved', 'permit_issued'])) bg-green-100 text-green-800
                        @elseif($app->status === 'rejected') bg-red-100 text-red-800
                        @elseif($app->status === 'deficiency_issued') bg-amber-100 text-amber-800
                        @else bg-blue-100 text-blue-800 @endif">
                        {{ ucwords(str_replace('_', ' ', $app->status)) }}
                    </span>
                </div>
                @endforeach
            </div>
            @endif
        </div>

        {{-- Right column --}}
        <div class="space-y-4">

            {{-- Active Permits --}}
            <div class="bg-white rounded-xl border border-slate-200 shadow-xs">
                <div class="px-5 py-4 border-b border-slate-100">
                    <h2 class="text-sm font-bold text-slate-800">Active Permits</h2>
                </div>
                @if($issuedPermits->isEmpty())
                <div class="px-5 py-6 text-center">
                    <p class="text-xs text-slate-500">No active permits.</p>
                </div>
                @else
                <div class="divide-y divide-slate-100">
                    @foreach($issuedPermits as $permit)
                    <div class="px-5 py-3">
                        <p class="text-xs font-bold text-pipra-700">{{ $permit->permit_number }}</p>
                        <p class="text-xs text-slate-500">{{ $permit->service?->name ?? '—' }}</p>
                        @if($permit->valid_to)
                            <p class="text-xs text-slate-400">Expires: {{ $permit->valid_to->format('d M Y') }}</p>
                        @endif
                    </div>
                    @endforeach
                </div>
                @endif
            </div>

            {{-- Quick Links --}}
            <div class="bg-white rounded-xl border border-slate-200 shadow-xs p-5">
                <h2 class="text-sm font-bold text-slate-800 mb-3">Quick Links</h2>
                <div class="space-y-2">
                    <a href="{{ route('services.index') }}" class="flex items-center gap-2 text-sm text-pipra-600 hover:text-pipra-700">
                        📋 Browse Regulatory Services
                    </a>
                    <a href="{{ route('fees.index') }}" class="flex items-center gap-2 text-sm text-pipra-600 hover:text-pipra-700">
                        💰 Approved Fee Schedule
                    </a>
                    <a href="{{ route('track') }}" class="flex items-center gap-2 text-sm text-pipra-600 hover:text-pipra-700">
                        🔍 Track Application Status
                    </a>
                    <a href="{{ route('grievance') }}" class="flex items-center gap-2 text-sm text-pipra-600 hover:text-pipra-700">
                        📢 Submit Grievance
                    </a>
                    @if($org = $user->primaryOrganisation())
                    <a href="{{ route('portal.org.show', $org) }}" class="flex items-center gap-2 text-sm text-pipra-600 hover:text-pipra-700">
                        🏢 Organisation & KYC Profile
                    </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
