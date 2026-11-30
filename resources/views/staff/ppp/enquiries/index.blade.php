@extends('layouts.staff')

@section('title', 'Investor Enquiries & EOIs')
@section('page_title', 'Investor Enquiries & Expressions of Interest')

@section('content')
<div class="max-w-7xl mx-auto space-y-6">

    {{-- Top Action Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-xl font-bold text-slate-900">Investor Inquiries & Expressions of Interest</h1>
            <p class="text-xs text-slate-500 mt-0.5">
                Manage prospective infrastructure investors, PPP concessionaires, and general inquiries.
            </p>
        </div>
        <div class="flex items-center gap-2">
            <span class="text-xs px-3 py-1.5 bg-white border border-slate-200 rounded-lg text-slate-600 font-medium">
                Total Inquiries: <strong class="text-slate-900">{{ $enquiries->total() }}</strong>
            </span>
        </div>
    </div>

    {{-- Filter Bar --}}
    <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-xs">
        <form method="GET" action="{{ route('staff.ppp.enquiries.index') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-3">
            <div>
                <label class="block text-[11px] font-semibold text-slate-500 uppercase tracking-wider mb-1">Search Ref / Firm / Email</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="e.g. INQ-, InfraCorp, or Plateau"
                       class="w-full text-xs border-slate-300 rounded-lg shadow-xs focus:ring-pipra-500 focus:border-pipra-500">
            </div>

            <div>
                <label class="block text-[11px] font-semibold text-slate-500 uppercase tracking-wider mb-1">Status</label>
                <select name="status" class="w-full text-xs border-slate-300 rounded-lg shadow-xs focus:ring-pipra-500 focus:border-pipra-500">
                    <option value="">All Statuses</option>
                    <option value="new" {{ request('status') === 'new' ? 'selected' : '' }}>New (Unassigned)</option>
                    <option value="assigned" {{ request('status') === 'assigned' ? 'selected' : '' }}>Assigned to Staff</option>
                    <option value="replied" {{ request('status') === 'replied' ? 'selected' : '' }}>Replied</option>
                    <option value="closed" {{ request('status') === 'closed' ? 'selected' : '' }}>Closed</option>
                </select>
            </div>

            <div>
                <label class="block text-[11px] font-semibold text-slate-500 uppercase tracking-wider mb-1">Enquiry Type</label>
                <select name="enquiry_type" class="w-full text-xs border-slate-300 rounded-lg shadow-xs focus:ring-pipra-500 focus:border-pipra-500">
                    <option value="">All Enquiry Types</option>
                    <option value="project_eoi" {{ request('enquiry_type') === 'project_eoi' ? 'selected' : '' }}>Project EOI</option>
                    <option value="general_investment" {{ request('enquiry_type') === 'general_investment' ? 'selected' : '' }}>General Investment</option>
                    <option value="policy_incentives" {{ request('enquiry_type') === 'policy_incentives' ? 'selected' : '' }}>Policy & Incentives</option>
                    <option value="partnership" {{ request('enquiry_type') === 'partnership' ? 'selected' : '' }}>Partnership</option>
                </select>
            </div>

            <div class="flex items-end gap-2">
                <button type="submit" class="w-full bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold py-2 px-3 rounded-lg transition shadow-xs">
                    Filter
                </button>
                <a href="{{ route('staff.ppp.enquiries.index') }}" class="text-xs text-slate-500 hover:text-slate-800 py-2 px-2">
                    Reset
                </a>
            </div>
        </form>
    </div>

    {{-- Enquiries Table --}}
    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden shadow-xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-slate-50 text-slate-600 font-semibold border-b border-slate-200">
                    <tr>
                        <th class="py-3 px-4">Reference</th>
                        <th class="py-3 px-4">Investor / Firm</th>
                        <th class="py-3 px-4">Type & Sector</th>
                        <th class="py-3 px-4">Targeted Asset</th>
                        <th class="py-3 px-4">Assigned To</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($enquiries as $enquiry)
                        <tr class="hover:bg-slate-50/60 transition">
                            <td class="py-3.5 px-4 font-mono font-bold text-slate-700">
                                {{ $enquiry->reference_number }}
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="font-bold text-slate-900 block">{{ $enquiry->organisation_name }}</span>
                                <span class="text-[11px] text-slate-500 block">{{ $enquiry->contact_person }} ({{ $enquiry->email }})</span>
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="font-semibold text-slate-700 block">
                                    {{ ucwords(str_replace('_', ' ', $enquiry->enquiry_type)) }}
                                </span>
                                <span class="text-[11px] text-slate-500 block">
                                    {{ $enquiry->sector_of_interest ?? 'All Sectors' }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-slate-600">
                                @if($enquiry->project)
                                    <a href="{{ route('staff.ppp.projects.show', $enquiry->project) }}" class="font-semibold text-pipra-800 hover:underline">
                                        {{ $enquiry->project->title }}
                                    </a>
                                @else
                                    <span class="text-slate-400">General Pipeline</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-slate-600">
                                @if($enquiry->assignedOfficer)
                                    <span class="inline-flex items-center gap-1 font-medium text-slate-800">
                                        <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                                        {{ $enquiry->assignedOfficer->name }}
                                    </span>
                                @else
                                    <span class="text-amber-600 font-medium">Unassigned</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="text-[10px] font-bold px-2 py-0.5 rounded-full
                                    {{ $enquiry->status === 'replied' ? 'bg-green-100 text-green-800' : ($enquiry->status === 'assigned' ? 'bg-blue-100 text-blue-800' : ($enquiry->status === 'closed' ? 'bg-slate-100 text-slate-600' : 'bg-amber-100 text-amber-800')) }}">
                                    {{ ucfirst($enquiry->status) }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-right">
                                <a href="{{ route('staff.ppp.enquiries.show', $enquiry) }}"
                                   class="font-bold text-pipra-800 hover:text-pipra-900">
                                    Review & Reply →
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 text-center text-slate-400">
                                No investor inquiries match your query.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($enquiries->hasPages())
            <div class="p-4 border-t border-slate-200">
                {{ $enquiries->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
