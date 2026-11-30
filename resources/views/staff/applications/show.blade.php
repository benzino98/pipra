@extends('layouts.staff')

@section('title', 'Regulatory Workspace: ' . $application->reference_number)
@section('page_title', 'Application Regulatory Workspace')

@section('content')
<div class="max-w-7xl mx-auto space-y-6" x-data="{ tab: '{{ request('tab', 'overview') }}' }">

    {{-- Breadcrumb & Top Controls --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <a href="{{ route('staff.applications.index') }}" class="text-xs text-slate-500 hover:text-slate-800 flex items-center gap-1 font-semibold">
            &larr; Back to Regulatory Queue
        </a>
        <div class="flex items-center gap-3">
            {{-- Quick Workflow Action Buttons depending on status --}}
            @if($application->status === 'submitted')
                <form method="POST" action="{{ route('staff.applications.screening.start', $application) }}">
                    @csrf
                    <button type="submit" class="bg-pipra-800 hover:bg-pipra-700 text-white text-xs font-bold px-4 py-2 rounded-lg transition shadow-xs">
                        ▶ Begin Screening
                    </button>
                </form>
            @elseif($application->status === 'under_screening')
                <form method="POST" action="{{ route('staff.applications.screening.complete', $application) }}">
                    @csrf
                    <button type="submit" class="bg-emerald-700 hover:bg-emerald-600 text-white text-xs font-bold px-4 py-2 rounded-lg transition shadow-xs">
                        ✓ Confirm Completeness
                    </button>
                </form>
            @elseif($application->status === 'approved' && !$application->permit)
                <form method="POST" action="{{ route('staff.applications.permit.issue', $application) }}">
                    @csrf
                    <button type="submit" class="bg-emerald-700 hover:bg-emerald-600 text-white text-xs font-bold px-4 py-2 rounded-lg transition shadow-xs flex items-center gap-1.5">
                        <span>📜</span> Issue Statutory Permit
                    </button>
                </form>
            @elseif($application->permit)
                <a href="{{ route('staff.permits.show', $application->permit) }}"
                   class="bg-emerald-800 hover:bg-emerald-700 text-white text-xs font-bold px-4 py-2 rounded-lg transition shadow-xs flex items-center gap-1.5">
                    <span>📜</span> View Issued Permit ({{ $application->permit->permit_number }})
                </a>
            @endif
        </div>
    </div>

    {{-- Header Banner Card --}}
    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs">
        <div class="flex flex-col lg:flex-row lg:items-start justify-between gap-6">
            <div>
                <div class="flex flex-wrap items-center gap-2">
                    <span class="font-mono text-xs font-bold px-2.5 py-1 bg-slate-900 text-white rounded">
                        {{ $application->reference_number }}
                    </span>
                    <span class="text-xs font-mono text-slate-500">
                        Tracking: <strong class="text-slate-800">{{ $application->tracking_code }}</strong>
                    </span>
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
                            'permit_issued' => 'bg-emerald-600 text-white font-bold',
                            'rejected' => 'bg-red-50 text-red-700 border-red-200',
                        ];
                        $badge = $badgeColors[$application->status] ?? 'bg-slate-100 text-slate-700 border-slate-200';
                    @endphp
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold border {{ $badge }}">
                        {{ ucwords(str_replace('_', ' ', $application->status)) }}
                    </span>
                    @if($application->is_clock_paused)
                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-bold bg-amber-100 text-amber-900 border border-amber-300">
                            ⏸ SLA Clock Paused: {{ $application->clock_paused_reason }}
                        </span>
                    @endif
                </div>

                <h1 class="text-xl sm:text-2xl font-black text-slate-900 mt-2">
                    {{ $application->project_title }}
                </h1>
                <p class="text-xs text-slate-500 mt-1">
                    {{ $application->service->name }} ({{ $application->service->code }}) · Applicant: <strong class="text-slate-800">{{ $application->organisation->name }}</strong> (CAC: {{ $application->organisation->rc_number ?? '—' }})
                </p>
            </div>

            {{-- Officer Assignment Form Box --}}
            <div class="p-4 bg-slate-50 rounded-xl border border-slate-200 min-w-64 text-xs space-y-2">
                <span class="font-bold text-slate-700 uppercase tracking-wider text-[11px] block">Assigned Regulatory Desk</span>
                <form method="POST" action="{{ route('staff.applications.assign', $application) }}" class="space-y-2">
                    @csrf
                    <select name="assigned_to_user_id" onchange="this.form.submit()"
                            class="w-full text-xs border-slate-300 rounded-lg shadow-xs focus:ring-pipra-500 focus:border-pipra-500">
                        <option value="">-- Assign Lead Officer --</option>
                        @foreach($staffUsers as $su)
                            <option value="{{ $su->id }}" {{ $application->assigned_to_user_id == $su->id ? 'selected' : '' }}>
                                {{ $su->name }} ({{ $su->department ?? 'Staff' }})
                            </option>
                        @endforeach
                    </select>
                </form>
                <div class="pt-2 border-t border-slate-200 text-[11px] space-y-1">
                    <div class="flex justify-between items-center text-slate-500">
                        <span>Target SLA:</span>
                        <strong class="text-slate-800">{{ $application->service->target_sla_days }} Working Days ({{ ($slaMetrics['target_hours'] ?? 40) }}h)</strong>
                    </div>
                    <div class="flex justify-between items-center text-slate-500">
                        <span>Working Time Elapsed:</span>
                        <strong class="font-mono text-slate-900">{{ $slaMetrics['elapsed_working_hours'] ?? 0 }}h ({{ $slaMetrics['elapsed_working_days'] ?? 0 }}d)</strong>
                    </div>
                    @if(isset($slaMetrics['is_breached']) && $slaMetrics['is_breached'])
                        <div class="p-1.5 bg-red-100 text-red-800 rounded font-bold text-center text-[10px]">
                            ⚠️ SLA Target Breached ({{ abs($slaMetrics['remaining_hours']) }}h Overdue)
                        </div>
                    @elseif(isset($slaMetrics['is_paused']) && $slaMetrics['is_paused'])
                        <div class="p-1.5 bg-amber-100 text-amber-900 rounded font-bold text-center text-[10px]">
                            ⏸ Clock Paused: {{ $slaMetrics['pause_reason'] ?? 'Pending External Action' }}
                        </div>
                    @else
                        <div class="flex justify-between items-center text-slate-500">
                            <span>SLA Consumed:</span>
                            <span class="font-bold text-emerald-700">{{ $slaMetrics['percentage_consumed'] ?? 0 }}%</span>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Stage Milestone Strip --}}
        <div class="mt-6 pt-6 border-t border-slate-100">
            <h3 class="text-xs font-bold text-slate-700 uppercase tracking-wider mb-2.5">Statutory Regulatory Lifecycle</h3>
            @php
                $stages = [
                    'Intake Screening' => ['submitted', 'under_screening', 'deficiency_issued'],
                    'Technical Review' => ['technical_review'],
                    'Site Inspection' => ['inspection_scheduled'],
                    'Security Clearance' => ['security_clearance'],
                    'Tariff Billing & Payment' => ['fee_assessed', 'awaiting_payment', 'payment_verified'],
                    'Executive Approval' => ['pending_approval', 'approved'],
                    'Permit Issued' => ['permit_issued'],
                ];
            @endphp
            <div class="grid grid-cols-2 sm:grid-cols-4 md:grid-cols-7 gap-2 text-center text-xs">
                @foreach($stages as $stageLabel => $matchedStatuses)
                    @php
                        $isActive = in_array($application->status, $matchedStatuses);
                    @endphp
                    <div class="p-2 rounded-lg border {{ $isActive ? 'bg-slate-900 text-white border-slate-900 font-bold shadow-xs' : 'bg-slate-50 text-slate-600 border-slate-200' }}">
                        <span class="block text-[9px] uppercase tracking-wider {{ $isActive ? 'text-pipra-gold-400' : 'text-slate-400' }}">Gate</span>
                        <span class="block text-[11px] mt-0.5 leading-tight">{{ $stageLabel }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Workspace Navigation Tabs --}}
    <div class="border-b border-slate-200">
        <nav class="flex flex-wrap gap-2 text-xs font-bold">
            @php
                $tabs = [
                    ['id' => 'overview', 'label' => 'Overview & Scope', 'icon' => '📌'],
                    ['id' => 'documents', 'label' => 'Documents Vault (' . $application->documents->count() . ')', 'icon' => '📎'],
                    ['id' => 'screening', 'label' => 'Intake & Deficiencies', 'icon' => '🔍'],
                    ['id' => 'tech_review', 'label' => 'Technical Review', 'icon' => '📐'],
                    ['id' => 'inspections', 'label' => 'Site Inspections (' . $application->inspections->count() . ')', 'icon' => '📍'],
                    ['id' => 'security', 'label' => 'Security Liaison', 'icon' => '🛡️'],
                    ['id' => 'finance', 'label' => 'Tariffs & Billing', 'icon' => '💰'],
                    ['id' => 'approval', 'label' => 'Executive Decision', 'icon' => '⚖️'],
                    ['id' => 'audit', 'label' => 'Audit History', 'icon' => '📜'],
                ];
            @endphp
            @foreach($tabs as $t)
                <button type="button" @click="tab = '{{ $t['id'] }}'"
                        :class="tab === '{{ $t['id'] }}' ? 'bg-slate-900 text-white shadow-xs' : 'bg-white text-slate-600 hover:text-slate-900 border border-slate-200'"
                        class="px-4 py-2.5 rounded-t-xl transition flex items-center gap-1.5">
                    <span>{{ $t['icon'] }}</span>
                    <span>{{ $t['label'] }}</span>
                </button>
            @endforeach
        </nav>
    </div>

    {{-- TAB 1: OVERVIEW & LOCATION SCOPE --}}
    <div x-show="tab === 'overview'" class="space-y-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            {{-- Location Details --}}
            <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-xs space-y-4">
                <h2 class="text-xs font-bold text-slate-800 uppercase tracking-wider pb-2 border-b border-slate-100">
                    Geographic Location & Corridors
                </h2>
                <dl class="grid grid-cols-2 gap-3 text-xs">
                    <div>
                        <dt class="text-slate-500 font-medium">Plateau State LGA</dt>
                        <dd class="font-bold text-slate-900 mt-0.5">{{ $application->lga ?? 'Plateau State' }}</dd>
                    </div>
                    <div>
                        <dt class="text-slate-500 font-medium">Corridor / Site Address</dt>
                        <dd class="font-bold text-slate-900 mt-0.5">{{ $application->location_address ?? '—' }}</dd>
                    </div>
                    @if($application->coordinates_lat && $application->coordinates_lng)
                    <div class="col-span-2">
                        <dt class="text-slate-500 font-medium">GIS Geolocation Coordinates</dt>
                        <dd class="font-mono font-bold text-slate-900 mt-0.5">
                            {{ $application->coordinates_lat }}, {{ $application->coordinates_lng }}
                        </dd>
                    </div>
                    @endif
                    @if($application->route_length_meters)
                    <div>
                        <dt class="text-slate-500 font-medium">Declared Linear Distance</dt>
                        <dd class="font-bold text-slate-900 mt-0.5">{{ number_format($application->route_length_meters, 2) }} Metres</dd>
                    </div>
                    @endif
                    @if($application->mast_count)
                    <div>
                        <dt class="text-slate-500 font-medium">Mast / Tower Count</dt>
                        <dd class="font-bold text-slate-900 mt-0.5">{{ $application->mast_count }} Tower(s)</dd>
                    </div>
                    @endif
                    @if($application->pole_count)
                    <div>
                        <dt class="text-slate-500 font-medium">Utility Distribution Poles</dt>
                        <dd class="font-bold text-slate-900 mt-0.5">{{ $application->pole_count }} Pole(s)</dd>
                    </div>
                    @endif
                </dl>
            </div>

            {{-- Applicant Corporate Entity --}}
            <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-xs space-y-4">
                <h2 class="text-xs font-bold text-slate-800 uppercase tracking-wider pb-2 border-b border-slate-100">
                    Applicant Corporate Entity
                </h2>
                <dl class="grid grid-cols-2 gap-3 text-xs">
                    <div class="col-span-2">
                        <dt class="text-slate-500 font-medium">Corporate Legal Name</dt>
                        <dd class="font-bold text-slate-900 mt-0.5">{{ $application->organisation->name }}</dd>
                    </div>
                    <div>
                        <dt class="text-slate-500 font-medium">CAC Registration No.</dt>
                        <dd class="font-mono font-bold text-slate-900 mt-0.5">{{ $application->organisation->rc_number ?? '—' }}</dd>
                    </div>
                    <div>
                        <dt class="text-slate-500 font-medium">Primary Sector</dt>
                        <dd class="font-bold text-slate-900 mt-0.5">{{ ucfirst($application->organisation->org_type ?? 'telecom') }}</dd>
                    </div>
                    <div>
                        <dt class="text-slate-500 font-medium">Submitting Officer</dt>
                        <dd class="font-bold text-slate-900 mt-0.5">{{ $application->user->name }}</dd>
                    </div>
                    <div>
                        <dt class="text-slate-500 font-medium">Contact Email</dt>
                        <dd class="font-bold text-slate-900 mt-0.5">{{ $application->user->email }}</dd>
                    </div>
                </dl>
            </div>

        </div>

        {{-- Submitted Specifications Grid --}}
        @if(!empty($application->form_data))
        <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-xs space-y-4">
            <h2 class="text-xs font-bold text-slate-800 uppercase tracking-wider pb-2 border-b border-slate-100">
                Declared Technical Specifications
            </h2>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-xs">
                @foreach($application->form_data as $fKey => $fVal)
                    <div class="p-3 bg-slate-50 rounded-lg">
                        <dt class="text-slate-500 font-semibold uppercase text-[10px]">{{ str_replace('_', ' ', $fKey) }}</dt>
                        <dd class="text-slate-900 font-bold mt-1">
                            @if(is_bool($fVal))
                                {{ $fVal ? 'Yes' : 'No' }}
                            @elseif(is_array($fVal))
                                {{ implode(', ', $fVal) }}
                            @else
                                {{ $fVal }}
                            @endif
                        </dd>
                    </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>

    {{-- TAB 2: DOCUMENT VERIFICATION VAULT --}}
    <div x-show="tab === 'documents'" class="space-y-6" style="display: none;">
        <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-xs space-y-4">
            <div class="flex items-center justify-between pb-2 border-b border-slate-100">
                <div>
                    <h2 class="text-xs font-bold text-slate-800 uppercase tracking-wider">Document Verification & Clearance Vault</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Verify uploaded engineering drawings, EIA clearances, and CAC certificates.</p>
                </div>
            </div>

            <div class="divide-y divide-slate-100">
                @forelse($application->documents as $doc)
                    <div class="py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4 text-xs">
                        <div class="min-w-0">
                            <div class="flex items-center gap-2">
                                <span class="font-bold text-slate-900">{{ $doc->title }}</span>
                                <span class="text-[10px] px-2 py-0.5 rounded font-bold
                                    {{ $doc->status === 'verified' ? 'bg-green-100 text-green-800' : ($doc->status === 'rejected' ? 'bg-red-100 text-red-800' : 'bg-amber-100 text-amber-800') }}">
                                    {{ ucfirst($doc->status) }}
                                </span>
                            </div>
                            <p class="text-[11px] text-slate-500 mt-0.5">
                                {{ $doc->original_name }} · {{ number_format($doc->file_size / 1024, 1) }} KB · Uploaded {{ $doc->created_at->format('d M Y') }}
                            </p>
                            @if($doc->rejection_reason)
                                <p class="text-[11px] text-red-600 font-semibold mt-1">Rejection Note: {{ $doc->rejection_reason }}</p>
                            @endif
                        </div>

                        <div class="flex items-center gap-3">
                            <a href="{{ route('portal.applications.documents.download', [$application, $doc]) }}"
                               class="text-pipra-800 hover:text-pipra-900 font-bold underline">
                                Download File &darr;
                            </a>

                            {{-- Verification Action Form --}}
                            <form method="POST" action="{{ route('staff.applications.documents.verify', [$application, $doc]) }}" class="inline-flex gap-2">
                                @csrf
                                <button type="submit" name="status" value="verified"
                                        class="px-2.5 py-1 text-xs font-bold rounded bg-green-50 text-green-700 hover:bg-green-100 border border-green-200">
                                    ✓ Approve
                                </button>
                                <button type="button" @click="document.getElementById('reject-box-{{ $doc->id }}').classList.toggle('hidden')"
                                        class="px-2.5 py-1 text-xs font-bold rounded bg-red-50 text-red-700 hover:bg-red-100 border border-red-200">
                                    ✕ Reject
                                </button>
                            </form>
                        </div>
                    </div>

                    {{-- Hidden Rejection Reason Input --}}
                    <div id="reject-box-{{ $doc->id }}" class="hidden p-3 bg-red-50 rounded-lg text-xs space-y-2 mb-2">
                        <form method="POST" action="{{ route('staff.applications.documents.verify', [$application, $doc]) }}">
                            @csrf
                            <input type="hidden" name="status" value="rejected">
                            <label class="block font-bold text-red-900">Reason for Rejecting {{ $doc->title }}</label>
                            <input type="text" name="rejection_reason" required placeholder="e.g., Unclear route alignment, missing stamp"
                                   class="w-full text-xs border-red-300 rounded-md">
                            <button type="submit" class="mt-2 bg-red-700 text-white font-bold px-3 py-1 rounded text-xs">
                                Submit Rejection
                            </button>
                        </form>
                    </div>
                @empty
                    <p class="text-xs text-slate-400 py-6 text-center">No documents have been uploaded for this application.</p>
                @endforelse
            </div>
        </div>
    </div>

    {{-- TAB 3: INTAKE & DEFICIENCIES --}}
    <div x-show="tab === 'screening'" class="space-y-6" style="display: none;">

        {{-- Issue Deficiency Notice Form --}}
        <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-xs space-y-4">
            <h2 class="text-xs font-bold text-slate-800 uppercase tracking-wider pb-2 border-b border-slate-100">
                Issue Structured Deficiency Notice
            </h2>
            <p class="text-xs text-slate-500">
                Issuing a Deficiency Notice notifies the applicant and automatically pauses the statutory 5-working-day SLA clock until resubmission.
            </p>

            <form method="POST" action="{{ route('staff.applications.screening.deficiency', $application) }}" class="space-y-4">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Notice Title <span class="text-red-500">*</span></label>
                        <input type="text" name="title" required placeholder="e.g., Incomplete Highway Crossing Drawing"
                               class="w-full text-xs border-slate-300 rounded-lg shadow-xs focus:ring-pipra-500 focus:border-pipra-500">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Deficiency Category <span class="text-red-500">*</span></label>
                        <select name="deficiency_type" required class="w-full text-xs border-slate-300 rounded-lg shadow-xs focus:ring-pipra-500 focus:border-pipra-500">
                            <option value="incomplete_documents">Incomplete / Missing Documents</option>
                            <option value="technical_clarification">Engineering / Technical Clarification</option>
                            <option value="alignment_deviation">Route Alignment / Setback Deviation</option>
                            <option value="payment_query">Tariff / Fee Query</option>
                            <option value="other">General Non-Compliance</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Detailed Description of Deficiency <span class="text-red-500">*</span></label>
                    <textarea name="description" rows="3" required placeholder="Describe the specific discrepancy observed..."
                              class="w-full text-xs border-slate-300 rounded-lg shadow-xs focus:ring-pipra-500 focus:border-pipra-500"></textarea>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Mandatory Remedial Action Required <span class="text-red-500">*</span></label>
                    <textarea name="required_action" rows="2" required placeholder="Specify exactly what document, survey, or modification the applicant must submit..."
                              class="w-full text-xs border-slate-300 rounded-lg shadow-xs focus:ring-pipra-500 focus:border-pipra-500"></textarea>
                </div>

                <div class="text-right">
                    <button type="submit" class="bg-amber-600 hover:bg-amber-700 text-white text-xs font-bold px-5 py-2.5 rounded-lg transition shadow-xs">
                        ⚠️ Issue Deficiency Notice & Pause Clock
                    </button>
                </div>
            </form>
        </div>

        {{-- Existing Deficiency Notices List --}}
        <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-xs space-y-4">
            <h2 class="text-xs font-bold text-slate-800 uppercase tracking-wider pb-2 border-b border-slate-100">
                Deficiency Notices History
            </h2>
            <div class="space-y-4">
                @forelse($application->deficiencies as $def)
                    <div class="p-4 rounded-xl border {{ $def->status === 'open' ? 'border-amber-300 bg-amber-50/50' : 'border-slate-200 bg-slate-50' }} space-y-2 text-xs">
                        <div class="flex justify-between items-center">
                            <span class="font-bold text-slate-900">#{{ $def->id }} — {{ $def->title }}</span>
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase {{ $def->status === 'open' ? 'bg-amber-200 text-amber-900' : 'bg-green-100 text-green-800' }}">
                                {{ $def->status }}
                            </span>
                        </div>
                        <p class="text-slate-700">{{ $def->description }}</p>
                        <p class="text-slate-500"><strong>Action:</strong> {{ $def->required_action }}</p>
                        @if($def->applicant_response)
                            <div class="mt-2 p-2.5 bg-white rounded border border-slate-200">
                                <span class="font-bold text-emerald-800 text-[11px] block">Applicant Response ({{ $def->responded_at?->format('d M Y') }}):</span>
                                <p class="text-slate-700 mt-0.5">{{ $def->applicant_response }}</p>
                            </div>
                        @endif
                    </div>
                @empty
                    <p class="text-xs text-slate-400 text-center py-4">No deficiency notices recorded on this application.</p>
                @endforelse
            </div>
        </div>

    </div>

    {{-- TAB 4: TECHNICAL REVIEW --}}
    <div x-show="tab === 'tech_review'" class="space-y-6" style="display: none;">
        <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-xs space-y-4">
            <h2 class="text-xs font-bold text-slate-800 uppercase tracking-wider pb-2 border-b border-slate-100">
                Submit Engineering & Technical Review Evaluation
            </h2>

            <form method="POST" action="{{ route('staff.applications.technical_review', $application) }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Technical Recommendation <span class="text-red-500">*</span></label>
                    <select name="recommendation" required class="w-full text-xs border-slate-300 rounded-lg shadow-xs focus:ring-pipra-500 focus:border-pipra-500">
                        <option value="approve_for_inspection">Approve & Route to On-Site Field Inspection</option>
                        <option value="approve_for_clearance">Approve & Route to Security Agency Clearance</option>
                        <option value="approve_direct">Approve Directly & Route to Fee Billing</option>
                        <option value="recommend_rejection">Recommend Rejection to Approving Director</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Engineering Assessment Notes</label>
                    <textarea name="notes" rows="4" placeholder="Evaluation of trench depth, tower setback, soil reports, structural stability..."
                              class="w-full text-xs border-slate-300 rounded-lg shadow-xs focus:ring-pipra-500 focus:border-pipra-500"></textarea>
                </div>

                <div class="text-right">
                    <button type="submit" class="bg-pipra-800 hover:bg-pipra-700 text-white text-xs font-bold px-5 py-2.5 rounded-lg transition shadow-xs">
                        Submit Technical Evaluation &rarr;
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- TAB 5: SITE INSPECTIONS --}}
    <div x-show="tab === 'inspections'" class="space-y-6" style="display: none;">

        {{-- Schedule Inspection Form --}}
        <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-xs space-y-4">
            <h2 class="text-xs font-bold text-slate-800 uppercase tracking-wider pb-2 border-b border-slate-100">
                Schedule Field Inspection
            </h2>

            <form method="POST" action="{{ route('staff.applications.inspections.schedule', $application) }}" class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Inspection Date & Time <span class="text-red-500">*</span></label>
                    <input type="datetime-local" name="scheduled_at" required
                           class="w-full text-xs border-slate-300 rounded-lg shadow-xs focus:ring-pipra-500 focus:border-pipra-500">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Designated Field Inspector <span class="text-red-500">*</span></label>
                    <select name="inspector_user_id" required class="w-full text-xs border-slate-300 rounded-lg shadow-xs focus:ring-pipra-500 focus:border-pipra-500">
                        @foreach($staffUsers as $su)
                            <option value="{{ $su->id }}">{{ $su->name }} ({{ $su->department ?? 'Inspections' }})</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Inspection Category</label>
                    <select name="inspection_type" class="w-full text-xs border-slate-300 rounded-lg shadow-xs focus:ring-pipra-500 focus:border-pipra-500">
                        <option value="site_verification">Pre-Approval Site Verification</option>
                        <option value="pre_construction">Pre-Construction Alignment Check</option>
                        <option value="reinstatement">Road Reinstatement & Restoration Audit</option>
                        <option value="annual_compliance">Annual Asset Regularisation Audit</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Site Contact Phone</label>
                    <input type="text" name="site_contact_phone" placeholder="+234 803 000 0000"
                           class="w-full text-xs border-slate-300 rounded-lg shadow-xs focus:ring-pipra-500 focus:border-pipra-500">
                </div>
                <div class="sm:col-span-2 text-right">
                    <button type="submit" class="bg-cyan-700 hover:bg-cyan-600 text-white text-xs font-bold px-5 py-2 rounded-lg transition shadow-xs">
                        + Schedule Field Inspection
                    </button>
                </div>
            </form>
        </div>

        {{-- Scheduled / Completed Inspections List --}}
        <div class="space-y-4">
            @forelse($application->inspections as $insp)
                <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-xs space-y-4">
                    <div class="flex justify-between items-center pb-2 border-b border-slate-100 text-xs">
                        <span class="font-bold text-slate-900">{{ $insp->inspection_number }} · {{ ucwords(str_replace('_', ' ', $insp->inspection_type)) }}</span>
                        <span class="px-2 py-0.5 rounded font-bold uppercase {{ $insp->status === 'completed' ? 'bg-green-100 text-green-800' : 'bg-cyan-100 text-cyan-800' }}">
                            {{ $insp->status }}
                        </span>
                    </div>

                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 text-xs">
                        <div><dt class="text-slate-400">Scheduled Date</dt><dd class="font-semibold">{{ $insp->scheduled_at->format('d M Y, h:i A') }}</dd></div>
                        <div><dt class="text-slate-400">Inspector</dt><dd class="font-semibold">{{ $insp->inspector?->name ?? 'Unassigned' }}</dd></div>
                        <div><dt class="text-slate-400">Recommendation</dt><dd class="font-semibold">{{ ucfirst(str_replace('_', ' ', $insp->recommendation ?? 'Pending')) }}</dd></div>
                    </div>

                    @if($insp->status === 'scheduled')
                        {{-- Inspector Findings Form --}}
                        <form method="POST" action="{{ route('staff.inspections.findings', $insp) }}" class="pt-3 border-t border-slate-100 space-y-3">
                            @csrf
                            <h3 class="text-xs font-bold text-slate-800">Record Field Findings & Verification</h3>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-[11px] font-bold text-slate-600 mb-1">Verified Latitude</label>
                                    <input type="number" step="any" name="actual_latitude" value="{{ $application->coordinates_lat }}"
                                           class="w-full text-xs border-slate-300 rounded-md">
                                </div>
                                <div>
                                    <label class="block text-[11px] font-bold text-slate-600 mb-1">Verified Longitude</label>
                                    <input type="number" step="any" name="actual_longitude" value="{{ $application->coordinates_lng }}"
                                           class="w-full text-xs border-slate-300 rounded-md">
                                </div>
                            </div>
                            <div>
                                <label class="block text-[11px] font-bold text-slate-600 mb-1">Recommendation <span class="text-red-500">*</span></label>
                                <select name="recommendation" required class="w-full text-xs border-slate-300 rounded-md">
                                    <option value="approve">Approve (Site conforms with all guidelines)</option>
                                    <option value="approve_with_conditions">Approve with Special Conditions</option>
                                    <option value="remediation_required">Remediation Required (Re-inspection Needed)</option>
                                    <option value="reject">Reject (Unsafe setback distance / non-conforming)</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-[11px] font-bold text-slate-600 mb-1">Findings Summary <span class="text-red-500">*</span></label>
                                <textarea name="findings_summary" rows="3" required placeholder="Verification of trench depth, setback from buildings, soil stability..."
                                          class="w-full text-xs border-slate-300 rounded-md"></textarea>
                            </div>
                            <button type="submit" class="bg-slate-900 text-white text-xs font-bold px-4 py-2 rounded-lg">
                                Submit Inspection Findings
                            </button>
                        </form>
                    @else
                        <div class="p-3 bg-slate-50 rounded-lg text-xs">
                            <span class="font-bold text-slate-700 block mb-1">Filed Findings:</span>
                            <p class="text-slate-600">{{ $insp->findings_summary }}</p>
                        </div>
                    @endif
                </div>
            @empty
                <p class="text-xs text-slate-400 text-center py-6">No inspections have been conducted yet.</p>
            @endforelse
        </div>

    </div>

    {{-- TAB 6: SECURITY LIAISON --}}
    <div x-show="tab === 'security'" class="space-y-6" style="display: none;">
        <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-xs space-y-4">
            <h2 class="text-xs font-bold text-slate-800 uppercase tracking-wider pb-2 border-b border-slate-100">
                External Security Clearance Liaison (DSS / Police / NSCDC)
            </h2>

            <form method="POST" action="{{ route('staff.applications.security_clearance.request', $application) }}" class="space-y-3">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Security Agency <span class="text-red-500">*</span></label>
                        <select name="external_agency" required class="w-full text-xs border-slate-300 rounded-lg">
                            <option value="Department of State Services (DSS)">Department of State Services (DSS)</option>
                            <option value="Nigeria Police Force (Plateau State Command)">Nigeria Police Force (Plateau State Command)</option>
                            <option value="Nigeria Security and Civil Defence Corps (NSCDC)">NSCDC Critical Infrastructure Protection Unit</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Agency Tracking Ref (Optional)</label>
                        <input type="text" name="agency_tracking_reference" placeholder="e.g., DSS/PL/CIP/2026/09"
                               class="w-full text-xs border-slate-300 rounded-lg">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Notes / Security Dossier Summary</label>
                    <textarea name="notes" rows="2" class="w-full text-xs border-slate-300 rounded-lg"></textarea>
                </div>
                <div class="text-right">
                    <button type="submit" class="bg-slate-900 text-white text-xs font-bold px-4 py-2 rounded-lg">
                        Dispatch Security Clearance Request
                    </button>
                </div>
            </form>

            <div class="space-y-3 pt-4 border-t border-slate-100">
                @foreach($application->securityClearances as $sc)
                    <div class="p-3 bg-slate-50 rounded-lg text-xs flex justify-between items-center">
                        <div>
                            <span class="font-bold text-slate-800">{{ $sc->clearance_reference }} · {{ $sc->external_agency }}</span>
                            <span class="block text-slate-400">Requested: {{ $sc->requested_at->format('d M Y') }}</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="px-2 py-0.5 rounded font-bold uppercase {{ $sc->status === 'cleared' ? 'bg-green-100 text-green-800' : 'bg-amber-100 text-amber-800' }}">
                                {{ $sc->status }}
                            </span>
                            @if($sc->status === 'pending')
                                <form method="POST" action="{{ route('staff.security_clearance.update', $sc) }}">
                                    @csrf
                                    <input type="hidden" name="status" value="cleared">
                                    <button type="submit" class="bg-green-700 text-white text-xs font-bold px-3 py-1 rounded">
                                        Mark Cleared ✓
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- TAB 7: TARIFFS & BILLING --}}
    <div x-show="tab === 'finance'" class="space-y-6" style="display: none;">

        {{-- Assessment Generator --}}
        <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-xs space-y-4">
            <div class="flex justify-between items-center pb-2 border-b border-slate-100">
                <div>
                    <h2 class="text-xs font-bold text-slate-800 uppercase tracking-wider">Statutory Demand Notice / Fee Assessment</h2>
                    <p class="text-xs text-slate-500">Calculate official tariffs based on gazetted fee schedules.</p>
                </div>
            </div>

            @if($assessment = $application->feeAssessments->first())
                <div class="p-4 bg-emerald-50/50 border border-emerald-200 rounded-xl space-y-3 text-xs">
                    <div class="flex justify-between items-center">
                        <span class="font-mono font-bold text-slate-900">{{ $assessment->assessment_number }}</span>
                        <span class="px-2 py-0.5 rounded font-bold uppercase {{ $assessment->status === 'paid' ? 'bg-green-100 text-green-800' : 'bg-amber-100 text-amber-800' }}">
                            {{ $assessment->status }}
                        </span>
                    </div>

                    <div class="divide-y divide-emerald-100">
                        @foreach($assessment->items as $item)
                            <div class="py-2 flex justify-between">
                                <span class="text-slate-700">{{ $item->name }} ({{ $item->quantity }} @ ₦{{ number_format($item->unit_rate, 2) }})</span>
                                <span class="font-bold text-slate-900">₦{{ number_format($item->total_amount, 2) }}</span>
                            </div>
                        @endforeach
                    </div>

                    <div class="pt-2 border-t border-emerald-200 flex justify-between font-bold text-sm">
                        <span>Total Assessed Amount:</span>
                        <span class="text-emerald-900">₦{{ number_format($assessment->total_amount, 2) }}</span>
                    </div>
                </div>

                {{-- Record Payment & Verification --}}
                <div class="p-4 bg-slate-50 rounded-xl border border-slate-200 space-y-3 text-xs">
                    <h3 class="font-bold text-slate-800">Record / Verify Bank Credit</h3>

                    @if($payment = $assessment->payments->first())
                        <div class="p-3 bg-white rounded border border-slate-200 flex justify-between items-center">
                            <div>
                                <span class="font-bold font-mono">{{ $payment->payment_reference }}</span>
                                <span class="block text-slate-400">RRR: {{ $payment->transaction_reference }} · ₦{{ number_format($payment->amount, 2) }}</span>
                            </div>
                            <div>
                                @if($payment->status === 'verified')
                                    <span class="px-2 py-0.5 rounded bg-green-100 text-green-800 font-bold uppercase">Verified ✓</span>
                                @else
                                    <form method="POST" action="{{ route('staff.payments.verify', $payment) }}">
                                        @csrf
                                        <button type="submit" class="bg-green-700 text-white font-bold px-3 py-1 rounded">
                                            Verify Payment
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    @else
                        <form method="POST" action="{{ route('staff.assessments.payments.record', $assessment) }}" class="grid grid-cols-1 sm:grid-cols-3 gap-3 items-end">
                            @csrf
                            <div>
                                <label class="block font-bold text-slate-700 mb-1">Amount (NGN)</label>
                                <input type="number" step="0.01" name="amount" value="{{ $assessment->total_amount }}" required
                                       class="w-full text-xs border-slate-300 rounded-md">
                            </div>
                            <div>
                                <label class="block font-bold text-slate-700 mb-1">Transaction Ref / RRR</label>
                                <input type="text" name="transaction_reference" required placeholder="RRR-2026-..."
                                       class="w-full text-xs border-slate-300 rounded-md">
                            </div>
                            <input type="hidden" name="payment_channel" value="bank_transfer">
                            <div>
                                <button type="submit" class="w-full bg-slate-800 text-white font-bold py-2 rounded-md">
                                    Log Payment Receipt
                                </button>
                            </div>
                        </form>
                    @endif
                </div>
            @else
                <form method="POST" action="{{ route('staff.applications.assessments.generate', $application) }}" class="space-y-3">
                    @csrf
                    <p class="text-xs text-slate-600">Click below to generate the formal Demand Notice based on the declared infrastructure parameters.</p>
                    <button type="submit" class="bg-emerald-700 text-white text-xs font-bold px-5 py-2.5 rounded-lg shadow-xs">
                        Generate Demand Notice / Assessment
                    </button>
                </form>
            @endif
        </div>

    </div>

    {{-- TAB 8: EXECUTIVE DECISION & PERMIT --}}
    <div x-show="tab === 'approval'" class="space-y-6" style="display: none;">
        <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-xs space-y-4">
            <h2 class="text-xs font-bold text-slate-800 uppercase tracking-wider pb-2 border-b border-slate-100">
                Director / Executive Approval Gate
            </h2>

            @if($application->status === 'approved')
                <div class="p-4 bg-green-50 border border-green-200 rounded-xl text-xs text-green-900 space-y-2">
                    <p class="font-bold text-sm">✓ Statutory Approval Granted</p>
                    <p>Decided by: <strong>{{ $application->decidedBy?->name ?? 'Approving Director' }}</strong> on {{ $application->decision_at?->format('d M Y, h:i A') }}</p>
                    @if($application->decision_notes)
                        <p><strong>Executive Notes:</strong> {{ $application->decision_notes }}</p>
                    @endif

                    @if(!$application->permit)
                        <div class="pt-2">
                            <form method="POST" action="{{ route('staff.applications.permit.issue', $application) }}">
                                @csrf
                                <button type="submit" class="bg-emerald-800 text-white font-bold px-5 py-2.5 rounded-lg">
                                    📜 Generate Official Permit & PDF
                                </button>
                            </form>
                        </div>
                    @endif
                </div>
            @elseif($application->status === 'permit_issued')
                <div class="p-4 bg-emerald-50 border border-emerald-200 rounded-xl text-xs text-emerald-900 flex justify-between items-center">
                    <div>
                        <p class="font-bold text-sm">Statutory Permit Active: {{ $application->permit->permit_number }}</p>
                        <p class="text-[11px] text-emerald-700">Valid until: {{ $application->permit->expiry_date->format('d M Y') }}</p>
                    </div>
                    <a href="{{ route('staff.permits.pdf', $application->permit) }}"
                       class="bg-emerald-800 text-white font-bold px-4 py-2 rounded-lg">
                        Download Permit PDF &darr;
                    </a>
                </div>
            @else
                <form method="POST" action="{{ route('staff.applications.decision', $application) }}" class="space-y-3">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Executive Decision <span class="text-red-500">*</span></label>
                        <select name="decision" required class="w-full text-xs border-slate-300 rounded-lg">
                            <option value="approved">GRANT STATUTORY APPROVAL (Authorize Permit Issuance)</option>
                            <option value="rejected">DECLINE APPLICATION (Formal Rejection)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Executive Decision Minutes / Directive</label>
                        <textarea name="notes" rows="3" placeholder="Enter approval minutes or grounds for refusal..."
                                  class="w-full text-xs border-slate-300 rounded-lg"></textarea>
                    </div>
                    <div class="text-right">
                        <button type="submit" class="bg-slate-900 text-white text-xs font-bold px-6 py-2.5 rounded-lg">
                            Execute Formal Decision &rarr;
                        </button>
                    </div>
                </form>
            @endif
        </div>
    </div>

    {{-- TAB 9: AUDIT HISTORY --}}
    <div x-show="tab === 'audit'" class="space-y-6" style="display: none;">
        <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-xs space-y-4">
            <h2 class="text-xs font-bold text-slate-800 uppercase tracking-wider pb-2 border-b border-slate-100">
                Immutable Lifecycle Audit Log
            </h2>
            <div class="relative pl-6 space-y-6 before:absolute before:left-2 before:top-2 before:bottom-2 before:w-0.5 before:bg-slate-200">
                @foreach($application->statusHistories as $hist)
                    <div class="relative text-xs">
                        <span class="absolute -left-6 top-1 w-2.5 h-2.5 rounded-full bg-slate-800 border-2 border-white"></span>
                        <div class="flex justify-between items-center">
                            <span class="font-bold text-slate-900">{{ $hist->action_title }}</span>
                            <span class="text-slate-400">{{ $hist->created_at->format('d M Y, h:i:s A') }}</span>
                        </div>
                        <p class="text-slate-600 mt-0.5">{{ $hist->notes }}</p>
                        @if($hist->user)
                            <p class="text-[10px] text-slate-400">Officer: {{ $hist->user->name }}</p>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    </div>

</div>
@endsection
