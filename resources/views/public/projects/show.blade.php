@extends('layouts.public')

@section('title', $project->title . ' — PPP Public Disclosure | PIPRA Plateau State')
@section('meta_description', 'Plateau State Public-Private Partnership disclosure for ' . $project->title . '. Sponsoring agency, procurement stage, capital cost, and milestones.')

@section('main')
<!-- Breadcrumbs & Header -->
<div class="bg-pipra-950 text-white py-10 border-b border-pipra-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav class="flex items-center space-x-2 text-xs text-slate-400 mb-4">
            <a href="{{ route('home') }}" class="hover:text-white">Home</a>
            <span>&rsaquo;</span>
            <a href="{{ route('projects.index') }}" class="hover:text-white">Projects Pipeline</a>
            <span>&rsaquo;</span>
            <span class="text-pipra-gold-400 font-medium truncate max-w-sm">{{ $project->title }}</span>
        </nav>

        <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-6">
            <div>
                <div class="flex items-center space-x-2 mb-2">
                    <span class="text-xs font-mono bg-pipra-900 border border-pipra-700 px-2 py-0.5 rounded text-pipra-gold-400">{{ $project->project_code }}</span>
                    <span class="text-xs bg-slate-800 text-slate-200 px-2.5 py-0.5 rounded-full">{{ $project->sector }}</span>
                    @if($project->is_open_for_investment)
                        <span class="text-xs font-bold bg-amber-900 text-amber-200 px-2 py-0.5 rounded border border-amber-600">Open for EOI</span>
                    @endif
                </div>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-white leading-tight max-w-4xl">{{ $project->title }}</h1>
                <p class="text-xs text-gray-400 mt-2">
                    Sponsoring MDA: <strong>{{ $project->sponsoring_mda }}</strong> • Location: <strong>{{ $project->lga }} LGA</strong> • Updated: {{ $project->updated_at->format('d M Y') }}
                </p>
            </div>

            @if($project->is_open_for_investment)
                <a href="{{ route('invest.enquiry') }}?project_id={{ $project->id }}" class="shrink-0 bg-pipra-gold-400 hover:bg-pipra-gold-300 text-pipra-950 font-bold px-6 py-3 rounded-md text-xs shadow-md transition">
                    Express Investment Interest (EOI) &rarr;
                </a>
            @endif
        </div>
    </div>
</div>

<!-- Main Content Grid -->
<div class="py-12 bg-pipra-sand">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        @if(session('error'))
            <div class="mb-6 bg-amber-50 border border-amber-300 text-amber-900 rounded-lg px-4 py-3 text-xs font-medium">
                {{ session('error') }}
            </div>
        @endif
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            <!-- Left Main Column: Project Disclosures -->
            <div class="lg:col-span-8 space-y-8">
                <!-- 1. Plateau State Disclosure Framework Card -->
                <div class="bg-white rounded-lg border border-slate-200 p-6 sm:p-8 shadow-xs">
                    <div class="flex items-center justify-between pb-4 border-b border-slate-100 mb-6">
                        <h2 class="text-lg font-bold text-slate-900">1. Basic Project Information</h2>
                        <span class="text-xs px-2.5 py-0.5 rounded bg-emerald-50 text-emerald-800 font-semibold border border-emerald-200">
                            Verified Disclosure
                        </span>
                    </div>

                    <div class="prose max-w-none text-xs sm:text-sm text-slate-700 space-y-4">
                        <p class="leading-relaxed">{{ $project->description }}</p>

                        @if($project->public_rationale)
                            <div class="bg-slate-50 p-4 rounded-md border-l-4 border-pipra-800 my-4">
                                <h4 class="text-xs font-bold text-slate-900 uppercase tracking-wider mb-1">Strategic Rationale &amp; Public Need</h4>
                                <p class="text-xs text-slate-600 leading-relaxed">{{ $project->public_rationale }}</p>
                            </div>
                        @endif

                        @if($project->asset_description)
                            <div class="pt-2">
                                <h4 class="text-xs font-bold text-slate-900 uppercase tracking-wider mb-1">Scope of Physical Assets &amp; Services</h4>
                                <p class="text-xs text-slate-600 leading-relaxed">{{ $project->asset_description }}</p>
                            </div>
                        @endif

                        @if($project->expected_outcomes)
                            <div class="pt-2">
                                <h4 class="text-xs font-bold text-slate-900 uppercase tracking-wider mb-1">Expected Socio-Economic Policy Outcomes</h4>
                                <p class="text-xs text-slate-600 leading-relaxed">{{ $project->expected_outcomes }}</p>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- 2. Project Milestone Timeline -->
                <div class="bg-white rounded-lg border border-slate-200 p-6 sm:p-8 shadow-xs">
                    <div class="flex items-center justify-between pb-4 border-b border-slate-100 mb-6">
                        <h2 class="text-lg font-bold text-slate-900">2. Milestone History &amp; Current Progress</h2>
                        <span class="text-xs text-slate-500 font-medium">Stage {{ $project->current_stage }} of 14</span>
                    </div>

                    @if($project->milestones->isEmpty())
                        <p class="text-xs text-slate-500">Project milestone reporting is being compiled by the transaction advisory unit.</p>
                    @else
                        <div class="relative pl-6 space-y-6 before:absolute before:left-2 before:top-2 before:bottom-2 before:w-0.5 before:bg-slate-200">
                            @foreach($project->milestones as $milestone)
                                <div class="relative">
                                    <div class="absolute -left-[27px] top-1 w-3 h-3 rounded-full {{ $milestone->status === 'achieved' ? 'bg-emerald-600 ring-4 ring-emerald-100' : ($milestone->status === 'in_progress' ? 'bg-pipra-gold-500 ring-4 ring-amber-100' : 'bg-slate-300') }}"></div>
                                    <div class="bg-slate-50 p-3.5 rounded border border-slate-100">
                                        <div class="flex justify-between items-center mb-1">
                                            <span class="text-xs font-bold text-slate-900">Stage {{ $milestone->stage_number }}: {{ $milestone->title }}</span>
                                            <span class="text-[11px] font-semibold px-2 py-0.5 rounded {{ $milestone->status === 'achieved' ? 'bg-emerald-100 text-emerald-800' : ($milestone->status === 'in_progress' ? 'bg-amber-100 text-amber-900' : 'bg-slate-100 text-slate-600') }}">
                                                {{ ucfirst(str_replace('_', ' ', $milestone->status)) }}
                                            </span>
                                        </div>
                                        <p class="text-[11px] text-slate-500">
                                            Target: {{ $milestone->target_date?->format('d M Y') ?? 'TBD' }}
                                            @if($milestone->actual_date)
                                                • Achieved: <strong class="text-slate-800">{{ $milestone->actual_date->format('d M Y') }}</strong>
                                            @endif
                                        </p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                <!-- 3. Approved Public Documents -->
                <div class="bg-white rounded-lg border border-slate-200 p-6 sm:p-8 shadow-xs space-y-6">
                    <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                        <h2 class="text-lg font-bold text-slate-900">3. Approved Public Disclosures &amp; Tender Documents</h2>
                        @if($project->currentDisclosure)
                            <span class="text-xs px-2.5 py-0.5 rounded bg-emerald-50 text-emerald-800 font-semibold border border-emerald-200">
                                SABER Framework v{{ $project->currentDisclosure->version }}
                            </span>
                        @endif
                    </div>

                    @if($project->currentDisclosure)
                        <div class="bg-slate-50 rounded-lg p-5 border border-slate-200 space-y-4">
                            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-200 pb-3">
                                <div>
                                    <span class="text-[10px] font-bold uppercase tracking-wider text-slate-500">Official Open-Contracting Disclosure</span>
                                    <h3 class="text-sm font-bold text-slate-900">{{ $project->currentDisclosure->disclosure_data['project_name'] ?? $project->title }}</h3>
                                </div>
                                <span class="text-xs text-slate-500 font-mono">
                                    Published: {{ $project->currentDisclosure->published_at ? \Carbon\Carbon::parse($project->currentDisclosure->published_at)->format('d M Y') : 'Active' }}
                                </span>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                                <div>
                                    <span class="text-slate-500 block">Sponsoring Contracting Authority:</span>
                                    <span class="font-bold text-slate-900 block mt-0.5">{{ $project->currentDisclosure->disclosure_data['sponsoring_agency'] ?? $project->sponsoring_mda }}</span>
                                </div>
                                <div>
                                    <span class="text-slate-500 block">Estimated Capital Capex:</span>
                                    <span class="font-bold text-slate-900 block mt-0.5 font-mono">{{ $project->currentDisclosure->disclosure_data['estimated_capital_expenditure'] ?? '—' }}</span>
                                </div>
                                <div>
                                    <span class="text-slate-500 block">Procurement Route:</span>
                                    <span class="font-bold text-slate-900 block mt-0.5">{{ $project->currentDisclosure->disclosure_data['procurement_route'] ?? '—' }}</span>
                                </div>
                                <div>
                                    <span class="text-slate-500 block">Market Engagement Status:</span>
                                    <span class="font-bold text-slate-900 block mt-0.5">{{ $project->currentDisclosure->disclosure_data['market_engagement_status'] ?? '—' }}</span>
                                </div>
                            </div>

                            @if($project->currentDisclosure->redaction_notes)
                                <div class="p-3 bg-amber-50 rounded border border-amber-200 text-xs text-amber-900">
                                    <strong class="font-bold">Redaction Notice:</strong> {{ $project->currentDisclosure->redaction_notes }}
                                </div>
                            @endif
                        </div>
                    @endif

                    @if($project->publicDocuments->isEmpty())
                        <div class="bg-slate-50 p-4 rounded text-xs text-slate-500 border border-slate-100">
                            No unclassified tender documents are currently published for this project stage. Check back during active market notice windows.
                        </div>
                    @else
                        <div class="space-y-3">
                            @foreach($project->publicDocuments as $doc)
                                <div class="flex justify-between items-center p-3 bg-slate-50 rounded border border-slate-200">
                                    <div class="flex items-center space-x-3">
                                        <svg class="w-5 h-5 text-pipra-800" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                                        <div>
                                            <h4 class="text-xs font-bold text-slate-900">{{ $doc->title }}</h4>
                                            <span class="text-[10px] text-slate-500">Classification: Public • Approved</span>
                                        </div>
                                    </div>
                                    <a href="{{ route('projects.documents.download', [$project->slug, $doc->id]) }}" class="text-xs font-bold text-pipra-800 hover:underline">Download &rarr;</a>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            <!-- Right Sidebar: Project Metadata & Governance -->
            <div class="lg:col-span-4 space-y-6">
                <!-- Commercial & Governance Card -->
                <div class="bg-white rounded-lg border border-slate-200 p-6 shadow-xs space-y-4">
                    <h3 class="text-sm font-bold text-slate-900 uppercase tracking-wider pb-3 border-b border-slate-100">
                        Governance &amp; Financials
                    </h3>

                    <div class="text-xs space-y-3">
                        <div>
                            <span class="block text-slate-500">Indicative Capital Expenditure:</span>
                            <span class="text-base font-extrabold text-slate-900">
                                {{ $project->estimated_capital_value ? 'NGN ' . number_format($project->estimated_capital_value, 0) : 'Confidential / Under Appraisal' }}
                            </span>
                        </div>

                        <div>
                            <span class="block text-slate-500">PPP Model / Contract Type:</span>
                            <span class="font-bold text-slate-800">{{ $project->ppp_model ?? 'Under Structuring' }}</span>
                        </div>

                        <div>
                            <span class="block text-slate-500">Current Lifecycle Stage:</span>
                            <span class="font-bold text-pipra-800">Stage {{ $project->current_stage }}: {{ $project->stage_name }}</span>
                        </div>

                        <div>
                            <span class="block text-slate-500">Sponsoring Contracting Authority:</span>
                            <span class="font-bold text-slate-800">{{ $project->sponsoring_mda }}</span>
                        </div>

                        <div>
                            <span class="block text-slate-500">Location / LGA:</span>
                            <span class="font-bold text-slate-800">{{ $project->lga }} LGA, Plateau State</span>
                        </div>
                    </div>

                    @if($project->is_open_for_investment)
                        <div class="pt-4 border-t border-slate-100">
                            <a href="{{ route('invest.enquiry') }}?project_id={{ $project->id }}" class="block w-full text-center bg-pipra-800 hover:bg-pipra-900 text-white font-bold py-2.5 px-4 rounded text-xs transition">
                                Submit Expression of Interest
                            </a>
                        </div>
                    @endif
                </div>

                <!-- Statutory Disclosure Note -->
                <div class="bg-slate-100 rounded-lg p-5 border border-slate-200 text-xs text-slate-600 leading-relaxed">
                    <h4 class="font-bold text-slate-800 mb-1.5 flex items-center">
                        <svg class="w-4 h-4 text-pipra-700 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        Disclosure Notice
                    </h4>
                    <p>
                        Published pursuant to the Plateau State PPP Disclosure Framework (Annex L) and SABER DLI 3 transparency commitments. All confidential bid proprietary models and personal privacy data are redacted.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
