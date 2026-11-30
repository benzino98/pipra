@extends('layouts.portal')

@section('title', 'My Applications')
@section('page_title', 'Applications Management')

@section('content')
<div class="max-w-7xl mx-auto space-y-6">

    {{-- Top Header & Action --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-xl font-bold text-slate-900">Infrastructure Applications</h1>
            <p class="text-xs text-slate-500 mt-0.5">
                Regulatory permit requests registered under <strong class="text-slate-800">{{ $org->name }}</strong>.
            </p>
        </div>
        <a href="{{ route('portal.applications.select_service') }}"
           class="inline-flex items-center gap-1.5 bg-pipra-800 hover:bg-pipra-700 text-white text-xs font-semibold px-4 py-2.5 rounded-lg transition shadow-xs">
            ＋ New Application
        </a>
    </div>

    {{-- Filters Card --}}
    <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-xs">
        <form method="GET" action="{{ route('portal.applications.index') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-3">
            <div>
                <label class="block text-[11px] font-semibold text-slate-500 uppercase tracking-wider mb-1">Search Ref / Title</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="e.g. PIPRA-APP-2026 or Fibre"
                       class="w-full text-xs border-slate-300 rounded-lg shadow-xs focus:ring-pipra-500 focus:border-pipra-500">
            </div>

            <div>
                <label class="block text-[11px] font-semibold text-slate-500 uppercase tracking-wider mb-1">Filter by Status</label>
                <select name="status" class="w-full text-xs border-slate-300 rounded-lg shadow-xs focus:ring-pipra-500 focus:border-pipra-500">
                    <option value="">All Statuses</option>
                    @foreach(['draft' => 'Draft', 'submitted' => 'Submitted', 'under_screening' => 'Intake Screening', 'deficiency_issued' => 'Deficiency Notice Issued', 'technical_review' => 'Technical Review', 'inspection_scheduled' => 'Inspection Scheduled', 'security_clearance' => 'Security Clearance', 'fee_assessed' => 'Fee Assessed', 'awaiting_payment' => 'Awaiting Payment', 'payment_verified' => 'Payment Verified', 'pending_approval' => 'Pending Approval', 'approved' => 'Approved', 'permit_issued' => 'Permit Issued', 'rejected' => 'Rejected'] as $sKey => $sLabel)
                        <option value="{{ $sKey }}" {{ request('status') === $sKey ? 'selected' : '' }}>{{ $sLabel }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-[11px] font-semibold text-slate-500 uppercase tracking-wider mb-1">Regulatory Service</label>
                <select name="service_id" class="w-full text-xs border-slate-300 rounded-lg shadow-xs focus:ring-pipra-500 focus:border-pipra-500">
                    <option value="">All Services</option>
                    @foreach($services as $svc)
                        <option value="{{ $svc->id }}" {{ request('service_id') == $svc->id ? 'selected' : '' }}>{{ $svc->code }} - {{ $svc->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="flex items-end gap-2">
                <button type="submit" class="w-full bg-slate-800 hover:bg-slate-700 text-white text-xs font-semibold py-2 px-3 rounded-lg transition">
                    Filter
                </button>
                <a href="{{ route('portal.applications.index') }}" class="text-xs text-slate-500 hover:text-slate-800 py-2 px-2">
                    Reset
                </a>
            </div>
        </form>
    </div>

    {{-- Applications Table --}}
    <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-slate-500 font-semibold uppercase tracking-wider">
                        <th class="py-3 px-4">Ref Number</th>
                        <th class="py-3 px-4">Project Title & LGA</th>
                        <th class="py-3 px-4">Service</th>
                        <th class="py-3 px-4">Status & Stage</th>
                        <th class="py-3 px-4">Dates & SLA</th>
                        <th class="py-3 px-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($applications as $app)
                        <tr class="hover:bg-slate-50/50 transition">
                            <td class="py-3.5 px-4 font-mono font-bold text-slate-900 whitespace-nowrap">
                                <a href="{{ route('portal.applications.show', $app) }}" class="text-pipra-700 hover:underline">
                                    {{ $app->reference_number }}
                                </a>
                                <span class="block text-[10px] text-slate-400 font-normal">Tracking: {{ $app->tracking_code }}</span>
                            </td>
                            <td class="py-3.5 px-4">
                                <p class="font-semibold text-slate-800">{{ $app->project_title }}</p>
                                <p class="text-[11px] text-slate-500">{{ $app->lga ?? 'Plateau State' }}</p>
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="font-medium text-slate-700">{{ $app->service->code }}</span>
                                <span class="block text-[11px] text-slate-400 truncate max-w-xs">{{ $app->service->name }}</span>
                            </td>
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                @php
                                    $badgeColors = [
                                        'draft' => 'bg-slate-100 text-slate-700 border-slate-200',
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
                                        'permit_issued' => 'bg-emerald-600 text-white font-bold',
                                        'rejected' => 'bg-red-50 text-red-700 border-red-200',
                                    ];
                                    $color = $badgeColors[$app->status] ?? 'bg-slate-100 text-slate-700 border-slate-200';
                                @endphp
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] border {{ $color }}">
                                    {{ ucwords(str_replace('_', ' ', $app->status)) }}
                                </span>
                                <span class="block text-[10px] text-slate-400 mt-0.5">{{ $app->current_stage }}</span>
                            </td>
                            <td class="py-3.5 px-4 whitespace-nowrap text-slate-600">
                                @if($app->submitted_at)
                                    <span>Submitted: {{ $app->submitted_at->format('d M Y') }}</span>
                                    <span class="block text-[10px] text-emerald-700 font-semibold">SLA: 5 Days</span>
                                @else
                                    <span class="text-slate-400">Created {{ $app->created_at->format('d M Y') }}</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('portal.applications.show', $app) }}"
                                       class="px-2.5 py-1 text-xs font-semibold text-pipra-800 bg-pipra-50 hover:bg-pipra-100 rounded border border-pipra-200 transition">
                                        View
                                    </a>
                                    @if($app->status === 'draft')
                                        <a href="{{ route('portal.applications.edit', $app) }}"
                                           class="px-2.5 py-1 text-xs font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 rounded border border-slate-300 transition">
                                            Edit
                                        </a>
                                    @else
                                        <a href="{{ route('portal.applications.receipt', $app) }}"
                                           target="_blank"
                                           class="px-2.5 py-1 text-xs font-medium text-slate-600 hover:text-slate-900 border border-slate-200 rounded transition" title="Print Slip">
                                            Slip 🖨
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-slate-400">
                                No applications match the selected criteria.
                                <div class="mt-2">
                                    <a href="{{ route('portal.applications.select_service') }}" class="text-pipra-700 font-semibold hover:underline">
                                        Start a new infrastructure application &rarr;
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($applications->hasPages())
            <div class="p-4 border-t border-slate-200">
                {{ $applications->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
