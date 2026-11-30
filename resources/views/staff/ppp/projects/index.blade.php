@extends('layouts.staff')

@section('title', 'PPP Projects Pipeline')
@section('page_title', 'Internal PPP Project Master Pipeline')

@section('content')
<div class="max-w-7xl mx-auto space-y-6">

    {{-- Top Action Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-xl font-bold text-slate-900">PPP Infrastructure Pipeline</h1>
            <p class="text-xs text-slate-500 mt-0.5">
                Internal 14-stage standard lifecycle tracking for Plateau State Public-Private Partnerships.
            </p>
        </div>
        <a href="{{ route('staff.ppp.projects.create') }}"
           class="inline-flex items-center gap-1.5 bg-pipra-800 hover:bg-pipra-700 text-white text-xs font-bold px-4 py-2.5 rounded-lg transition shadow-xs">
            ＋ Initiate New PPP Project
        </a>
    </div>

    {{-- Filter Card --}}
    <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-xs">
        <form method="GET" action="{{ route('staff.ppp.projects.index') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-3">
            <div>
                <label class="block text-[11px] font-semibold text-slate-500 uppercase tracking-wider mb-1">Search Project / Code / MDA</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="e.g. Heipang, BRT, or Transport"
                       class="w-full text-xs border-slate-300 rounded-lg shadow-xs focus:ring-pipra-500 focus:border-pipra-500">
            </div>

            <div>
                <label class="block text-[11px] font-semibold text-slate-500 uppercase tracking-wider mb-1">Sector</label>
                <select name="sector" class="w-full text-xs border-slate-300 rounded-lg shadow-xs focus:ring-pipra-500 focus:border-pipra-500">
                    <option value="">All Priority Sectors</option>
                    @foreach(['Transportation, Roads & Logistics', 'Power & Renewable Energy', 'Agriculture, Processing & Agro-allied', 'Solid Minerals, Mining & Metallurgy', 'Water Resources & Sanitation', 'Tourism, Hospitality & Creative Industries', 'Information & Communication Technology', 'Urban Infrastructure & Housing'] as $sec)
                        <option value="{{ $sec }}" {{ request('sector') === $sec ? 'selected' : '' }}>{{ $sec }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-[11px] font-semibold text-slate-500 uppercase tracking-wider mb-1">Lifecycle Stage (1-14)</label>
                <select name="stage" class="w-full text-xs border-slate-300 rounded-lg shadow-xs focus:ring-pipra-500 focus:border-pipra-500">
                    <option value="">All 14 Stages</option>
                    @foreach($stages as $num => $sTitle)
                        <option value="{{ $num }}" {{ request('stage') == $num ? 'selected' : '' }}>
                            Stage {{ $num }}: {{ Str::limit($sTitle, 35) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="flex items-end gap-2">
                <button type="submit" class="w-full bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold py-2 px-3 rounded-lg transition shadow-xs">
                    Filter
                </button>
                <a href="{{ route('staff.ppp.projects.index') }}" class="text-xs text-slate-500 hover:text-slate-800 py-2 px-2">
                    Reset
                </a>
            </div>
        </form>
    </div>

    {{-- Projects Grid --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($projects as $project)
            <div class="bg-white rounded-2xl border border-slate-200 shadow-xs hover:border-pipra-500/50 hover:shadow-md transition p-6 flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between gap-2 mb-2">
                        <span class="font-mono text-xs font-bold px-2.5 py-0.5 bg-slate-100 text-slate-700 rounded">
                            {{ $project->project_code }}
                        </span>
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider
                            {{ $project->status === 'procurement' ? 'bg-purple-100 text-purple-800' : ($project->status === 'awarded' ? 'bg-green-100 text-green-800' : 'bg-blue-100 text-blue-800') }}">
                            {{ ucwords(str_replace('_', ' ', $project->status)) }}
                        </span>
                    </div>

                    <h2 class="text-base font-bold text-slate-900 leading-snug">
                        <a href="{{ route('staff.ppp.projects.show', $project) }}" class="hover:text-pipra-800">
                            {{ $project->title }}
                        </a>
                    </h2>

                    <p class="text-xs text-slate-500 mt-1">
                        {{ $project->sponsoring_mda }} · {{ $project->lga ?? 'Plateau State' }}
                    </p>

                    {{-- Lifecycle Stage Pill --}}
                    <div class="mt-4 p-3 bg-slate-50 rounded-xl border border-slate-200 text-xs">
                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">
                            Stage {{ $project->current_stage }} of 14
                        </span>
                        <span class="font-bold text-pipra-900 block mt-0.5">
                            {{ $project->stage_name }}
                        </span>
                    </div>

                    {{-- Capital Value & Milestones --}}
                    <div class="mt-4 pt-3 border-t border-slate-100 flex justify-between items-center text-xs">
                        <div>
                            <span class="text-slate-400 text-[10px] block uppercase">Estimated Capex</span>
                            <span class="font-bold text-slate-900">
                                @if($project->estimated_capital_value)
                                    ₦{{ number_format($project->estimated_capital_value / 1000000000, 2) }} Billion
                                @else
                                    To Be Determined
                                @endif
                            </span>
                        </div>
                        <div class="text-right">
                            <span class="text-slate-400 text-[10px] block uppercase">Milestones</span>
                            <span class="font-bold text-slate-700">{{ $project->milestones->count() }} Milestones</span>
                        </div>
                    </div>
                </div>

                <div class="mt-6 pt-4 border-t border-slate-100 flex items-center justify-between">
                    <span class="inline-flex items-center gap-1 text-[11px] {{ $project->is_open_for_investment ? 'text-emerald-700 font-bold' : 'text-slate-400' }}">
                        {{ $project->is_open_for_investment ? '● Open for EOI' : '○ Closed' }}
                    </span>
                    <a href="{{ route('staff.ppp.projects.show', $project) }}"
                       class="bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold px-4 py-2 rounded-lg transition shadow-xs">
                        Project Master &rarr;
                    </a>
                </div>
            </div>
        @empty
            <div class="col-span-3 text-center py-12 bg-white rounded-2xl border border-slate-200 text-xs text-slate-400">
                No PPP projects matching filter criteria.
            </div>
        @endforelse
    </div>

    @if($projects->hasPages())
        <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-xs">
            {{ $projects->links() }}
        </div>
    @endif

</div>
@endsection
