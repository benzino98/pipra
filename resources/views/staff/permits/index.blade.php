@extends('layouts.staff')

@section('title', 'Issued Permits Register')
@section('page_title', 'Statutory Infrastructure Permits Register')

@section('content')
<div class="max-w-7xl mx-auto space-y-6">

    {{-- Top Action Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-xl font-bold text-slate-900">Issued Permits Register</h1>
            <p class="text-xs text-slate-500 mt-0.5">
                Official registry of all active, renewed, and suspended infrastructure permits in Plateau State.
            </p>
        </div>
        <div class="flex items-center gap-2">
            <span class="text-xs text-slate-500 font-medium">Total Registered Permits:</span>
            <span class="text-xs font-mono font-bold px-2.5 py-1 bg-emerald-800 text-white rounded-lg shadow-xs">
                {{ $permits->total() }} Permits
            </span>
        </div>
    </div>

    {{-- Filter Card --}}
    <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-xs">
        <form method="GET" action="{{ route('staff.permits.index') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-3">
            <div class="sm:col-span-2">
                <label class="block text-[11px] font-semibold text-slate-500 uppercase tracking-wider mb-1">Search Permit / Holder / CAC</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="e.g. PLSG/PIPRA/PERM/2026, MTN, or RC-112233"
                       class="w-full text-xs border-slate-300 rounded-lg shadow-xs focus:ring-pipra-500 focus:border-pipra-500">
            </div>

            <div>
                <label class="block text-[11px] font-semibold text-slate-500 uppercase tracking-wider mb-1">Permit Status</label>
                <select name="status" class="w-full text-xs border-slate-300 rounded-lg shadow-xs focus:ring-pipra-500 focus:border-pipra-500">
                    <option value="">All Statuses</option>
                    <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                    <option value="expired" {{ request('status') === 'expired' ? 'selected' : '' }}>Expired</option>
                    <option value="suspended" {{ request('status') === 'suspended' ? 'selected' : '' }}>Suspended</option>
                    <option value="revoked" {{ request('status') === 'revoked' ? 'selected' : '' }}>Revoked</option>
                </select>
            </div>

            <div class="flex items-end gap-2">
                <button type="submit" class="w-full bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold py-2 px-3 rounded-lg transition shadow-xs">
                    Search
                </button>
                <a href="{{ route('staff.permits.index') }}" class="text-xs text-slate-500 hover:text-slate-800 py-2 px-2">
                    Reset
                </a>
            </div>
        </form>
    </div>

    {{-- Permits Table --}}
    <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-slate-500 font-semibold uppercase tracking-wider">
                        <th class="py-3 px-4">Permit Number</th>
                        <th class="py-3 px-4">Grantee Organization</th>
                        <th class="py-3 px-4">Service Category</th>
                        <th class="py-3 px-4">Validity Period</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($permits as $permit)
                        <tr class="hover:bg-slate-50/50 transition">
                            <td class="py-3.5 px-4 font-mono font-bold text-slate-900 whitespace-nowrap">
                                <a href="{{ route('staff.permits.show', $permit) }}" class="text-pipra-800 hover:underline">
                                    {{ $permit->permit_number }}
                                </a>
                                <span class="block text-[10px] text-slate-400 font-normal">Token: {{ substr($permit->verification_token, 0, 12) }}...</span>
                            </td>
                            <td class="py-3.5 px-4">
                                <p class="font-bold text-slate-900">{{ $permit->organisation->name }}</p>
                                <span class="text-[11px] text-slate-400">CAC: {{ $permit->organisation->rc_number ?? '—' }}</span>
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="font-bold text-slate-700">{{ $permit->service->code }}</span>
                                <span class="block text-[11px] text-slate-400 truncate max-w-xs">{{ $permit->service->name }}</span>
                            </td>
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <span>{{ $permit->issue_date->format('d M Y') }} &rarr; {{ $permit->expiry_date->format('d M Y') }}</span>
                                @if($permit->isValid())
                                    <span class="block text-[10px] text-emerald-700 font-bold">Valid (Expires in {{ $permit->expiry_date->diffInDays(now()) }} days)</span>
                                @else
                                    <span class="block text-[10px] text-red-600 font-bold">Expired</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold uppercase
                                    {{ $permit->status === 'active' ? 'bg-green-100 text-green-800' : ($permit->status === 'suspended' ? 'bg-amber-100 text-amber-800' : 'bg-red-100 text-red-800') }}">
                                    {{ $permit->status }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('staff.permits.show', $permit) }}"
                                       class="px-2.5 py-1 text-xs font-bold text-slate-700 bg-slate-100 hover:bg-slate-200 rounded border border-slate-300 transition">
                                        View
                                    </a>
                                    <a href="{{ route('staff.permits.pdf', $permit) }}"
                                       class="px-2.5 py-1 text-xs font-bold text-white bg-pipra-800 hover:bg-pipra-700 rounded transition flex items-center gap-1 shadow-xs">
                                        <span>PDF</span> &darr;
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-10 text-center text-slate-400">
                                No infrastructure permits registered matching criteria.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($permits->hasPages())
            <div class="p-4 border-t border-slate-200">
                {{ $permits->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
