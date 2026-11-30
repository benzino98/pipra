@extends('layouts.staff')

@section('title', 'Executive Reports & Analytics')
@section('page_title', 'Executive Analytics & Performance Intelligence')

@section('content')
<div class="max-w-7xl mx-auto space-y-8">

    {{-- Top Action Header & Date Filter --}}
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <div>
            <h1 class="text-xl font-bold text-slate-900">Executive Performance & SLA Intelligence</h1>
            <p class="text-xs text-slate-500 mt-0.5">
                Statutory regulatory throughput, revenue reconciliation, SLA compliance, and infrastructure lifecycle analytics.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-3">
            <form method="GET" action="{{ route('staff.reports.index') }}" class="flex items-center gap-2 bg-white p-1.5 rounded-xl border border-slate-200 shadow-2xs text-xs">
                <input type="date" name="start_date" value="{{ $startDate->toDateString() }}" class="text-xs border-0 py-1 px-2 text-slate-700 focus:ring-0">
                <span class="text-slate-400 font-bold">to</span>
                <input type="date" name="end_date" value="{{ $endDate->toDateString() }}" class="text-xs border-0 py-1 px-2 text-slate-700 focus:ring-0">
                <button type="submit" class="px-3 py-1 bg-slate-900 hover:bg-slate-800 text-white font-bold rounded-lg transition">Filter</button>
            </form>

            <div class="flex items-center gap-2">
                <a href="{{ route('staff.reports.export.applications') }}"
                   class="inline-flex items-center gap-1.5 px-3 py-2 bg-white hover:bg-slate-50 border border-slate-200 text-slate-700 text-xs font-bold rounded-lg shadow-2xs transition">
                    <svg class="w-3.5 h-3.5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    Export Applications CSV
                </a>
                <a href="{{ route('staff.reports.export.revenue') }}"
                   class="inline-flex items-center gap-1.5 px-3 py-2 bg-white hover:bg-slate-50 border border-slate-200 text-slate-700 text-xs font-bold rounded-lg shadow-2xs transition">
                    <svg class="w-3.5 h-3.5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Export Revenue CSV
                </a>
            </div>
        </div>
    </div>

    {{-- ROW 1: CORE EXECUTIVE KPIS --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        {{-- KPI 1: SLA Compliance --}}
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
            <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">SLA Compliance Rate</span>
            <div class="flex items-baseline gap-2 mt-1">
                <span class="text-2xl font-bold font-mono text-pipra-900">{{ $slaComplianceRate }}%</span>
                <span class="text-[11px] font-bold {{ $slaComplianceRate >= 90 ? 'text-emerald-600' : 'text-amber-600' }}">
                    {{ $slaComplianceRate >= 90 ? 'Target Met (≥90%)' : 'Needs Optimization' }}
                </span>
            </div>
            <p class="text-[11px] text-slate-500 mt-2">
                Median turnaround: <strong class="text-slate-800">{{ $medianTurnaroundDays }} working days</strong> (Avg: {{ $avgTurnaroundDays }}d)
            </p>
        </div>

        {{-- KPI 2: Total Intake & Decisions --}}
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
            <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Total Application Intake</span>
            <div class="flex items-baseline gap-2 mt-1">
                <span class="text-2xl font-bold font-mono text-slate-900">{{ number_format($totalApplications) }}</span>
                <span class="text-[11px] font-bold text-slate-500">Dossiers</span>
            </div>
            <p class="text-[11px] text-slate-500 mt-2">
                Completed & Issued: <strong class="text-slate-800">{{ $totalCompleted }}</strong> permits
            </p>
        </div>

        {{-- KPI 3: Verified Revenue Collections --}}
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
            <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Verified Fee Collections</span>
            <div class="flex items-baseline gap-2 mt-1">
                <span class="text-2xl font-bold font-mono text-emerald-700">NGN {{ number_format($totalVerifiedRevenue, 0) }}</span>
            </div>
            <p class="text-[11px] text-slate-500 mt-2">
                Pending Reconciliation: <strong class="text-slate-800">NGN {{ number_format($totalPendingReconciliation, 0) }}</strong>
            </p>
        </div>

        {{-- KPI 4: Active Infrastructure Permits --}}
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs">
            <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Active Licensed Assets</span>
            <div class="flex items-baseline gap-2 mt-1">
                <span class="text-2xl font-bold font-mono text-pipra-800">{{ $activePermitsCount }}</span>
                <span class="text-[11px] font-bold text-slate-500">Permits Live</span>
            </div>
            <p class="text-[11px] text-slate-500 mt-2">
                Renewals Due (90 Days): <strong class="text-amber-700">{{ $renewals90Days }}</strong> assets
            </p>
        </div>
    </div>

    {{-- ROW 2: SLA MONITORING & OPERATIONAL BOTTLENECKS --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- SLA Watch & Alert Panel --}}
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs space-y-4">
            <div class="flex items-center justify-between border-b pb-3">
                <h2 class="text-xs font-bold uppercase tracking-wider text-slate-900">SLA Watchlist & Overdue Alerts</h2>
                <span class="text-xs px-2 py-0.5 rounded-full font-bold {{ $overdueCount > 0 ? 'bg-red-100 text-red-800' : 'bg-green-100 text-green-800' }}">
                    {{ $overdueCount }} Breached
                </span>
            </div>

            <div class="space-y-3">
                <div class="p-3.5 bg-red-50 rounded-xl border border-red-200 flex items-center justify-between">
                    <div>
                        <span class="text-xs font-bold text-red-900 block">Overdue Statutory Targets</span>
                        <span class="text-[11px] text-red-700">Elapsed working time exceeds approved service SLA</span>
                    </div>
                    <span class="text-lg font-mono font-bold text-red-700">{{ $overdueCount }}</span>
                </div>

                <div class="p-3.5 bg-amber-50 rounded-xl border border-amber-200 flex items-center justify-between">
                    <div>
                        <span class="text-xs font-bold text-amber-900 block">Approaching Deadline (≥75% Consumed)</span>
                        <span class="text-[11px] text-amber-700">Immediate officer dispatch recommended</span>
                    </div>
                    <span class="text-lg font-mono font-bold text-amber-700">{{ $approachingCount }}</span>
                </div>

                <div class="p-3.5 bg-slate-50 rounded-xl border border-slate-200 flex items-center justify-between">
                    <div>
                        <span class="text-xs font-bold text-slate-800 block">Approved Service Target</span>
                        <span class="text-[11px] text-slate-500">Plateau State 5-working-day statutory standard</span>
                    </div>
                    <span class="text-xs font-mono font-bold text-slate-700">5 - 15 Days</span>
                </div>
            </div>

            <div class="pt-2 text-center">
                <a href="{{ route('staff.applications.index') }}" class="text-xs font-bold text-pipra-800 hover:text-pipra-900">
                    Open Applications Priority Queue →
                </a>
            </div>
        </div>

        {{-- Operational Stage Bottlenecks --}}
        <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 p-6 shadow-xs space-y-4">
            <div class="flex items-center justify-between border-b pb-3">
                <h2 class="text-xs font-bold uppercase tracking-wider text-slate-900">Live Stage Distribution & Bottlenecks</h2>
                <span class="text-xs font-mono text-slate-400">Total Active: {{ array_sum($bottleneckList) }}</span>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                @php
                    $stageLabels = [
                        'submitted'         => '1. Intake Screening',
                        'screening'         => '2. Completeness Review',
                        'technical_review'  => '3. Technical Assessment',
                        'inspection'        => '4. Site Inspection',
                        'security_clearance'=> '5. Security Liaison',
                        'fee_assessment'    => '6. Demand Notice / Fee',
                        'deficiency'        => 'Paused: Deficiency Loop',
                    ];
                @endphp

                @foreach($stageLabels as $stageKey => $label)
                    @php $count = $bottleneckList[$stageKey] ?? 0; @endphp
                    <div class="p-3.5 rounded-xl border {{ $count > 0 ? 'bg-slate-50 border-slate-200' : 'bg-slate-50/40 border-slate-100 opacity-60' }}">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-slate-500 block truncate">{{ $label }}</span>
                        <span class="text-xl font-bold font-mono text-slate-900 mt-1 block">{{ $count }}</span>
                        <span class="text-[10px] text-slate-400 mt-0.5 block">Active dossiers</span>
                    </div>
                @endforeach
            </div>
        </div>

    </div>

    {{-- ROW 3: FINANCIAL RECONCILIATION & REVENUE LEDGER --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Financial Summary Card --}}
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs space-y-4">
            <h2 class="text-xs font-bold uppercase tracking-wider text-slate-900 border-b pb-3">Financial Reconciliation Ledger</h2>

            <div class="space-y-3 text-xs">
                <div class="flex items-center justify-between py-2 border-b border-slate-100">
                    <span class="text-slate-500">Gross Fees Assessed:</span>
                    <span class="font-mono font-bold text-slate-900">NGN {{ number_format($totalAssessed, 2) }}</span>
                </div>
                <div class="flex items-center justify-between py-2 border-b border-slate-100">
                    <span class="text-emerald-700 font-bold">Verified Bank Collections:</span>
                    <span class="font-mono font-bold text-emerald-700">NGN {{ number_format($totalVerifiedRevenue, 2) }}</span>
                </div>
                <div class="flex items-center justify-between py-2 border-b border-slate-100">
                    <span class="text-amber-700 font-semibold">Pending Reconciliation:</span>
                    <span class="font-mono font-bold text-amber-700">NGN {{ number_format($totalPendingReconciliation, 2) }}</span>
                </div>
                <div class="flex items-center justify-between py-2 border-b border-slate-100">
                    <span class="text-red-600 font-semibold">Outstanding Demand Notices:</span>
                    <span class="font-mono font-bold text-red-600">NGN {{ number_format($outstandingDemand, 2) }}</span>
                </div>
            </div>
        </div>

        {{-- Permit Renewals Forecast --}}
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs space-y-4">
            <h2 class="text-xs font-bold uppercase tracking-wider text-slate-900 border-b pb-3">Permit Renewal & Expiry Forecast</h2>

            <div class="space-y-3">
                <div class="p-3 bg-red-50 rounded-xl border border-red-200 flex items-center justify-between">
                    <div>
                        <span class="text-xs font-bold text-red-900 block">Expiring within 30 Days</span>
                        <span class="text-[11px] text-red-700">Immediate renewal notice window</span>
                    </div>
                    <span class="text-base font-mono font-bold text-red-700">{{ $renewals30Days }}</span>
                </div>

                <div class="p-3 bg-amber-50 rounded-xl border border-amber-200 flex items-center justify-between">
                    <div>
                        <span class="text-xs font-bold text-amber-900 block">Expiring in 31 - 60 Days</span>
                        <span class="text-[11px] text-amber-700">Advance reminder cycle</span>
                    </div>
                    <span class="text-base font-mono font-bold text-amber-700">{{ $renewals60Days }}</span>
                </div>

                <div class="p-3 bg-blue-50 rounded-xl border border-blue-200 flex items-center justify-between">
                    <div>
                        <span class="text-xs font-bold text-blue-900 block">Expiring in 61 - 90 Days</span>
                        <span class="text-[11px] text-blue-700">Quarterly regularisation projection</span>
                    </div>
                    <span class="text-base font-mono font-bold text-blue-700">{{ $renewals90Days }}</span>
                </div>
            </div>
        </div>

        {{-- PPP Pipeline Capex Snapshot --}}
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs space-y-4">
            <h2 class="text-xs font-bold uppercase tracking-wider text-slate-900 border-b pb-3">PPP Capital Pipeline Snapshot</h2>

            <div class="space-y-3 text-xs">
                <div class="p-3 bg-pipra-50 rounded-xl border border-pipra-200">
                    <span class="text-slate-500 block text-[11px]">Total PPP Infrastructure Capex</span>
                    <span class="text-lg font-mono font-bold text-pipra-900 mt-0.5 block">
                        NGN {{ number_format($pppTotalCapex, 2) }}
                    </span>
                </div>

                <div class="flex items-center justify-between py-2 border-b border-slate-100">
                    <span class="text-slate-600">Total Investor Inquiries / EOIs:</span>
                    <span class="font-mono font-bold text-slate-900">{{ $totalInvestorEnquiries }}</span>
                </div>

                <div class="flex items-center justify-between py-2 border-b border-slate-100">
                    <span class="text-slate-600">Investor Response Rate:</span>
                    <span class="font-mono font-bold text-emerald-700">{{ $investorResponseRate }}%</span>
                </div>

                <div class="pt-2 text-center">
                    <a href="{{ route('staff.ppp.projects.index') }}" class="text-xs font-bold text-pipra-800 hover:text-pipra-900">
                        View 14-Stage Pipeline Master →
                    </a>
                </div>
            </div>
        </div>

    </div>

</div>
@endsection
