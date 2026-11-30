@extends('layouts.staff')

@section('title', 'Operations Dashboard')
@section('page_title', 'Regulatory Operations Dashboard')

@section('content')
<div class="max-w-7xl mx-auto space-y-6">

    {{-- Welcome Strip --}}
    <div class="bg-gradient-to-r from-slate-900 via-slate-800 to-slate-900 rounded-2xl p-6 text-white shadow-xs border border-slate-800 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <span class="text-[11px] font-bold uppercase tracking-widest text-pipra-gold-400">
                Plateau State Infrastructure Regulatory Agency
            </span>
            <h1 class="text-xl sm:text-2xl font-black mt-1">
                Welcome, {{ $user->name }}
            </h1>
            <p class="text-xs text-slate-300 mt-1">
                {{ $user->designation ?? 'Regulatory Officer' }} · {{ $user->department ?? 'Operations & Permitting Directorate' }}
            </p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('staff.applications.index') }}"
               class="bg-pipra-600 hover:bg-pipra-500 text-white text-xs font-bold px-4 py-2.5 rounded-lg transition shadow-xs flex items-center gap-2">
                <span>📋</span> Work Queue ({{ $stats['intake'] + $stats['tech_review'] + $stats['inspections'] + $stats['approvals'] }})
            </a>
            <a href="{{ route('staff.permits.index') }}"
               class="bg-slate-800 hover:bg-slate-700 text-white text-xs font-bold px-4 py-2.5 rounded-lg transition border border-slate-700">
                <span>📜</span> Permits Register
            </a>
        </div>
    </div>

    {{-- Regulatory Stage Queue Metric Cards --}}
    <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-8 gap-3">
        @php
            $metricCards = [
                ['label' => 'Intake / Screening', 'val' => $stats['intake'], 'route' => 'staff.applications.index', 'param' => ['status' => 'submitted'], 'color' => 'text-blue-600', 'bg' => 'bg-blue-50/50'],
                ['label' => 'Technical Review', 'val' => $stats['tech_review'], 'route' => 'staff.applications.index', 'param' => ['status' => 'technical_review'], 'color' => 'text-purple-600', 'bg' => 'bg-purple-50/50'],
                ['label' => 'Inspections Pending', 'val' => $stats['inspections'], 'route' => 'staff.applications.index', 'param' => ['status' => 'inspection_scheduled'], 'color' => 'text-cyan-600', 'bg' => 'bg-cyan-50/50'],
                ['label' => 'Security Clearance', 'val' => $stats['security'], 'route' => 'staff.applications.index', 'param' => ['status' => 'security_clearance'], 'color' => 'text-indigo-600', 'bg' => 'bg-indigo-50/50'],
                ['label' => 'Billing & Payment', 'val' => $stats['finance'], 'route' => 'staff.applications.index', 'param' => ['status' => 'awaiting_payment'], 'color' => 'text-amber-600', 'bg' => 'bg-amber-50/50'],
                ['label' => 'Final Approval', 'val' => $stats['approvals'], 'route' => 'staff.applications.index', 'param' => ['status' => 'payment_verified'], 'color' => 'text-rose-600', 'bg' => 'bg-rose-50/50'],
                ['label' => 'Active Permits', 'val' => $stats['permits'], 'route' => 'staff.permits.index', 'param' => ['status' => 'active'], 'color' => 'text-emerald-700', 'bg' => 'bg-emerald-50/50'],
                ['label' => 'Revenue Verified', 'val' => '₦' . number_format($stats['revenue'] / 1000000, 1) . 'M', 'route' => 'staff.applications.index', 'param' => [], 'color' => 'text-slate-900', 'bg' => 'bg-slate-50'],
            ];
        @endphp
        @foreach($metricCards as $card)
            <a href="{{ route($card['route'], $card['param'] ?? []) }}"
               class="bg-white rounded-xl border border-slate-200 p-3.5 shadow-xs hover:border-pipra-500 hover:shadow-md transition flex flex-col justify-between">
                <span class="text-[10px] uppercase font-bold text-slate-500 tracking-wider leading-tight">
                    {{ $card['label'] }}
                </span>
                <span class="text-xl font-black {{ $card['color'] }} mt-2">
                    {{ $card['val'] }}
                </span>
            </a>
        @endforeach
    </div>

    {{-- Main 2 Column Grid --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Urgent Regulatory Applications Queue (2 Columns) --}}
        <div class="lg:col-span-2 bg-white rounded-xl border border-slate-200 shadow-xs">
            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h2 class="text-sm font-bold text-slate-800">Active Regulatory Workflow Queue</h2>
                    <p class="text-xs text-slate-400">Applications undergoing statutory review & evaluation</p>
                </div>
                <a href="{{ route('staff.applications.index') }}" class="text-xs font-semibold text-pipra-700 hover:underline">
                    View Complete Queue &rarr;
                </a>
            </div>

            <div class="divide-y divide-slate-100">
                @forelse($urgentApplications as $app)
                    <div class="px-6 py-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-3 hover:bg-slate-50/50 transition">
                        <div class="min-w-0">
                            <div class="flex items-center gap-2">
                                <a href="{{ route('staff.applications.show', $app) }}" class="font-mono text-xs font-bold text-pipra-800 hover:underline">
                                    {{ $app->reference_number }}
                                </a>
                                <span class="text-xs text-slate-400">·</span>
                                <span class="text-xs font-medium text-slate-700 truncate max-w-xs">{{ $app->organisation->name }}</span>
                            </div>
                            <p class="text-xs font-semibold text-slate-900 mt-0.5 truncate">{{ $app->project_title }}</p>
                            <div class="flex items-center gap-3 text-[11px] text-slate-500 mt-1">
                                <span>{{ $app->service->code }}</span>
                                <span>·</span>
                                <span>LGA: {{ $app->lga ?? 'Plateau State' }}</span>
                                <span>·</span>
                                <span>Submitted: {{ $app->submitted_at ? $app->submitted_at->format('d M Y') : $app->created_at->format('d M Y') }}</span>
                            </div>
                        </div>

                        <div class="flex items-center gap-3 flex-shrink-0">
                            @php
                                $badgeColors = [
                                    'submitted' => 'bg-blue-50 text-blue-700 border-blue-200',
                                    'under_screening' => 'bg-indigo-50 text-indigo-700 border-indigo-200',
                                    'deficiency_issued' => 'bg-amber-100 text-amber-800 border-amber-300 font-bold',
                                    'technical_review' => 'bg-purple-50 text-purple-700 border-purple-200',
                                    'inspection_scheduled' => 'bg-cyan-50 text-cyan-700 border-cyan-200',
                                    'security_clearance' => 'bg-slate-100 text-slate-700 border-slate-300',
                                    'fee_assessed' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                    'awaiting_payment' => 'bg-amber-50 text-amber-700 border-amber-200',
                                    'payment_verified' => 'bg-teal-50 text-teal-700 border-teal-200',
                                    'pending_approval' => 'bg-blue-50 text-blue-800 border-blue-200',
                                    'approved' => 'bg-green-50 text-green-700 border-green-200',
                                ];
                                $bColor = $badgeColors[$app->status] ?? 'bg-slate-100 text-slate-700 border-slate-200';
                            @endphp
                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold border {{ $bColor }}">
                                {{ ucwords(str_replace('_', ' ', $app->status)) }}
                            </span>
                            <a href="{{ route('staff.applications.show', $app) }}"
                               class="bg-slate-800 hover:bg-slate-700 text-white text-xs font-semibold px-3 py-1.5 rounded-lg transition">
                                Review &rarr;
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="px-6 py-8 text-center text-xs text-slate-400">
                        No pending applications in the active workflow queue.
                    </div>
                @endforelse
            </div>
        </div>

        {{-- Right Column: Inspections & Audit Log --}}
        <div class="space-y-6">

            {{-- Scheduled Inspections --}}
            <div class="bg-white rounded-xl border border-slate-200 shadow-xs p-5 space-y-3">
                <div class="flex items-center justify-between pb-2 border-b border-slate-100">
                    <h3 class="text-xs font-bold text-slate-800 uppercase tracking-wider">Upcoming Field Inspections</h3>
                    <span class="text-xs text-cyan-700 font-bold bg-cyan-50 px-2 py-0.5 rounded">
                        {{ $upcomingInspections->count() }}
                    </span>
                </div>

                <div class="space-y-3">
                    @forelse($upcomingInspections as $insp)
                        <div class="p-3 bg-slate-50 rounded-lg text-xs space-y-1">
                            <div class="flex justify-between items-center">
                                <span class="font-mono font-bold text-slate-800">{{ $insp->inspection_number }}</span>
                                <span class="text-[11px] text-slate-500 font-semibold">{{ $insp->scheduled_at->format('d M, h:i A') }}</span>
                            </div>
                            <p class="text-slate-600 truncate">{{ $insp->location_address ?? 'Site Address' }}</p>
                            <p class="text-[11px] text-slate-400">Inspector: {{ $insp->inspector?->name ?? 'Unassigned' }}</p>
                        </div>
                    @empty
                        <p class="text-xs text-slate-400 py-3 text-center">No inspections scheduled today.</p>
                    @endforelse
                </div>
            </div>

            {{-- Recent Audit Activity --}}
            <div class="bg-white rounded-xl border border-slate-200 shadow-xs p-5 space-y-3">
                <h3 class="text-xs font-bold text-slate-800 uppercase tracking-wider pb-2 border-b border-slate-100">
                    Immutable Regulatory Audit Log
                </h3>
                <div class="space-y-2.5">
                    @forelse($recentAudits as $log)
                        <div class="text-xs flex items-start gap-2">
                            <span class="text-[10px] font-mono text-slate-400 mt-0.5 whitespace-nowrap">
                                {{ $log->created_at->format('H:i') }}
                            </span>
                            <div class="min-w-0">
                                <p class="font-semibold text-slate-800 truncate">{{ $log->action }}</p>
                                <p class="text-[11px] text-slate-400">Actor: {{ $log->user?->name ?? 'System' }}</p>
                            </div>
                        </div>
                    @empty
                        <p class="text-xs text-slate-400 text-center py-2">No recent audit records.</p>
                    @endforelse
                </div>
            </div>

        </div>

    </div>

</div>
@endsection
