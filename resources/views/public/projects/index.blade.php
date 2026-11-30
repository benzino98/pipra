@extends('layouts.public')

@section('title', 'PPP Infrastructure Project Pipeline — PIPRA Plateau State')
@section('meta_description', 'Search and explore Plateau State public-private partnership (PPP) infrastructure pipeline projects across transport, energy, agriculture, and urban infrastructure.')

@section('main')
<!-- Page Header -->
<div class="bg-pipra-950 text-white py-12 border-b border-pipra-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl">
            <span class="text-xs font-bold text-pipra-gold-400 tracking-widest uppercase">Infrastructure Portfolio</span>
            <h1 class="text-3xl font-extrabold text-white mt-1">PPP Project Pipeline &amp; Public Disclosures</h1>
            <p class="text-sm text-gray-300 mt-2 leading-relaxed">
                Explore bankable infrastructure opportunities undergoing preparation, competitive procurement, and execution in Plateau State in accordance with our 14-stage PPP lifecycle.
            </p>
        </div>
    </div>
</div>

<!-- Search & Filtering Bar -->
<div class="bg-white border-b border-slate-200 py-6 sticky top-20 z-30 shadow-xs">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <form method="GET" action="{{ route('projects.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
            <!-- Keyword Search -->
            <div class="lg:col-span-2">
                <label for="q" class="sr-only">Search</label>
                <div class="relative">
                    <input type="text" name="q" id="q" value="{{ request('q') }}" placeholder="Search project title, LGA, or keyword..." class="w-full text-xs px-3.5 py-2.5 pl-9 border border-slate-300 rounded-md focus:ring-2 focus:ring-pipra-700 bg-slate-50">
                    <svg class="w-4 h-4 text-slate-400 absolute left-3 top-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </div>
            </div>

            <!-- Sector Filter -->
            <div>
                <select name="sector" onchange="this.form.submit()" class="w-full text-xs px-3.5 py-2.5 border border-slate-300 rounded-md bg-white focus:ring-2 focus:ring-pipra-700">
                    <option value="">All Sectors</option>
                    @foreach($sectors as $sec)
                        <option value="{{ $sec['name'] }}" {{ request('sector') == $sec['name'] ? 'selected' : '' }}>{{ $sec['name'] }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Lifecycle Stage Filter -->
            <div>
                <select name="stage" onchange="this.form.submit()" class="w-full text-xs px-3.5 py-2.5 border border-slate-300 rounded-md bg-white focus:ring-2 focus:ring-pipra-700">
                    <option value="">All Lifecycle Stages</option>
                    <option value="4" {{ request('stage') == '4' ? 'selected' : '' }}>Stage 4: Approval-in-Principle</option>
                    <option value="6" {{ request('stage') == '6' ? 'selected' : '' }}>Stage 6: Feasibility Study</option>
                    <option value="8" {{ request('stage') == '8' ? 'selected' : '' }}>Stage 8: Market Notice / RFQ</option>
                    <option value="11" {{ request('stage') == '11' ? 'selected' : '' }}>Stage 11: Financial Close</option>
                    <option value="12" {{ request('stage') == '12' ? 'selected' : '' }}>Stage 12: Implementation / Construction</option>
                    <option value="13" {{ request('stage') == '13' ? 'selected' : '' }}>Stage 13: Operational</option>
                </select>
            </div>

            <!-- Filter Buttons -->
            <div class="flex items-center space-x-2">
                <button type="submit" class="w-full bg-pipra-800 hover:bg-pipra-900 text-white font-semibold py-2.5 px-4 rounded-md text-xs transition">
                    Filter Projects
                </button>
                @if(request()->hasAny(['q', 'sector', 'stage', 'investment_ready']))
                    <a href="{{ route('projects.index') }}" class="text-xs text-slate-500 hover:text-slate-800 px-2 py-2">Reset</a>
                @endif
            </div>
        </form>
    </div>
</div>

<!-- Project Pipeline Grid -->
<div class="py-12 bg-pipra-sand">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        @if($projects->isEmpty())
            <div class="text-center py-16 bg-white rounded-lg border border-slate-200">
                <svg class="w-12 h-12 text-slate-400 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <h3 class="text-base font-bold text-slate-800">No projects match the selected criteria</h3>
                <p class="text-xs text-slate-500 mt-1">Try resetting your filters or modifying your search terms.</p>
                <a href="{{ route('projects.index') }}" class="mt-4 inline-block text-xs font-semibold text-pipra-800 underline">Reset all filters</a>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($projects as $project)
                    <div class="bg-white rounded-lg border border-slate-200 shadow-xs flex flex-col justify-between hover:shadow-md transition">
                        <div class="p-6">
                            <div class="flex justify-between items-center mb-3">
                                <span class="text-xs font-semibold px-2.5 py-1 rounded bg-slate-100 text-slate-700">{{ $project->sector }}</span>
                                @if($project->is_open_for_investment)
                                    <span class="text-[11px] font-bold px-2 py-0.5 rounded bg-amber-100 text-amber-900 border border-amber-300">Open for EOI</span>
                                @endif
                            </div>

                            <span class="text-[11px] font-mono font-medium text-slate-400">{{ $project->project_code }}</span>
                            <h3 class="text-base font-bold text-slate-900 mt-1 mb-2 leading-snug">
                                <a href="{{ route('projects.show', $project->slug) }}" class="hover:text-pipra-800 transition">
                                    {{ $project->title }}
                                </a>
                            </h3>

                            <p class="text-xs text-slate-600 line-clamp-3 mb-4 leading-relaxed">{{ $project->description }}</p>

                            <div class="bg-slate-50 p-3.5 rounded text-xs space-y-1.5 border border-slate-100">
                                <div class="flex justify-between">
                                    <span class="text-slate-500">Sponsoring MDA:</span>
                                    <span class="font-semibold text-slate-800 truncate max-w-[180px]">{{ $project->sponsoring_mda }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-slate-500">Location:</span>
                                    <span class="font-semibold text-slate-800">{{ $project->lga }} LGA</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-slate-500">Lifecycle Stage:</span>
                                    <span class="font-bold text-pipra-800">Stage {{ $project->current_stage }}</span>
                                </div>
                                @if($project->estimated_capital_value)
                                    <div class="flex justify-between pt-1 border-t border-slate-200">
                                        <span class="text-slate-500">Estimated Capex:</span>
                                        <span class="font-extrabold text-slate-900">NGN {{ number_format($project->estimated_capital_value, 0) }}</span>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="p-4 bg-slate-50 border-t border-slate-100 flex justify-between items-center text-xs">
                            <a href="{{ route('projects.show', $project->slug) }}" class="font-bold text-pipra-800 hover:text-pipra-900">
                                View Disclosure Profile &rarr;
                            </a>
                            @if($project->is_open_for_investment)
                                <a href="{{ route('invest.enquiry') }}?project_id={{ $project->id }}" class="font-semibold text-amber-900 hover:underline">
                                    Submit EOI
                                </a>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-8">
                {{ $projects->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
