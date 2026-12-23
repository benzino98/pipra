@extends('layouts.public')

@section('title', 'Laws, Policies & Resource Library — PIPRA Plateau State')
@section('meta_description', 'Download official legislation, Plateau State PPP policies, disclosure guidelines, PFF governance manuals, and citizen charters.')

@section('main')
<div class="bg-pipra-950 text-white py-12 border-b border-pipra-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <span class="text-xs font-bold text-pipra-gold-400 tracking-widest uppercase">Knowledge &amp; Disclosures</span>
        <h1 class="text-3xl font-extrabold text-white mt-1">Resource &amp; Documentation Library</h1>
        <p class="text-sm text-gray-300 mt-2 max-w-3xl leading-relaxed">
            Access statutory legislation, Executive Council resolutions, approved PPP policy frameworks, and regulatory forms.
        </p>
    </div>
</div>

<!-- Search & Categories Bar -->
<div class="bg-white border-b border-slate-200 py-6 sticky top-20 z-30 shadow-xs">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <form method="GET" action="{{ route('resources.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="lg:col-span-2">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Search document title or keywords..." class="w-full text-xs px-3.5 py-2.5 border border-slate-300 rounded-md bg-slate-50 focus:ring-2 focus:ring-pipra-700">
            </div>
            <div>
                <select name="category" onchange="this.form.submit()" class="w-full text-xs px-3.5 py-2.5 border border-slate-300 rounded-md bg-white focus:ring-2 focus:ring-pipra-700">
                    <option value="">All Categories</option>
                    <option value="laws_acts" {{ request('category') == 'laws_acts' ? 'selected' : '' }}>Enabling Laws &amp; Acts</option>
                    <option value="ppp_policies" {{ request('category') == 'ppp_policies' ? 'selected' : '' }}>PPP Policies &amp; Disclosures</option>
                    <option value="pff_framework" {{ request('category') == 'pff_framework' ? 'selected' : '' }}>Project Facilitation Fund (PFF)</option>
                    <option value="guidelines" {{ request('category') == 'guidelines' ? 'selected' : '' }}>SLA &amp; Citizen Charters</option>
                    <option value="forms_templates" {{ request('category') == 'forms_templates' ? 'selected' : '' }}>Forms &amp; Templates</option>
                </select>
            </div>
            <div class="flex items-center space-x-2">
                <button type="submit" class="w-full bg-pipra-800 hover:bg-pipra-900 text-white font-semibold py-2.5 px-4 rounded-md text-xs transition">
                    Filter Documents
                </button>
                @if(request()->hasAny(['q', 'category']))
                    <a href="{{ route('resources.index') }}" class="text-xs text-slate-500 hover:text-slate-800 px-2 py-2">Reset</a>
                @endif
            </div>
        </form>
    </div>
</div>

<div class="py-12 bg-pipra-sand">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        @if(session('error'))
            <div class="mb-6 bg-amber-50 border border-amber-300 text-amber-900 rounded-lg px-4 py-3 text-xs font-medium">
                {{ session('error') }}
            </div>
        @endif
        @if($resources->isEmpty())
            <div class="text-center py-16 bg-white rounded-lg border border-slate-200">
                <h3 class="text-base font-bold text-slate-800">No documents found matching your filter</h3>
                <p class="text-xs text-slate-500 mt-1">Please try modifying your search keywords.</p>
                <a href="{{ route('resources.index') }}" class="mt-4 inline-block text-xs font-semibold text-pipra-800 underline">View all resources</a>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($resources as $resource)
                    <div class="bg-white rounded-lg border border-slate-200 p-6 flex flex-col justify-between hover:shadow-md transition">
                        <div>
                            <div class="flex justify-between items-start mb-3">
                                <span class="text-[10px] uppercase font-bold tracking-wider px-2 py-0.5 rounded bg-slate-100 text-slate-700">
                                    {{ str_replace('_', ' ', $resource->category) }}
                                </span>
                                <span class="text-xs font-mono font-bold text-pipra-800 uppercase px-1.5 py-0.5 rounded bg-pipra-50 border border-pipra-200">
                                    {{ $resource->file_extension }}
                                </span>
                            </div>

                            <h3 class="text-sm font-bold text-slate-900 mb-2 leading-snug">
                                <a href="{{ route('resources.show', $resource->slug) }}" class="hover:text-pipra-800 transition">
                                    {{ $resource->title }}
                                </a>
                            </h3>

                            <p class="text-xs text-slate-600 line-clamp-3 mb-4 leading-relaxed">{{ $resource->description }}</p>

                            <div class="text-[11px] text-slate-400 space-y-1 pt-2 border-t border-slate-100">
                                <p>Version: <strong class="text-slate-600">{{ $resource->version }}</strong> • Effective: <strong class="text-slate-600">{{ $resource->effective_date?->format('d M Y') ?? 'N/A' }}</strong></p>
                                <p>Downloads: {{ number_format($resource->download_count) }} times</p>
                            </div>
                        </div>

                        <div class="pt-4 border-t border-slate-100 flex items-center justify-between text-xs">
                            <a href="{{ route('resources.show', $resource->slug) }}" class="font-semibold text-slate-700 hover:text-pipra-800">
                                Details
                            </a>
                            <a href="{{ route('resources.download', $resource->id) }}" class="font-bold text-pipra-800 hover:underline flex items-center space-x-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                                <span>Download PDF</span>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-8">
                {{ $resources->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
