@extends('layouts.staff')

@section('title', 'Grievance Redress Queue')
@section('page_title', 'Grievance Redress Mechanism (GRM) Case Register')

@section('content')
<div class="max-w-7xl mx-auto space-y-6">

    {{-- Top Action Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-xl font-bold text-slate-900">Grievance Redress Mechanism (GRM)</h1>
            <p class="text-xs text-slate-500 mt-0.5">
                Statutory citizen dispute resolution, service delay complaints, and fee dispute investigations.
            </p>
        </div>
        <div class="flex items-center gap-2">
            <span class="text-xs px-3 py-1.5 bg-white border border-slate-200 rounded-lg text-slate-600 font-medium">
                Total Complaints: <strong class="text-slate-900">{{ $tickets->total() }}</strong>
            </span>
        </div>
    </div>

    {{-- Filter Bar --}}
    <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-xs">
        <form method="GET" action="{{ route('staff.grm.index') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-3">
            <div>
                <label class="block text-[11px] font-semibold text-slate-500 uppercase tracking-wider mb-1">Search Ref / Name / Email</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="e.g. GRM-, John Doe, or Telco"
                       class="w-full text-xs border-slate-300 rounded-lg shadow-xs focus:ring-pipra-500 focus:border-pipra-500">
            </div>

            <div>
                <label class="block text-[11px] font-semibold text-slate-500 uppercase tracking-wider mb-1">Status</label>
                <select name="status" class="w-full text-xs border-slate-300 rounded-lg shadow-xs focus:ring-pipra-500 focus:border-pipra-500">
                    <option value="">All Statuses</option>
                    <option value="submitted" {{ request('status') === 'submitted' ? 'selected' : '' }}>Submitted (New)</option>
                    <option value="assigned" {{ request('status') === 'assigned' ? 'selected' : '' }}>Assigned to Officer</option>
                    <option value="resolved" {{ request('status') === 'resolved' ? 'selected' : '' }}>Resolved</option>
                    <option value="closed" {{ request('status') === 'closed' ? 'selected' : '' }}>Closed</option>
                </select>
            </div>

            <div>
                <label class="block text-[11px] font-semibold text-slate-500 uppercase tracking-wider mb-1">Category</label>
                <select name="category" class="w-full text-xs border-slate-300 rounded-lg shadow-xs focus:ring-pipra-500 focus:border-pipra-500">
                    <option value="">All Categories</option>
                    <option value="service_delay" {{ request('category') === 'service_delay' ? 'selected' : '' }}>Service Delay / SLA Breach</option>
                    <option value="fee_dispute" {{ request('category') === 'fee_dispute' ? 'selected' : '' }}>Fee Tariff Dispute</option>
                    <option value="officer_conduct" {{ request('category') === 'officer_conduct' ? 'selected' : '' }}>Officer Conduct</option>
                    <option value="right_of_way_encroachment" {{ request('category') === 'right_of_way_encroachment' ? 'selected' : '' }}>RoW Encroachment</option>
                    <option value="general" {{ request('category') === 'general' ? 'selected' : '' }}>General Complaint</option>
                </select>
            </div>

            <div class="flex items-end gap-2">
                <button type="submit" class="w-full bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold py-2 px-3 rounded-lg transition shadow-xs">
                    Filter
                </button>
                <a href="{{ route('staff.grm.index') }}" class="text-xs text-slate-500 hover:text-slate-800 py-2 px-2">
                    Reset
                </a>
            </div>
        </form>
    </div>

    {{-- Grievance Tickets Table --}}
    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden shadow-xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-slate-600 font-semibold border-b border-slate-200">
                    <tr>
                        <th class="py-3 px-4">Ticket Number</th>
                        <th class="py-3 px-4">Complainant</th>
                        <th class="py-3 px-4">Category</th>
                        <th class="py-3 px-4">Linked Application</th>
                        <th class="py-3 px-4">Assigned Investigator</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($tickets as $ticket)
                        <tr class="hover:bg-slate-50/60 transition">
                            <td class="py-3.5 px-4 font-mono font-bold text-slate-700">
                                {{ $ticket->ticket_number }}
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="font-bold text-slate-900 block">{{ $ticket->complainant_name }}</span>
                                <span class="text-[11px] text-slate-500 block">{{ $ticket->email }}</span>
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="font-semibold text-slate-800 block">
                                    {{ ucwords(str_replace('_', ' ', $ticket->category)) }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 font-mono text-slate-600">
                                {{ $ticket->related_application_ref ?? '—' }}
                            </td>
                            <td class="py-3.5 px-4 text-slate-600">
                                @if($ticket->assignedOfficer)
                                    <span class="inline-flex items-center gap-1 font-medium text-slate-800">
                                        <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                                        {{ $ticket->assignedOfficer->name }}
                                    </span>
                                @else
                                    <span class="text-amber-600 font-medium">Unassigned</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="text-[10px] font-bold px-2 py-0.5 rounded-full
                                    {{ $ticket->status === 'resolved' ? 'bg-green-100 text-green-800' : ($ticket->status === 'assigned' ? 'bg-blue-100 text-blue-800' : ($ticket->status === 'closed' ? 'bg-slate-100 text-slate-600' : 'bg-amber-100 text-amber-800')) }}">
                                    {{ ucfirst($ticket->status) }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-right">
                                <a href="{{ route('staff.grm.show', $ticket) }}"
                                   class="font-bold text-pipra-800 hover:text-pipra-900">
                                    Investigate Dossier →
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 text-center text-slate-400">
                                No grievance tickets logged.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($tickets->hasPages())
            <div class="p-4 border-t border-slate-200">
                {{ $tickets->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
