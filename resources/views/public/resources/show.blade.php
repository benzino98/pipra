@extends('layouts.public')

@section('title', $resource->title . ' — Resource Library | PIPRA')
@section('meta_description', $resource->description)

@section('main')
<div class="bg-pipra-950 text-white py-10 border-b border-pipra-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav class="flex items-center space-x-2 text-xs text-slate-400 mb-4">
            <a href="{{ route('home') }}" class="hover:text-white">Home</a>
            <span>&rsaquo;</span>
            <a href="{{ route('resources.index') }}" class="hover:text-white">Resources</a>
            <span>&rsaquo;</span>
            <span class="text-pipra-gold-400 font-medium truncate max-w-sm">{{ $resource->title }}</span>
        </nav>

        <span class="text-xs uppercase font-bold tracking-wider px-2.5 py-0.5 rounded bg-pipra-900 text-pipra-gold-300 border border-pipra-700">
            {{ str_replace('_', ' ', $resource->category) }}
        </span>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-white mt-2 max-w-4xl leading-tight">{{ $resource->title }}</h1>
    </div>
</div>

<div class="py-12 bg-pipra-sand">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        @if(session('error'))
            <div class="mb-6 bg-amber-50 border border-amber-300 text-amber-900 rounded-lg px-4 py-3 text-xs font-medium">
                {{ session('error') }}
            </div>
        @endif
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            <div class="lg:col-span-8 bg-white p-8 rounded-lg border border-slate-200 shadow-xs space-y-6">
                <div>
                    <h2 class="text-lg font-bold text-slate-900 mb-3">Document Summary &amp; Scope</h2>
                    <p class="text-xs sm:text-sm text-slate-700 leading-relaxed">{{ $resource->description }}</p>
                </div>

                <div class="bg-slate-50 p-6 rounded-lg border border-slate-200 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                    <div class="text-xs space-y-1">
                        <p>File Classification: <strong>Official Public Document</strong></p>
                        <p>Format: <strong>{{ strtoupper($resource->file_extension) }} ({{ round($resource->file_size / 1024 / 1024, 2) }} MB)</strong></p>
                        <p>Effective Date: <strong>{{ $resource->effective_date?->format('d M Y') ?? 'N/A' }}</strong></p>
                        <p>Total Downloads: <strong>{{ number_format($resource->download_count) }}</strong></p>
                    </div>

                    <a href="{{ route('resources.download', $resource->id) }}" class="bg-pipra-800 hover:bg-pipra-900 text-white font-bold px-6 py-3 rounded text-xs transition flex items-center space-x-2">
                        <svg class="w-4 h-4 text-pipra-gold-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                        <span>Download Official Copy</span>
                    </a>
                </div>
            </div>

            <div class="lg:col-span-4 space-y-6">
                <div class="bg-white p-6 rounded-lg border border-slate-200 shadow-xs space-y-3">
                    <h3 class="text-sm font-bold text-slate-900 uppercase tracking-wider pb-3 border-b border-slate-100">
                        Document Governance
                    </h3>
                    <p class="text-xs text-slate-600 leading-relaxed">
                        Published by the Plateau State Infrastructure Promotion and Regulatory Agency. For verification of document authenticity, contact the Registry and Records Office.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
