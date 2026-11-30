@extends('layouts.staff')

@section('title', 'Enquiry ' . $enquiry->reference_number)
@section('page_title', 'Investor Enquiry: ' . $enquiry->reference_number)

@section('content')
<div class="max-w-6xl mx-auto space-y-6">

    {{-- Breadcrumb & Back --}}
    <div class="flex items-center justify-between">
        <a href="{{ route('staff.ppp.enquiries.index') }}" class="text-xs text-slate-500 hover:text-slate-800 flex items-center gap-1 font-medium">
            ← Back to Investor Enquiries
        </a>
        <span class="text-xs font-mono text-slate-400">Ref: {{ $enquiry->reference_number }}</span>
    </div>

    {{-- Header Banner --}}
    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <span class="font-mono text-xs font-bold px-2.5 py-0.5 bg-slate-100 text-slate-800 rounded">
                    {{ $enquiry->reference_number }}
                </span>
                <span class="text-xs px-2.5 py-0.5 rounded-full font-bold
                    {{ $enquiry->status === 'replied' ? 'bg-green-100 text-green-800' : ($enquiry->status === 'assigned' ? 'bg-blue-100 text-blue-800' : ($enquiry->status === 'closed' ? 'bg-slate-100 text-slate-600' : 'bg-amber-100 text-amber-800')) }}">
                    {{ ucfirst($enquiry->status) }}
                </span>
                <span class="text-xs px-2.5 py-0.5 rounded bg-pipra-50 text-pipra-800 font-semibold border border-pipra-100">
                    {{ ucwords(str_replace('_', ' ', $enquiry->enquiry_type)) }}
                </span>
            </div>
            <h1 class="text-xl font-bold text-slate-900">{{ $enquiry->organisation_name }}</h1>
            <p class="text-xs text-slate-500 mt-0.5">
                Received on {{ $enquiry->created_at->format('M d, Y \a\t H:i') }} ({{ $enquiry->created_at->diffForHumans() }})
            </p>
        </div>

        @if($enquiry->status !== 'closed')
            <form method="POST" action="{{ route('staff.ppp.enquiries.close', $enquiry) }}" onsubmit="return confirm('Close this enquiry?');">
                @csrf
                @method('PATCH')
                <button type="submit" class="px-3 py-1.5 border border-slate-300 text-xs font-bold rounded-lg text-slate-600 hover:bg-slate-50">
                    Close Enquiry
                </button>
            </form>
        @endif
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Left 2 Columns: Enquiry Scope, Contact Details & Reply --}}
        <div class="lg:col-span-2 space-y-6">

            {{-- Enquiry Details --}}
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs space-y-6">
                <div>
                    <h2 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-3">Investor Profile & Contact</h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                        <div>
                            <span class="text-slate-500 block">Contact Person</span>
                            <span class="font-bold text-slate-900 block mt-0.5">{{ $enquiry->contact_person }}</span>
                        </div>
                        <div>
                            <span class="text-slate-500 block">Designation / Role</span>
                            <span class="font-bold text-slate-900 block mt-0.5">{{ $enquiry->designation ?? 'Representative' }}</span>
                        </div>
                        <div>
                            <span class="text-slate-500 block">Email Address</span>
                            <a href="mailto:{{ $enquiry->email }}" class="font-bold text-pipra-800 hover:underline block mt-0.5">{{ $enquiry->email }}</a>
                        </div>
                        <div>
                            <span class="text-slate-500 block">Phone Number</span>
                            <span class="font-bold text-slate-900 block mt-0.5">{{ $enquiry->phone ?? '—' }}</span>
                        </div>
                        <div>
                            <span class="text-slate-500 block">Country of Origin</span>
                            <span class="font-bold text-slate-900 block mt-0.5">{{ $enquiry->country ?? 'Nigeria' }}</span>
                        </div>
                        <div>
                            <span class="text-slate-500 block">Website</span>
                            @if($enquiry->website)
                                <a href="{{ $enquiry->website }}" target="_blank" class="font-bold text-pipra-800 hover:underline block mt-0.5">{{ $enquiry->website }}</a>
                            @else
                                <span class="text-slate-400 block mt-0.5">—</span>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Investment Parameters --}}
                <div class="pt-6 border-t border-slate-100">
                    <h2 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-3">Proposed Investment Parameters</h2>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs">
                        <div class="p-3 bg-slate-50 rounded-lg border border-slate-200">
                            <span class="text-[11px] text-slate-500 block">Sector of Interest</span>
                            <span class="font-bold text-slate-900 block mt-0.5">{{ $enquiry->sector_of_interest ?? 'Open Pipeline' }}</span>
                        </div>
                        <div class="p-3 bg-slate-50 rounded-lg border border-slate-200">
                            <span class="text-[11px] text-slate-500 block">Capital Range</span>
                            <span class="font-bold text-slate-900 block mt-0.5 font-mono">{{ $enquiry->proposed_investment_range ?? 'Not Disclosed' }}</span>
                        </div>
                        <div class="p-3 bg-slate-50 rounded-lg border border-slate-200">
                            <span class="text-[11px] text-slate-500 block">Financing Mode</span>
                            <span class="font-bold text-slate-900 block mt-0.5">{{ $enquiry->financing_mode ?? 'Equity / Debt' }}</span>
                        </div>
                    </div>
                </div>

                {{-- Message Narrative --}}
                <div class="pt-6 border-t border-slate-100">
                    <h2 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Expression of Interest Statement</h2>
                    <div class="p-4 bg-slate-50 rounded-xl border border-slate-200 text-xs text-slate-800 leading-relaxed whitespace-pre-line">
                        {{ $enquiry->message }}
                    </div>
                </div>
            </div>

            {{-- Official Reply Form --}}
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs space-y-4">
                <div class="flex items-center justify-between border-b pb-3">
                    <h2 class="text-sm font-bold text-slate-900">Official Directorate Response</h2>
                    @if($enquiry->status === 'replied')
                        <span class="text-xs text-emerald-700 font-bold flex items-center gap-1">
                            ✓ Reply Recorded on {{ $enquiry->replied_at ? \Carbon\Carbon::parse($enquiry->replied_at)->format('M d, Y H:i') : '' }}
                        </span>
                    @endif
                </div>

                <form method="POST" action="{{ route('staff.ppp.enquiries.reply', $enquiry) }}" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Official Response Message *</label>
                        <textarea name="reply_message" rows="5" required
                                  placeholder="Provide formal response, investor information pack, or scheduled bilateral consultation details..."
                                  class="w-full text-xs border-slate-300 rounded-lg shadow-xs focus:ring-pipra-500 focus:border-pipra-500"></textarea>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Internal Directorate Notes (Optional)</label>
                        <input type="text" name="internal_notes" placeholder="e.g. Sent data room link and scheduled call for Friday"
                               class="w-full text-xs border-slate-300 rounded-lg shadow-xs focus:ring-pipra-500 focus:border-pipra-500">
                    </div>

                    <div class="flex items-center justify-end">
                        <button type="submit" class="px-5 py-2 bg-pipra-800 hover:bg-pipra-700 text-white text-xs font-bold rounded-lg shadow-xs transition">
                            Record Official Reply & Update Status
                        </button>
                    </div>
                </form>
            </div>

        </div>

        {{-- Right Column: Assignment, Linked Project & Activity Notes --}}
        <div class="space-y-6">

            {{-- Staff Assignment Card --}}
            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs space-y-4">
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400">Desk Officer Assignment</h3>

                <form method="POST" action="{{ route('staff.ppp.enquiries.assign', $enquiry) }}" class="space-y-3">
                    @csrf
                    <div>
                        <label class="block text-[11px] font-semibold text-slate-600 mb-1">Assign to Desk Officer</label>
                        <select name="assigned_to_user_id" required class="w-full text-xs border-slate-300 rounded-lg shadow-xs focus:ring-pipra-500 focus:border-pipra-500">
                            <option value="">Select Staff Officer</option>
                            @foreach($staffUsers as $staff)
                                <option value="{{ $staff->id }}" {{ $enquiry->assigned_to_user_id == $staff->id ? 'selected' : '' }}>
                                    {{ $staff->name }} ({{ $staff->email }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-[11px] font-semibold text-slate-600 mb-1">Internal Directives / Notes</label>
                        <textarea name="internal_notes" rows="2" placeholder="e.g. Priority investor, review against OBC specifications"
                                  class="w-full text-xs border-slate-300 rounded-lg shadow-xs focus:ring-pipra-500 focus:border-pipra-500">{{ $enquiry->internal_notes }}</textarea>
                    </div>

                    <button type="submit" class="w-full py-2 bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold rounded-lg transition shadow-xs">
                        Assign Officer
                    </button>
                </form>
            </div>

            {{-- Linked Target Asset --}}
            @if($enquiry->project)
                <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs space-y-3">
                    <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Targeted PPP Asset</span>
                    <h4 class="text-sm font-bold text-slate-900 leading-snug">
                        {{ $enquiry->project->title }}
                    </h4>
                    <div class="space-y-1 text-xs text-slate-600">
                        <div><strong class="text-slate-700">Code:</strong> {{ $enquiry->project->project_code }}</div>
                        <div><strong class="text-slate-700">Stage:</strong> Stage {{ $enquiry->project->current_stage }} ({{ $enquiry->project->stage_name }})</div>
                        <div><strong class="text-slate-700">MDA:</strong> {{ $enquiry->project->sponsoring_mda }}</div>
                    </div>
                    <a href="{{ route('staff.ppp.projects.show', $enquiry->project) }}" class="inline-block text-xs font-bold text-pipra-800 hover:underline pt-2">
                        Open Project Master Dossier →
                    </a>
                </div>
            @endif

            {{-- Internal Notes Log --}}
            @if($enquiry->internal_notes)
                <div class="bg-slate-50 rounded-2xl border border-slate-200 p-5 shadow-xs space-y-2">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-slate-500">Internal Audit Trail</h3>
                    <p class="text-xs text-slate-700 whitespace-pre-line leading-relaxed font-mono">
                        {{ $enquiry->internal_notes }}
                    </p>
                </div>
            @endif

        </div>

    </div>

</div>
@endsection
