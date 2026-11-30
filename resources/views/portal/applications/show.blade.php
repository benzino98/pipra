@extends('layouts.portal')

@section('title', 'Application ' . $application->reference_number)
@section('page_title', 'Application Details')

@section('content')
<div class="max-w-6xl mx-auto space-y-6">

    {{-- Breadcrumb & Top Bar --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <a href="{{ route('portal.applications.index') }}" class="text-xs text-slate-500 hover:text-pipra-700 flex items-center gap-1 font-medium">
            &larr; Back to My Applications
        </a>
        <div class="flex items-center gap-2">
            @if($application->status === 'draft')
                <a href="{{ route('portal.applications.edit', $application) }}"
                   class="bg-slate-800 hover:bg-slate-700 text-white text-xs font-semibold px-4 py-2 rounded-lg transition shadow-xs">
                    ✏ Edit Draft
                </a>
                <form method="POST" action="{{ route('portal.applications.submit', $application) }}" class="inline">
                    @csrf
                    <button type="submit"
                            class="bg-pipra-800 hover:bg-pipra-700 text-white text-xs font-semibold px-4 py-2 rounded-lg transition shadow-xs">
                        🚀 Submit Application
                    </button>
                </form>
            @else
                <a href="{{ route('portal.applications.receipt', $application) }}" target="_blank"
                   class="bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 text-xs font-semibold px-4 py-2 rounded-lg transition flex items-center gap-1.5 shadow-xs">
                    <span>📄</span> Formal Acknowledgement Slip
                </a>
            @endif
        </div>
    </div>

    {{-- Application Header Banner --}}
    <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-xs">
        <div class="flex flex-col md:flex-row md:items-start justify-between gap-4">
            <div>
                <div class="flex flex-wrap items-center gap-2">
                    <span class="text-xs font-mono font-bold px-2.5 py-1 bg-pipra-100 text-pipra-900 rounded">
                        {{ $application->reference_number }}
                    </span>
                    <span class="text-xs font-mono text-slate-500">
                        Tracking: <strong class="text-slate-800">{{ $application->tracking_code }}</strong>
                    </span>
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
                        $badge = $badgeColors[$application->status] ?? 'bg-slate-100 text-slate-700 border-slate-200';
                    @endphp
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold border {{ $badge }}">
                        {{ ucwords(str_replace('_', ' ', $application->status)) }}
                    </span>
                </div>

                <h1 class="text-2xl font-bold text-slate-900 mt-2">
                    {{ $application->project_title }}
                </h1>
                <p class="text-xs text-slate-500 mt-1">
                    {{ $application->service->name }} ({{ $application->service->code }}) · Submitted on behalf of <strong class="text-slate-800">{{ $application->organisation->name }}</strong>
                </p>
            </div>

            <div class="text-left md:text-right bg-slate-50 p-4 rounded-xl border border-slate-200 min-w-48">
                <span class="text-[11px] uppercase tracking-wider text-slate-400 block font-semibold">Assessed Tariff Fee</span>
                <span class="text-xl font-black text-pipra-900 block mt-0.5">
                    ₦{{ number_format($application->total_assessed_fee, 2) }}
                </span>
                <span class="text-[11px] font-semibold uppercase tracking-wider mt-1 inline-block px-2 py-0.5 rounded {{ $application->payment_status === 'paid' ? 'bg-green-100 text-green-800' : 'bg-amber-100 text-amber-800' }}">
                    Payment: {{ ucfirst($application->payment_status) }}
                </span>
            </div>
        </div>

        {{-- Workflow Stage Progression Strip --}}
        <div class="mt-6 pt-6 border-t border-slate-100">
            <h3 class="text-xs font-bold text-slate-700 uppercase tracking-wider mb-3">Regulatory Lifecycle Stage</h3>
            @php
                $stages = [
                    'Draft' => ['draft'],
                    'Intake Screening' => ['submitted', 'under_screening'],
                    'Technical & Inspection' => ['technical_review', 'inspection_scheduled', 'security_clearance'],
                    'Fee & Payment' => ['fee_assessed', 'awaiting_payment', 'payment_verified'],
                    'Final Approval' => ['pending_approval', 'approved'],
                    'Permit Issuance' => ['permit_issued'],
                ];
                $currentStageFound = false;
            @endphp
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-6 gap-2 text-center text-xs">
                @foreach($stages as $stageName => $matchedStatuses)
                    @php
                        $isCurrent = in_array($application->status, $matchedStatuses) || ($stageName === $application->current_stage);
                    @endphp
                    <div class="p-2.5 rounded-lg border {{ $isCurrent ? 'bg-pipra-900 text-white border-pipra-900 font-bold shadow-xs' : 'bg-slate-50 text-slate-600 border-slate-200' }}">
                        <span class="block text-[10px] uppercase tracking-wider text-slate-400 {{ $isCurrent ? 'text-pipra-gold-400' : '' }}">Gate</span>
                        <span class="block mt-0.5 leading-tight">{{ $stageName }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- ACTIVE DEFICIENCY NOTICE ALERT --}}
    @foreach($application->deficiencies->where('status', 'open') as $deficiency)
        <div class="bg-amber-50 border-2 border-amber-300 rounded-xl p-6 shadow-sm space-y-4">
            <div class="flex items-start justify-between gap-4">
                <div class="flex items-start gap-3">
                    <span class="text-2xl mt-0.5">⚠️</span>
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="text-xs font-bold text-amber-900 uppercase tracking-wider bg-amber-200 px-2.5 py-0.5 rounded">
                                Deficiency Notice #{{ $deficiency->id }}
                            </span>
                            @if($deficiency->due_date)
                                <span class="text-xs font-semibold text-red-700">
                                    Action Required by: {{ $deficiency->due_date->format('d M Y') }}
                                </span>
                            @endif
                        </div>
                        <h2 class="text-base font-bold text-amber-950 mt-1">
                            {{ $deficiency->title }}
                        </h2>
                        <p class="text-xs text-amber-900 mt-1 leading-relaxed">
                            {{ $deficiency->description }}
                        </p>
                        <div class="mt-2 text-xs bg-white/70 p-3 rounded-lg border border-amber-200 text-amber-900">
                            <strong>Mandatory Remedial Action:</strong> {{ $deficiency->required_action }}
                        </div>
                    </div>
                </div>
            </div>

            {{-- Deficiency Response Form --}}
            <form method="POST" action="{{ route('portal.applications.deficiencies.respond', [$application, $deficiency]) }}" enctype="multipart/form-data"
                  class="pt-4 border-t border-amber-200 space-y-3">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-amber-950 mb-1">
                        Your Written Clarification / Remedial Statement <span class="text-red-500">*</span>
                    </label>
                    <textarea name="applicant_response" rows="3" required placeholder="Describe the remediation actions taken, modifications made, or clarifications requested..."
                              class="w-full text-xs border-amber-300 rounded-lg shadow-xs focus:ring-pipra-500 focus:border-pipra-500"></textarea>
                </div>
                <div>
                    <label class="block text-xs font-bold text-amber-950 mb-1">
                        Upload Corrected / Replacement Document (Optional)
                    </label>
                    <input type="file" name="attachment"
                           class="w-full text-xs file:mr-2 file:py-1 file:px-3 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-amber-200 file:text-amber-900">
                </div>
                <div class="text-right">
                    <button type="submit"
                            class="bg-amber-800 hover:bg-amber-900 text-white text-xs font-bold px-5 py-2.5 rounded-lg transition shadow-xs">
                        Lodge Deficiency Response &rarr;
                    </button>
                </div>
            </form>
        </div>
    @endforeach

    {{-- Two Column Grid: Details & Documents --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Left 2 Columns: Project Details & Technical Specifications --}}
        <div class="lg:col-span-2 space-y-6">

            {{-- Site & Location Details --}}
            <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-xs space-y-4">
                <h2 class="text-sm font-bold text-slate-800 uppercase tracking-wider pb-2 border-b border-slate-100">
                    Geographic & Infrastructure Location
                </h2>
                <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                    <div>
                        <dt class="text-slate-500 font-medium">Plateau State LGA</dt>
                        <dd class="text-slate-900 font-semibold mt-0.5">{{ $application->lga ?? 'Plateau State' }}</dd>
                    </div>
                    <div>
                        <dt class="text-slate-500 font-medium">Specific Site / Corridor Address</dt>
                        <dd class="text-slate-900 font-semibold mt-0.5">{{ $application->location_address ?? '—' }}</dd>
                    </div>
                    @if($application->coordinates_lat && $application->coordinates_lng)
                    <div>
                        <dt class="text-slate-500 font-medium">GIS Coordinates</dt>
                        <dd class="font-mono text-slate-900 font-semibold mt-0.5">
                            {{ $application->coordinates_lat }}, {{ $application->coordinates_lng }}
                        </dd>
                    </div>
                    @endif
                    @if($application->route_length_meters)
                    <div>
                        <dt class="text-slate-500 font-medium">Linear Distance</dt>
                        <dd class="text-slate-900 font-semibold mt-0.5">{{ number_format($application->route_length_meters, 2) }} Metres</dd>
                    </div>
                    @endif
                    @if($application->mast_count)
                    <div>
                        <dt class="text-slate-500 font-medium">Mast / Tower Structures</dt>
                        <dd class="text-slate-900 font-semibold mt-0.5">{{ $application->mast_count }} Tower(s)</dd>
                    </div>
                    @endif
                    @if($application->pole_count)
                    <div>
                        <dt class="text-slate-500 font-medium">Utility Poles</dt>
                        <dd class="text-slate-900 font-semibold mt-0.5">{{ $application->pole_count }} Pole(s)</dd>
                    </div>
                    @endif
                </dl>
            </div>

            {{-- Technical Form Data Specifications --}}
            @if(!empty($application->form_data))
            <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-xs space-y-4">
                <h2 class="text-sm font-bold text-slate-800 uppercase tracking-wider pb-2 border-b border-slate-100">
                    Submitted Technical Specifications
                </h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                    @foreach($application->form_data as $key => $val)
                        <div class="{{ is_string($val) && strlen($val) > 40 ? 'sm:col-span-2' : '' }}">
                            <dt class="text-slate-500 font-medium capitalize">{{ str_replace('_', ' ', $key) }}</dt>
                            <dd class="text-slate-900 font-semibold mt-0.5">
                                @if(is_bool($val))
                                    {{ $val ? 'Yes (Confirmed)' : 'No' }}
                                @elseif(is_array($val))
                                    {{ implode(', ', $val) }}
                                @else
                                    {{ $val }}
                                @endif
                            </dd>
                        </div>
                    @endforeach
                </div>
            </div>
            @endif

            {{-- Status History Audit Trail --}}
            <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-xs space-y-4">
                <h2 class="text-sm font-bold text-slate-800 uppercase tracking-wider pb-2 border-b border-slate-100">
                    Status History & Audit Timeline
                </h2>
                <div class="relative pl-6 space-y-6 before:absolute before:left-2 before:top-2 before:bottom-2 before:w-0.5 before:bg-slate-200">
                    @forelse($application->statusHistories as $history)
                        <div class="relative">
                            <span class="absolute -left-6 top-1 w-2.5 h-2.5 rounded-full bg-pipra-600 border-2 border-white"></span>
                            <div class="flex items-center justify-between text-xs">
                                <span class="font-bold text-slate-900">{{ $history->action_title }}</span>
                                <span class="text-slate-400">{{ $history->created_at->format('d M Y, h:i A') }}</span>
                            </div>
                            <p class="text-xs text-slate-600 mt-0.5 leading-relaxed">{{ $history->notes }}</p>
                            @if($history->user)
                                <p class="text-[10px] text-slate-400 mt-0.5">Actor: {{ $history->user->name }}</p>
                            @endif
                        </div>
                    @empty
                        <p class="text-xs text-slate-400">No status updates recorded yet.</p>
                    @endforelse
                </div>
            </div>

        </div>

        {{-- Right Column: Documents & Service Info --}}
        <div class="space-y-6">

            {{-- Application Documents Vault --}}
            <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-xs space-y-4">
                <div class="flex items-center justify-between pb-2 border-b border-slate-100">
                    <h2 class="text-sm font-bold text-slate-800 uppercase tracking-wider">
                        Document Vault
                    </h2>
                    <span class="text-xs font-semibold text-pipra-700 bg-pipra-50 px-2 py-0.5 rounded">
                        {{ $application->documents->count() }} Files
                    </span>
                </div>

                <div class="divide-y divide-slate-100">
                    @forelse($application->documents as $doc)
                        <div class="py-3 flex items-center justify-between text-xs gap-2">
                            <div class="min-w-0">
                                <p class="font-bold text-slate-900 truncate">{{ $doc->title }}</p>
                                <p class="text-[11px] text-slate-400 truncate">
                                    {{ $doc->original_name }} · {{ number_format($doc->file_size / 1024, 0) }} KB
                                </p>
                                <span class="inline-block mt-0.5 text-[10px] px-1.5 py-0.2 rounded font-medium
                                    {{ $doc->status === 'verified' ? 'bg-green-100 text-green-800' : ($doc->status === 'rejected' ? 'bg-red-100 text-red-800' : 'bg-slate-100 text-slate-600') }}">
                                    {{ ucfirst($doc->status) }}
                                </span>
                            </div>
                            <a href="{{ route('portal.applications.documents.download', [$application, $doc]) }}"
                               class="text-xs font-semibold text-pipra-700 hover:text-pipra-900 whitespace-nowrap">
                                Download &darr;
                            </a>
                        </div>
                    @empty
                        <p class="text-xs text-slate-400 py-3 text-center">No documents uploaded yet.</p>
                    @endforelse
                </div>

                {{-- Supplemental Upload Form --}}
                <div class="pt-4 border-t border-slate-100">
                    <form method="POST" action="{{ route('portal.applications.documents.upload', $application) }}" enctype="multipart/form-data" class="space-y-2">
                        @csrf
                        <input type="hidden" name="document_type" value="supplemental_document">
                        <input type="text" name="title" required placeholder="Label for additional file..."
                               class="w-full text-xs border-slate-300 rounded-lg shadow-xs focus:ring-pipra-500 focus:border-pipra-500">
                        <input type="file" name="document_file" required
                               class="w-full text-xs file:mr-2 file:py-1 file:px-2 file:rounded file:border-0 file:text-[11px] file:bg-slate-100 file:text-slate-700">
                        <button type="submit" class="w-full bg-slate-800 hover:bg-slate-700 text-white text-xs font-semibold py-1.5 rounded-lg transition">
                            + Attach Supplemental File
                        </button>
                    </form>
                </div>
            </div>

            {{-- Statutory Compliance Summary --}}
            <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-xs space-y-3 text-xs">
                <h3 class="font-bold text-slate-800 uppercase tracking-wider text-[11px]">SLA & Statutory Mandate</h3>
                <div class="space-y-2 text-slate-600">
                    <div class="flex justify-between">
                        <span>Target SLA:</span>
                        <strong class="text-emerald-700">{{ $application->service->target_sla_days }} Working Days</strong>
                    </div>
                    <div class="flex justify-between">
                        <span>Legal Authority:</span>
                        <span class="text-right text-slate-700 font-medium">{{ $application->service->legal_basis ?? 'PIPRA Law 2017' }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Permit Validity:</span>
                        <strong class="text-slate-800">{{ $application->service->validity_months }} Months from issuance</strong>
                    </div>
                </div>
            </div>

        </div>

    </div>

</div>
@endsection
