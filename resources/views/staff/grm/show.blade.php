@extends('layouts.staff')

@section('title', 'Ticket ' . $grievance->ticket_number)
@section('page_title', 'Grievance Dossier: ' . $grievance->ticket_number)

@section('content')
<div class="max-w-6xl mx-auto space-y-6">

    {{-- Breadcrumb & Back --}}
    <div class="flex items-center justify-between">
        <a href="{{ route('staff.grm.index') }}" class="text-xs text-slate-500 hover:text-slate-800 flex items-center gap-1 font-medium">
            ← Back to GRM Register
        </a>
        <span class="text-xs font-mono text-slate-400">Ref: {{ $grievance->ticket_number }}</span>
    </div>

    {{-- Header Banner --}}
    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <span class="font-mono text-xs font-bold px-2.5 py-0.5 bg-slate-100 text-slate-800 rounded">
                    {{ $grievance->ticket_number }}
                </span>
                <span class="text-xs px-2.5 py-0.5 rounded-full font-bold
                    {{ $grievance->status === 'resolved' ? 'bg-green-100 text-green-800' : ($grievance->status === 'assigned' ? 'bg-blue-100 text-blue-800' : ($grievance->status === 'closed' ? 'bg-slate-100 text-slate-600' : 'bg-amber-100 text-amber-800')) }}">
                    {{ ucfirst($grievance->status) }}
                </span>
                <span class="text-xs px-2.5 py-0.5 rounded bg-pipra-50 text-pipra-800 font-semibold border border-pipra-100">
                    {{ ucwords(str_replace('_', ' ', $grievance->category)) }}
                </span>
            </div>
            <h1 class="text-xl font-bold text-slate-900">{{ $grievance->complainant_name }}</h1>
            <p class="text-xs text-slate-500 mt-0.5">
                Received on {{ $grievance->created_at->format('M d, Y \a\t H:i') }} ({{ $grievance->created_at->diffForHumans() }})
            </p>
        </div>

        @if($grievance->status !== 'closed')
            <form method="POST" action="{{ route('staff.grm.close', $grievance) }}" onsubmit="return confirm('Close this grievance case?');">
                @csrf
                @method('PATCH')
                <button type="submit" class="px-3 py-1.5 border border-slate-300 text-xs font-bold rounded-lg text-slate-600 hover:bg-slate-50">
                    Close Case
                </button>
            </form>
        @endif
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Left 2 Columns: Complaint Details & Investigation Resolution --}}
        <div class="lg:col-span-2 space-y-6">

            {{-- Grievance Details Card --}}
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs space-y-6">
                <div>
                    <h2 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-3">Complainant Profile & Attribution</h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                        <div>
                            <span class="text-slate-500 block">Complainant Name</span>
                            <span class="font-bold text-slate-900 block mt-0.5">{{ $grievance->complainant_name }}</span>
                        </div>
                        <div>
                            <span class="text-slate-500 block">Organisation / Entity</span>
                            <span class="font-bold text-slate-900 block mt-0.5">{{ $grievance->organisation_name ?? 'Individual Citizen' }}</span>
                        </div>
                        <div>
                            <span class="text-slate-500 block">Email Address</span>
                            <a href="mailto:{{ $grievance->email }}" class="font-bold text-pipra-800 hover:underline block mt-0.5">{{ $grievance->email }}</a>
                        </div>
                        <div>
                            <span class="text-slate-500 block">Phone Contact</span>
                            <span class="font-bold text-slate-900 block mt-0.5">{{ $grievance->phone ?? '—' }}</span>
                        </div>
                        <div>
                            <span class="text-slate-500 block">Linked Application Reference</span>
                            @if($grievance->related_application_ref)
                                <span class="font-mono font-bold text-slate-900 block mt-0.5">{{ $grievance->related_application_ref }}</span>
                            @else
                                <span class="text-slate-400 block mt-0.5">Not Specified</span>
                            @endif
                        </div>
                        <div>
                            <span class="text-slate-500 block">Dispute Category</span>
                            <span class="font-bold text-slate-900 block mt-0.5">{{ ucwords(str_replace('_', ' ', $grievance->category)) }}</span>
                        </div>
                    </div>
                </div>

                {{-- Complaint Narrative --}}
                <div class="pt-6 border-t border-slate-100">
                    <h2 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Complainant Statement of Grievance</h2>
                    <div class="p-4 bg-slate-50 rounded-xl border border-slate-200 text-xs text-slate-800 leading-relaxed whitespace-pre-line">
                        {{ $grievance->description }}
                    </div>
                </div>

                {{-- Supporting Evidence Attachment --}}
                @if($grievance->evidence_file_path)
                    <div class="pt-6 border-t border-slate-100">
                        <h2 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Supporting Evidence Attachment</h2>
                        <a href="{{ Storage::url($grievance->evidence_file_path) }}" target="_blank"
                           class="inline-flex items-center gap-2 p-3 bg-slate-50 rounded-xl border border-slate-200 text-xs font-bold text-pipra-800 hover:bg-slate-100 transition">
                            <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/></svg>
                            View Uploaded Evidence Document
                        </a>
                    </div>
                @endif
            </div>

            {{-- Formal Ombudsman Investigation & Resolution Form --}}
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs space-y-4">
                <div class="flex items-center justify-between border-b pb-3">
                    <h2 class="text-sm font-bold text-slate-900">Official Ombudsman Findings & Formal Resolution</h2>
                    @if($grievance->status === 'resolved')
                        <span class="text-xs text-emerald-700 font-bold flex items-center gap-1">
                            ✓ Resolved on {{ $grievance->resolved_at ? \Carbon\Carbon::parse($grievance->resolved_at)->format('M d, Y H:i') : '' }}
                        </span>
                    @endif
                </div>

                <form method="POST" action="{{ route('staff.grm.respond', $grievance) }}" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Administrative Findings & Citizen Resolution Notice *</label>
                        <textarea name="resolution_notes" rows="6" required
                                  placeholder="Record statutory investigation findings, administrative remedy, fee adjustment or service SLA rectification notice..."
                                  class="w-full text-xs border-slate-300 rounded-lg shadow-xs focus:ring-pipra-500 focus:border-pipra-500">{{ old('resolution_notes', $grievance->resolution_notes) }}</textarea>
                    </div>

                    <div class="flex items-center justify-end">
                        <button type="submit" class="px-5 py-2 bg-pipra-800 hover:bg-pipra-700 text-white text-xs font-bold rounded-lg shadow-xs transition">
                            Save Formal Resolution & Mark Resolved
                        </button>
                    </div>
                </form>
            </div>

        </div>

        {{-- Right Column: Investigator Assignment & Quick Actions --}}
        <div class="space-y-6">

            {{-- Assign Officer Card --}}
            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs space-y-4">
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400">Designated GRM Investigator</h3>

                <form method="POST" action="{{ route('staff.grm.assign', $grievance) }}" class="space-y-3">
                    @csrf
                    <div>
                        <label class="block text-[11px] font-semibold text-slate-600 mb-1">Assign to Officer</label>
                        <select name="assigned_officer_id" required class="w-full text-xs border-slate-300 rounded-lg shadow-xs focus:ring-pipra-500 focus:border-pipra-500">
                            <option value="">Select Investigator</option>
                            @foreach($staffUsers as $staff)
                                <option value="{{ $staff->id }}" {{ $grievance->assigned_officer_id == $staff->id ? 'selected' : '' }}>
                                    {{ $staff->name }} ({{ $staff->email }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <button type="submit" class="w-full py-2 bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold rounded-lg transition shadow-xs">
                        Assign Investigator
                    </button>
                </form>
            </div>

            {{-- Public Tracking Link --}}
            <div class="bg-slate-50 rounded-2xl border border-slate-200 p-5 shadow-xs space-y-2">
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-500">Public Citizen Verification</h3>
                <p class="text-xs text-slate-600">
                    Citizens can track this grievance transparently using their unique tracking link:
                </p>
                <a href="{{ route('grievance.track') }}?ticket={{ $grievance->ticket_number }}" target="_blank"
                   class="inline-block text-xs font-bold text-pipra-800 hover:underline pt-1 font-mono">
                    Open Citizen View →
                </a>
            </div>

        </div>

    </div>

</div>
@endsection
