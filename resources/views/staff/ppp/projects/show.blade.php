@extends('layouts.staff')

@section('title', $project->project_code . ' - ' . $project->title)
@section('page_title', 'PPP Project Master Record: ' . $project->project_code)

@section('content')
<div class="max-w-7xl mx-auto space-y-8" x-data="{ activeTab: 'milestones', showMilestoneModal: false, showDocModal: false, showDisclosureModal: false }">

    {{-- Breadcrumb & Quick Actions --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <a href="{{ route('staff.ppp.projects.index') }}" class="text-xs text-slate-500 hover:text-slate-800 flex items-center gap-1 font-medium">
            ← Back to PPP Pipeline Directory
        </a>
        <div class="flex items-center gap-2">
            <a href="{{ route('projects.show', $project->slug) }}" target="_blank"
               class="inline-flex items-center gap-1 px-3 py-1.5 border border-slate-300 text-slate-700 bg-white hover:bg-slate-50 text-xs font-bold rounded-lg shadow-xs transition">
                <svg class="w-3.5 h-3.5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                View on Public Portal
            </a>
            <a href="{{ route('staff.ppp.projects.edit', $project) }}"
               class="inline-flex items-center gap-1 px-3 py-1.5 bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold rounded-lg shadow-xs transition">
                Edit Master Record
            </a>
        </div>
    </div>

    {{-- Top Project Banner --}}
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="p-6 sm:p-8 bg-gradient-to-r from-slate-900 via-pipra-950 to-slate-900 text-white">
            <div class="flex flex-wrap items-center justify-between gap-3 mb-3">
                <div class="flex items-center gap-2">
                    <span class="font-mono text-xs font-bold px-3 py-1 bg-white/10 text-pipra-300 rounded border border-white/10">
                        {{ $project->project_code }}
                    </span>
                    <span class="text-xs px-2.5 py-0.5 rounded-full font-bold uppercase tracking-wider
                        {{ $project->status === 'procurement' ? 'bg-purple-900/60 text-purple-200 border border-purple-500/30' : ($project->status === 'awarded' ? 'bg-green-900/60 text-green-200 border border-green-500/30' : 'bg-blue-900/60 text-blue-200 border border-blue-500/30') }}">
                        {{ ucwords(str_replace('_', ' ', $project->status)) }}
                    </span>
                    @if($project->is_featured)
                        <span class="text-[10px] font-bold px-2 py-0.5 bg-amber-500/20 text-amber-300 border border-amber-500/30 rounded">
                            ★ Featured Asset
                        </span>
                    @endif
                    @if($project->is_open_for_investment)
                        <span class="text-[10px] font-bold px-2 py-0.5 bg-emerald-500/20 text-emerald-300 border border-emerald-500/30 rounded">
                            ● Open for EOI
                        </span>
                    @endif
                </div>

                <div class="text-right">
                    <span class="text-xs text-slate-400 block">Estimated Capital Capex</span>
                    <span class="text-lg font-mono font-bold text-white">
                        {{ $project->currency }} {{ number_format($project->estimated_capital_value ?? 0, 2) }}
                    </span>
                </div>
            </div>

            <h1 class="text-2xl font-bold tracking-tight text-white mb-2">
                {{ $project->title }}
            </h1>

            <div class="flex flex-wrap items-center gap-y-1 gap-x-6 text-xs text-slate-300">
                <div><span class="text-slate-400">Sector:</span> {{ $project->sector }}</div>
                <div><span class="text-slate-400">MDA:</span> {{ $project->sponsoring_mda }}</div>
                <div><span class="text-slate-400">Location:</span> {{ $project->lga }} ({{ $project->location_description ?? 'State Corridor' }})</div>
                <div><span class="text-slate-400">Model:</span> {{ $project->ppp_model ?? 'Not Specified' }}</div>
            </div>
        </div>

        {{-- 14-Stage Lifecycle Visual Stepper --}}
        <div class="p-6 border-b border-slate-200 bg-slate-50">
            <div class="flex items-center justify-between mb-3">
                <h2 class="text-xs font-bold uppercase tracking-wider text-slate-700">
                    Statutory Lifecycle Progress (Stage {{ $project->current_stage }} of 14)
                </h2>
                <span class="text-xs font-bold text-pipra-900 bg-pipra-50 border border-pipra-200 px-3 py-1 rounded-full">
                    {{ $project->stage_name }}
                </span>
            </div>

            <div class="grid grid-cols-7 sm:grid-cols-14 gap-1.5">
                @for($i = 1; $i <= 14; $i++)
                    <div class="flex flex-col items-center">
                        <div class="w-full h-2 rounded-full mb-1 transition
                            {{ $i < $project->current_stage ? 'bg-pipra-700' : ($i == $project->current_stage ? 'bg-amber-500 ring-2 ring-amber-300' : 'bg-slate-200') }}">
                        </div>
                        <span class="text-[10px] font-mono {{ $i == $project->current_stage ? 'font-bold text-amber-700' : ($i < $project->current_stage ? 'font-medium text-pipra-900' : 'text-slate-400') }}">
                            {{ $i }}
                        </span>
                    </div>
                @endfor
            </div>
        </div>

        {{-- Navigation Tabs --}}
        <div class="border-b border-slate-200 bg-white px-6">
            <nav class="flex gap-6 -mb-px">
                <button @click="activeTab = 'milestones'"
                        :class="activeTab === 'milestones' ? 'border-pipra-800 text-pipra-900 font-bold' : 'border-transparent text-slate-500 hover:text-slate-700'"
                        class="py-4 px-1 border-b-2 text-xs transition flex items-center gap-2">
                    <span>14-Stage Milestones</span>
                    <span class="px-2 py-0.5 rounded-full text-[10px] bg-slate-100 font-bold text-slate-600">
                        {{ $project->milestones->count() }}
                    </span>
                </button>

                <button @click="activeTab = 'documents'"
                        :class="activeTab === 'documents' ? 'border-pipra-800 text-pipra-900 font-bold' : 'border-transparent text-slate-500 hover:text-slate-700'"
                        class="py-4 px-1 border-b-2 text-xs transition flex items-center gap-2">
                    <span>Dossier Documents Vault</span>
                    <span class="px-2 py-0.5 rounded-full text-[10px] bg-slate-100 font-bold text-slate-600">
                        {{ $project->documents->count() }}
                    </span>
                </button>

                <button @click="activeTab = 'disclosure'"
                        :class="activeTab === 'disclosure' ? 'border-pipra-800 text-pipra-900 font-bold' : 'border-transparent text-slate-500 hover:text-slate-700'"
                        class="py-4 px-1 border-b-2 text-xs transition flex items-center gap-2">
                    <span>SABER Public Disclosure</span>
                    @if($project->disclosures->count() > 0)
                        <span class="px-2 py-0.5 rounded-full text-[10px] bg-emerald-100 font-bold text-emerald-700">
                            v{{ $project->disclosures->first()->version }} Published
                        </span>
                    @else
                        <span class="px-2 py-0.5 rounded-full text-[10px] bg-amber-100 font-bold text-amber-700">
                            Draft Only
                        </span>
                    @endif
                </button>

                <button @click="activeTab = 'enquiries'"
                        :class="activeTab === 'enquiries' ? 'border-pipra-800 text-pipra-900 font-bold' : 'border-transparent text-slate-500 hover:text-slate-700'"
                        class="py-4 px-1 border-b-2 text-xs transition flex items-center gap-2">
                    <span>Investor Enquiries & EOIs</span>
                    <span class="px-2 py-0.5 rounded-full text-[10px] bg-slate-100 font-bold text-slate-600">
                        {{ $project->enquiries->count() }}
                    </span>
                </button>

                <button @click="activeTab = 'profile'"
                        :class="activeTab === 'profile' ? 'border-pipra-800 text-pipra-900 font-bold' : 'border-transparent text-slate-500 hover:text-slate-700'"
                        class="py-4 px-1 border-b-2 text-xs transition">
                    <span>Project Narrative & Scope</span>
                </button>
            </nav>
        </div>
    </div>

    {{-- TAB 1: MILESTONES --}}
    <div x-show="activeTab === 'milestones'" class="space-y-6">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="text-sm font-bold text-slate-900">Project Lifecycle Milestones</h3>
                <p class="text-xs text-slate-500 mt-0.5">Track deliverables, actual achievements, and regulatory approvals per stage.</p>
            </div>
            <button @click="showMilestoneModal = true"
                    class="bg-pipra-800 hover:bg-pipra-700 text-white text-xs font-bold px-3 py-2 rounded-lg transition shadow-xs flex items-center gap-1">
                ＋ Add Stage Milestone
            </button>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 overflow-hidden shadow-xs">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-50 text-slate-600 font-semibold border-b border-slate-200">
                        <tr>
                            <th class="py-3 px-4">Stage</th>
                            <th class="py-3 px-4">Milestone Title & Scope</th>
                            <th class="py-3 px-4">Target Date</th>
                            <th class="py-3 px-4">Actual Date</th>
                            <th class="py-3 px-4">Status</th>
                            <th class="py-3 px-4">Visibility</th>
                            <th class="py-3 px-4 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($project->milestones as $milestone)
                            <tr class="hover:bg-slate-50/60 transition">
                                <td class="py-3.5 px-4 font-mono font-bold text-slate-700">
                                    Stage {{ $milestone->stage_number }}
                                </td>
                                <td class="py-3.5 px-4">
                                    <span class="font-bold text-slate-900 block">{{ $milestone->title }}</span>
                                    @if($milestone->remarks)
                                        <span class="text-[11px] text-slate-500 block mt-0.5">{{ $milestone->remarks }}</span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-4 text-slate-600 font-mono">
                                    {{ $milestone->target_date ? \Carbon\Carbon::parse($milestone->target_date)->format('M d, Y') : '—' }}
                                </td>
                                <td class="py-3.5 px-4 text-slate-600 font-mono">
                                    {{ $milestone->actual_date ? \Carbon\Carbon::parse($milestone->actual_date)->format('M d, Y') : '—' }}
                                </td>
                                <td class="py-3.5 px-4">
                                    <form method="POST" action="{{ route('staff.ppp.projects.milestones.update', $milestone) }}" class="inline-flex items-center gap-1.5">
                                        @csrf
                                        @method('PATCH')
                                        <select name="status" onchange="this.form.submit()"
                                                class="text-[11px] font-bold rounded-md border-slate-200 py-1 pl-2 pr-6 shadow-2xs focus:ring-pipra-500 focus:border-pipra-500
                                                {{ $milestone->status === 'achieved' ? 'bg-green-50 text-green-700 border-green-200' : ($milestone->status === 'in_progress' ? 'bg-amber-50 text-amber-700 border-amber-200' : ($milestone->status === 'delayed' ? 'bg-red-50 text-red-700 border-red-200' : 'bg-slate-50 text-slate-600')) }}">
                                            <option value="pending" {{ $milestone->status === 'pending' ? 'selected' : '' }}>Pending</option>
                                            <option value="in_progress" {{ $milestone->status === 'in_progress' ? 'selected' : '' }}>In Progress</option>
                                            <option value="achieved" {{ $milestone->status === 'achieved' ? 'selected' : '' }}>Achieved</option>
                                            <option value="delayed" {{ $milestone->status === 'delayed' ? 'selected' : '' }}>Delayed</option>
                                        </select>
                                    </form>
                                </td>
                                <td class="py-3.5 px-4">
                                    @if($milestone->is_public)
                                        <span class="text-[10px] font-bold px-2 py-0.5 bg-blue-50 text-blue-700 rounded-full border border-blue-200">Public</span>
                                    @else
                                        <span class="text-[10px] font-bold px-2 py-0.5 bg-slate-100 text-slate-600 rounded-full">Internal Only</span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-4 text-right">
                                    <form method="POST" action="{{ route('staff.ppp.projects.milestones.delete', $milestone) }}" onsubmit="return confirm('Remove milestone?');" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-xs text-red-600 hover:text-red-800 font-semibold">
                                            Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-8 text-center text-slate-400">
                                    No milestones recorded for this project yet.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- TAB 2: DOSSIER DOCUMENTS --}}
    <div x-show="activeTab === 'documents'" class="space-y-6">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="text-sm font-bold text-slate-900">Project Dossier Vault</h3>
                <p class="text-xs text-slate-500 mt-0.5">Secure repository for studies, RFQs, RFPs, and statutory concession files.</p>
            </div>
            <button @click="showDocModal = true"
                    class="bg-pipra-800 hover:bg-pipra-700 text-white text-xs font-bold px-3 py-2 rounded-lg transition shadow-xs flex items-center gap-1">
                ＋ Upload Dossier File
            </button>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 overflow-hidden shadow-xs">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-50 text-slate-600 font-semibold border-b border-slate-200">
                        <tr>
                            <th class="py-3 px-4">Document Title</th>
                            <th class="py-3 px-4">Category</th>
                            <th class="py-3 px-4">Security Classification</th>
                            <th class="py-3 px-4">Public Disclosure</th>
                            <th class="py-3 px-4">Size</th>
                            <th class="py-3 px-4">Uploaded</th>
                            <th class="py-3 px-4 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($project->documents as $doc)
                            <tr class="hover:bg-slate-50/60 transition">
                                <td class="py-3.5 px-4 font-bold text-slate-900">
                                    {{ $doc->title }}
                                </td>
                                <td class="py-3.5 px-4 text-slate-600">
                                    {{ ucwords(str_replace('_', ' ', $doc->document_category)) }}
                                </td>
                                <td class="py-3.5 px-4">
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase
                                        {{ $doc->classification === 'public' ? 'bg-green-100 text-green-800' : ($doc->classification === 'confidential' ? 'bg-red-100 text-red-800' : 'bg-slate-100 text-slate-700') }}">
                                        {{ $doc->classification }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4">
                                    @if($doc->disclosure_approved)
                                        <span class="text-emerald-700 font-bold flex items-center gap-1">
                                            ✓ Approved for Public Portal
                                        </span>
                                    @else
                                        <span class="text-slate-400">Internal Restrict</span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-4 font-mono text-slate-500">
                                    {{ round($doc->file_size / 1024, 1) }} KB
                                </td>
                                <td class="py-3.5 px-4 text-slate-500">
                                    {{ $doc->created_at->format('M d, Y') }}
                                </td>
                                <td class="py-3.5 px-4 text-right">
                                    <a href="{{ route('staff.ppp.projects.documents.download', [$project, $doc]) }}"
                                       class="font-bold text-pipra-800 hover:underline">
                                        Download ↓
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-8 text-center text-slate-400">
                                    No dossier documents uploaded for this project yet.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- TAB 3: SABER PUBLIC DISCLOSURE FRAMEWORK --}}
    <div x-show="activeTab === 'disclosure'" class="space-y-6">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="text-sm font-bold text-slate-900">SABER / World Bank PPP Disclosure Module</h3>
                <p class="text-xs text-slate-500 mt-0.5">
                    Standardized open-contracting disclosure sheets for public accountability and statutory compliance.
                </p>
            </div>
            <button @click="showDisclosureModal = true"
                    class="bg-pipra-800 hover:bg-pipra-700 text-white text-xs font-bold px-3 py-2 rounded-lg transition shadow-xs flex items-center gap-1">
                Publish / Update Disclosure Sheet
            </button>
        </div>

        @if($project->disclosures->count() > 0)
            @php $currentDisc = $project->disclosures->first(); @endphp
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs space-y-6">
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 pb-4">
                    <div>
                        <span class="text-[10px] font-bold px-2.5 py-0.5 bg-emerald-100 text-emerald-800 rounded-full uppercase tracking-wider">
                            Active Statutory Disclosure v{{ $currentDisc->version }}
                        </span>
                        <h4 class="text-base font-bold text-slate-900 mt-1">
                            {{ $currentDisc->disclosure_data['project_name'] ?? $project->title }}
                        </h4>
                    </div>
                    <div class="text-right text-xs text-slate-500">
                        <span>Approved & Published:</span>
                        <span class="font-bold text-slate-800 block">
                            {{ $currentDisc->published_at ? \Carbon\Carbon::parse($currentDisc->published_at)->format('M d, Y H:i') : 'Pending' }}
                        </span>
                    </div>
                </div>

                {{-- Redaction Notice Alert per SABER guidelines --}}
                <div class="p-4 bg-amber-50 border-l-4 border-amber-500 rounded-r-lg text-xs text-amber-900">
                    <p class="font-bold uppercase tracking-wider text-[11px] mb-0.5">Statutory Redaction Notice</p>
                    <p>{{ $currentDisc->redaction_notes }}</p>
                </div>

                {{-- Disclosure Key Values Grid --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs">
                    <div class="p-4 bg-slate-50 rounded-xl border border-slate-200">
                        <span class="text-slate-400 font-semibold block text-[11px]">Sponsoring Authority</span>
                        <span class="font-bold text-slate-800 text-sm block mt-0.5">
                            {{ $currentDisc->disclosure_data['sponsoring_agency'] ?? $project->sponsoring_mda }}
                        </span>
                    </div>

                    <div class="p-4 bg-slate-50 rounded-xl border border-slate-200">
                        <span class="text-slate-400 font-semibold block text-[11px]">Estimated Capital Capex</span>
                        <span class="font-bold text-slate-800 text-sm block mt-0.5 font-mono">
                            {{ $currentDisc->disclosure_data['estimated_capital_expenditure'] ?? '—' }}
                        </span>
                    </div>

                    <div class="p-4 bg-slate-50 rounded-xl border border-slate-200">
                        <span class="text-slate-400 font-semibold block text-[11px]">Procurement Route</span>
                        <span class="font-bold text-slate-800 text-sm block mt-0.5">
                            {{ $currentDisc->disclosure_data['procurement_route'] ?? '—' }}
                        </span>
                    </div>

                    <div class="p-4 bg-slate-50 rounded-xl border border-slate-200">
                        <span class="text-slate-400 font-semibold block text-[11px]">Market Engagement Status</span>
                        <span class="font-bold text-slate-800 text-sm block mt-0.5">
                            {{ $currentDisc->disclosure_data['market_engagement_status'] ?? '—' }}
                        </span>
                    </div>
                </div>

                <div class="p-4 bg-slate-50 rounded-xl border border-slate-200 text-xs">
                    <span class="text-slate-400 font-semibold block text-[11px]">Statutory & Legal Framework</span>
                    <p class="font-medium text-slate-800 mt-1 leading-relaxed">
                        {{ $currentDisc->disclosure_data['statutory_framework'] ?? 'Plateau State Public-Private Partnership Law and SABER disclosure framework.' }}
                    </p>
                </div>
            </div>
        @else
            <div class="bg-white rounded-2xl border border-dashed border-slate-300 p-8 text-center space-y-3">
                <div class="w-12 h-12 bg-amber-50 text-amber-700 rounded-full flex items-center justify-center mx-auto text-lg font-bold">
                    !
                </div>
                <h4 class="text-sm font-bold text-slate-900">No Public Disclosure Sheet Published Yet</h4>
                <p class="text-xs text-slate-500 max-w-md mx-auto">
                    Under the SABER disclosure protocol, state infrastructure projects in procurement or development must publish verified non-confidential project sheets.
                </p>
                <button @click="showDisclosureModal = true"
                        class="px-4 py-2 bg-pipra-800 text-white text-xs font-bold rounded-lg hover:bg-pipra-700 shadow-xs">
                    Generate Public Disclosure Sheet v1.0
                </button>
            </div>
        @endif
    </div>

    {{-- TAB 4: INVESTOR ENQUIRIES & EOIS --}}
    <div x-show="activeTab === 'enquiries'" class="space-y-6">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="text-sm font-bold text-slate-900">Expressions of Interest (EOI) & Inquiries</h3>
                <p class="text-xs text-slate-500 mt-0.5">Private investors and consortiums tracking or bidding on this asset.</p>
            </div>
            <a href="{{ route('staff.ppp.enquiries.index', ['search' => $project->title]) }}"
               class="text-xs font-bold text-pipra-800 hover:text-pipra-900">
                View All Inquiries →
            </a>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 overflow-hidden shadow-xs">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-50 text-slate-600 font-semibold border-b border-slate-200">
                        <tr>
                            <th class="py-3 px-4">Ref #</th>
                            <th class="py-3 px-4">Organisation & Contact</th>
                            <th class="py-3 px-4">Country</th>
                            <th class="py-3 px-4">Type</th>
                            <th class="py-3 px-4">Submitted</th>
                            <th class="py-3 px-4">Status</th>
                            <th class="py-3 px-4 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($project->enquiries as $enq)
                            <tr class="hover:bg-slate-50/60 transition">
                                <td class="py-3.5 px-4 font-mono font-bold text-slate-700">
                                    {{ $enq->reference_number }}
                                </td>
                                <td class="py-3.5 px-4">
                                    <span class="font-bold text-slate-900 block">{{ $enq->organisation_name }}</span>
                                    <span class="text-[11px] text-slate-500 block">{{ $enq->contact_person }} ({{ $enq->email }})</span>
                                </td>
                                <td class="py-3.5 px-4 text-slate-600">
                                    {{ $enq->country ?? 'Nigeria' }}
                                </td>
                                <td class="py-3.5 px-4">
                                    <span class="text-[11px] px-2 py-0.5 rounded bg-slate-100 text-slate-700 font-semibold">
                                        {{ ucwords(str_replace('_', ' ', $enq->enquiry_type)) }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 text-slate-500 font-mono">
                                    {{ $enq->created_at->format('M d, Y') }}
                                </td>
                                <td class="py-3.5 px-4">
                                    <span class="text-[10px] font-bold px-2 py-0.5 rounded-full
                                        {{ $enq->status === 'replied' ? 'bg-green-100 text-green-800' : ($enq->status === 'assigned' ? 'bg-blue-100 text-blue-800' : 'bg-amber-100 text-amber-800') }}">
                                        {{ ucfirst($enq->status) }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 text-right">
                                    <a href="{{ route('staff.ppp.enquiries.show', $enq) }}" class="font-bold text-pipra-800 hover:text-pipra-900">
                                        Open Profile →
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-8 text-center text-slate-400">
                                    No investor enquiries submitted for this project yet.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- TAB 5: PROJECT NARRATIVE & SCOPE --}}
    <div x-show="activeTab === 'profile'" class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 space-y-6 shadow-xs">
        <div>
            <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400">Executive Summary</h3>
            <p class="text-xs text-slate-700 mt-2 leading-relaxed whitespace-pre-line">{{ $project->description }}</p>
        </div>

        @if($project->public_rationale)
            <div class="pt-4 border-t border-slate-100">
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400">Public & Socio-Economic Rationale</h3>
                <p class="text-xs text-slate-700 mt-2 leading-relaxed whitespace-pre-line">{{ $project->public_rationale }}</p>
            </div>
        @endif

        @if($project->asset_description)
            <div class="pt-4 border-t border-slate-100">
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400">Asset Specifications & Land Footprint</h3>
                <p class="text-xs text-slate-700 mt-2 leading-relaxed whitespace-pre-line">{{ $project->asset_description }}</p>
            </div>
        @endif

        @if($project->expected_outcomes)
            <div class="pt-4 border-t border-slate-100">
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400">Expected Socio-Economic Outcomes</h3>
                <p class="text-xs text-slate-700 mt-2 leading-relaxed whitespace-pre-line">{{ $project->expected_outcomes }}</p>
            </div>
        @endif
    </div>

    {{-- MODAL 1: ADD MILESTONE --}}
    <div x-show="showMilestoneModal" class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 flex items-center justify-center p-4" style="display: none;">
        <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-xl space-y-4">
            <div class="flex items-center justify-between border-b pb-3">
                <h3 class="text-sm font-bold text-slate-900">Add Project Milestone</h3>
                <button @click="showMilestoneModal = false" class="text-slate-400 hover:text-slate-600 font-bold text-lg">&times;</button>
            </div>

            <form method="POST" action="{{ route('staff.ppp.projects.milestones.add', $project) }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Milestone Title *</label>
                    <input type="text" name="title" required placeholder="e.g. Transaction Advisor Shortlisting"
                           class="w-full text-xs border-slate-300 rounded-lg shadow-xs focus:ring-pipra-500 focus:border-pipra-500">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Stage Number (1-14) *</label>
                        <select name="stage_number" required class="w-full text-xs border-slate-300 rounded-lg shadow-xs focus:ring-pipra-500 focus:border-pipra-500">
                            @foreach($stages as $num => $sName)
                                <option value="{{ $num }}" {{ $project->current_stage == $num ? 'selected' : '' }}>
                                    Stage {{ $num }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Initial Status *</label>
                        <select name="status" required class="w-full text-xs border-slate-300 rounded-lg shadow-xs focus:ring-pipra-500 focus:border-pipra-500">
                            <option value="pending">Pending</option>
                            <option value="in_progress" selected>In Progress</option>
                            <option value="achieved">Achieved</option>
                            <option value="delayed">Delayed</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Target Date</label>
                        <input type="date" name="target_date" class="w-full text-xs border-slate-300 rounded-lg shadow-xs focus:ring-pipra-500 focus:border-pipra-500">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Actual Date</label>
                        <input type="date" name="actual_date" class="w-full text-xs border-slate-300 rounded-lg shadow-xs focus:ring-pipra-500 focus:border-pipra-500">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Remarks / Requirements</label>
                    <textarea name="remarks" rows="2" placeholder="Approval conditions, statutory review dates..."
                              class="w-full text-xs border-slate-300 rounded-lg shadow-xs focus:ring-pipra-500 focus:border-pipra-500"></textarea>
                </div>

                <div class="flex items-center gap-2">
                    <input type="checkbox" name="is_public" id="is_public" value="1" checked
                           class="rounded text-pipra-800 focus:ring-pipra-500 h-4 w-4">
                    <label for="is_public" class="text-xs text-slate-700 font-semibold">Publish milestone on public project timeline</label>
                </div>

                <div class="flex items-center justify-end gap-2 pt-3 border-t">
                    <button type="button" @click="showMilestoneModal = false" class="px-3 py-1.5 border border-slate-300 text-xs font-semibold rounded-lg text-slate-600">Cancel</button>
                    <button type="submit" class="px-4 py-1.5 bg-pipra-800 hover:bg-pipra-700 text-white text-xs font-bold rounded-lg shadow-xs">Add Milestone</button>
                </div>
            </form>
        </div>
    </div>

    {{-- MODAL 2: UPLOAD DOSSIER FILE --}}
    <div x-show="showDocModal" class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 flex items-center justify-center p-4" style="display: none;">
        <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-xl space-y-4">
            <div class="flex items-center justify-between border-b pb-3">
                <h3 class="text-sm font-bold text-slate-900">Upload Dossier Document</h3>
                <button @click="showDocModal = false" class="text-slate-400 hover:text-slate-600 font-bold text-lg">&times;</button>
            </div>

            <form method="POST" action="{{ route('staff.ppp.projects.documents.upload', $project) }}" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Document Title *</label>
                    <input type="text" name="title" required placeholder="e.g. Outline Business Case (OBC) Executive Summary"
                           class="w-full text-xs border-slate-300 rounded-lg shadow-xs focus:ring-pipra-500 focus:border-pipra-500">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Document Category *</label>
                        <select name="document_category" required class="w-full text-xs border-slate-300 rounded-lg shadow-xs focus:ring-pipra-500 focus:border-pipra-500">
                            <option value="feasibility_study">Feasibility Study</option>
                            <option value="rfq">Request for Qualifications (RFQ)</option>
                            <option value="rfp">Request for Proposals (RFP)</option>
                            <option value="concession_agreement">Concession Agreement</option>
                            <option value="environmental_impact">Environmental Impact</option>
                            <option value="disclosure_sheet">Disclosure Sheet</option>
                            <option value="other">Other Supporting File</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Classification *</label>
                        <select name="classification" required class="w-full text-xs border-slate-300 rounded-lg shadow-xs focus:ring-pipra-500 focus:border-pipra-500">
                            <option value="public">Public</option>
                            <option value="internal" selected>Internal Only</option>
                            <option value="confidential">Confidential / Proprietary</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">File Attachment (PDF, DOCX, XLSX, ZIP, up to 30MB) *</label>
                    <input type="file" name="document_file" required
                           class="w-full text-xs border border-slate-300 rounded-lg file:mr-3 file:py-2 file:px-3 file:rounded-l-lg file:border-0 file:text-xs file:font-bold file:bg-slate-100 file:text-slate-700 hover:file:bg-slate-200">
                </div>

                <div class="flex items-center gap-2">
                    <input type="checkbox" name="disclosure_approved" id="disclosure_approved" value="1"
                           class="rounded text-pipra-800 focus:ring-pipra-500 h-4 w-4">
                    <label for="disclosure_approved" class="text-xs text-slate-700 font-semibold">Approve for public download in Open Disclosure portal</label>
                </div>

                <div class="flex items-center justify-end gap-2 pt-3 border-t">
                    <button type="button" @click="showDocModal = false" class="px-3 py-1.5 border border-slate-300 text-xs font-semibold rounded-lg text-slate-600">Cancel</button>
                    <button type="submit" class="px-4 py-1.5 bg-pipra-800 hover:bg-pipra-700 text-white text-xs font-bold rounded-lg shadow-xs">Attach Document</button>
                </div>
            </form>
        </div>
    </div>

    {{-- MODAL 3: PUBLISH SABER PUBLIC DISCLOSURE SHEET --}}
    <div x-show="showDisclosureModal" class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 flex items-center justify-center p-4" style="display: none;">
        <div class="bg-white rounded-2xl max-w-xl w-full p-6 shadow-xl space-y-4">
            <div class="flex items-center justify-between border-b pb-3">
                <h3 class="text-sm font-bold text-slate-900">Publish SABER / World Bank Disclosure Sheet</h3>
                <button @click="showDisclosureModal = false" class="text-slate-400 hover:text-slate-600 font-bold text-lg">&times;</button>
            </div>

            <form method="POST" action="{{ route('staff.ppp.projects.disclosures.publish', $project) }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Project Name *</label>
                    <input type="text" name="project_name" value="{{ old('project_name', $project->title) }}" required
                           class="w-full text-xs border-slate-300 rounded-lg shadow-xs focus:ring-pipra-500 focus:border-pipra-500">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Sponsoring Agency *</label>
                        <input type="text" name="sponsoring_agency" value="{{ old('sponsoring_agency', $project->sponsoring_mda) }}" required
                               class="w-full text-xs border-slate-300 rounded-lg shadow-xs focus:ring-pipra-500 focus:border-pipra-500">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Estimated Capex Expenditure *</label>
                        <input type="text" name="estimated_capital_expenditure"
                               value="{{ old('estimated_capital_expenditure', ($project->currency ?? 'NGN') . ' ' . number_format($project->estimated_capital_value ?? 0, 2)) }}" required
                               class="w-full text-xs border-slate-300 rounded-lg shadow-xs focus:ring-pipra-500 focus:border-pipra-500">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Procurement Route *</label>
                        <input type="text" name="procurement_route"
                               value="{{ old('procurement_route', 'Competitive International Competitive Bidding (ICB)') }}" required
                               class="w-full text-xs border-slate-300 rounded-lg shadow-xs focus:ring-pipra-500 focus:border-pipra-500">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Market Engagement Status *</label>
                        <input type="text" name="market_engagement_status"
                               value="{{ old('market_engagement_status', $project->stage_name) }}" required
                               class="w-full text-xs border-slate-300 rounded-lg shadow-xs focus:ring-pipra-500 focus:border-pipra-500">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Statutory & Regulatory Framework *</label>
                    <textarea name="statutory_framework" rows="2" required
                              class="w-full text-xs border-slate-300 rounded-lg shadow-xs focus:ring-pipra-500 focus:border-pipra-500">{{ old('statutory_framework', 'Plateau State Public-Private Partnership Law (2020), Plateau State Infrastructure Promotion and Regulatory Agency Regulations, and National Policy on PPP.') }}</textarea>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Statutory Redaction Notes</label>
                    <textarea name="redaction_notes" rows="2"
                              class="w-full text-xs border-slate-300 rounded-lg shadow-xs focus:ring-pipra-500 focus:border-pipra-500">{{ old('redaction_notes', 'Confidential commercial tariffs and proprietary engineering financial models redacted per SABER / World Bank disclosure guidelines.') }}</textarea>
                    <p class="text-[11px] text-slate-500 mt-0.5">Explains redaction justification to comply with transparency standards.</p>
                </div>

                <div class="flex items-center justify-end gap-2 pt-3 border-t">
                    <button type="button" @click="showDisclosureModal = false" class="px-3 py-1.5 border border-slate-300 text-xs font-semibold rounded-lg text-slate-600">Cancel</button>
                    <button type="submit" class="px-4 py-1.5 bg-emerald-700 hover:bg-emerald-600 text-white text-xs font-bold rounded-lg shadow-xs">Approve & Publish Disclosure Sheet</button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
