@extends('layouts.public')

@section('title', 'Track Application Status — PIPRA Plateau State')
@section('meta_description', 'Track the real-time processing status, SLA timeline, and regulatory decision of your PIPRA infrastructure permit application.')

@section('main')
<div class="bg-pipra-950 text-white py-12 border-b border-pipra-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center max-w-3xl">
        <span class="text-xs font-bold text-pipra-gold-400 tracking-widest uppercase">Transparency in Service Delivery</span>
        <h1 class="text-3xl font-extrabold text-white mt-1">Track Infrastructure Permit Application</h1>
        <p class="text-sm text-gray-300 mt-2 leading-relaxed">
            Enter your unique Application Reference Number (e.g. <span class="font-mono text-pipra-gold-300">PIPRA-APP-2026-0001</span>) or 32-character tracking code to inspect real-time progress.
        </p>
    </div>
</div>

<div class="py-12 bg-pipra-sand">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        <!-- Search Card -->
        <div class="bg-white rounded-lg border border-slate-200 p-6 sm:p-8 shadow-xs">
            <form method="GET" action="{{ route('track') }}" class="flex flex-col sm:flex-row gap-3">
                <div class="flex-grow">
                    <label for="ref" class="sr-only">Application Reference</label>
                    <input type="text" name="ref" id="ref" value="{{ $reference }}" required placeholder="Enter reference number (e.g. PIPRA-APP-2026-0001)" class="w-full text-xs px-4 py-3 border border-slate-300 rounded-md focus:ring-2 focus:ring-pipra-700 bg-slate-50 uppercase font-mono">
                </div>
                <button type="submit" class="bg-pipra-800 hover:bg-pipra-900 text-white font-bold px-6 py-3 rounded-md text-xs transition shrink-0 flex items-center justify-center space-x-1.5">
                    <svg class="w-4 h-4 text-pipra-gold-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    <span>Track Status</span>
                </button>
            </form>
        </div>

        @if($reference && !$application)
            <div class="bg-red-50 border border-red-200 text-red-900 rounded-lg p-6 text-center text-xs">
                <svg class="w-8 h-8 text-red-500 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                <h3 class="font-bold text-sm">Application Record Not Found</h3>
                <p class="mt-1 text-slate-600">No application matching <strong>{{ $reference }}</strong> was found. Please verify the code on your intake receipt.</p>
            </div>
        @elseif($application)
            <!-- Application Result Details -->
            <div class="bg-white rounded-lg border border-slate-200 shadow-xs overflow-hidden">
                <div class="p-6 bg-slate-50 border-b border-slate-200 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                    <div>
                        <span class="text-[11px] font-mono font-bold text-pipra-800">{{ $application->reference_number }}</span>
                        <h2 class="text-base font-bold text-slate-900 mt-0.5">{{ $application->project_title }}</h2>
                        <span class="text-xs text-slate-500">Service: {{ $application->service->name }}</span>
                    </div>
                    <div class="text-right">
                        <span class="inline-block px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-pipra-100 text-pipra-900 border border-pipra-300">
                            {{ ucfirst(str_replace('_', ' ', $application->status)) }}
                        </span>
                        <span class="block text-[11px] text-slate-400 mt-1">Submitted: {{ $application->submitted_at?->format('d M Y') ?? 'Draft' }}</span>
                    </div>
                </div>

                <!-- Clock & SLA State -->
                <div class="p-6 border-b border-slate-100 bg-emerald-50/50 flex flex-col sm:flex-row justify-between items-center text-xs gap-3">
                    <div class="flex items-center space-x-2">
                        <span class="w-2.5 h-2.5 rounded-full {{ $application->is_clock_paused ? 'bg-amber-500' : 'bg-emerald-500 animate-pulse' }}"></span>
                        <span class="font-bold text-slate-800">
                            SLA Clock Status: {{ $application->is_clock_paused ? 'Clock Paused (Waiting for External Dependency / Applicant)' : 'Active (Under State Review)' }}
                        </span>
                    </div>
                    <span class="text-slate-600">Target Standard: <strong>5 Working Days</strong></span>
                </div>

                <!-- Status Timeline -->
                <div class="p-6 sm:p-8">
                    <h3 class="text-sm font-bold text-slate-900 uppercase tracking-wider mb-6 pb-2 border-b border-slate-100">
                        Public Milestone Timeline
                    </h3>

                    @if($application->statusHistories->isEmpty())
                        <p class="text-xs text-slate-500">Application intake is being processed.</p>
                    @else
                        <div class="relative pl-6 space-y-6 before:absolute before:left-2 before:top-2 before:bottom-2 before:w-0.5 before:bg-slate-200">
                            @foreach($application->statusHistories as $hist)
                                <div class="relative">
                                    <div class="absolute -left-[27px] top-1 w-3 h-3 rounded-full bg-pipra-800 ring-4 ring-pipra-100"></div>
                                    <div class="bg-slate-50 p-4 rounded border border-slate-100 text-xs">
                                        <div class="flex justify-between items-center mb-1">
                                            <h4 class="font-bold text-slate-900">{{ $hist->action_title }}</h4>
                                            <span class="text-[11px] text-slate-400 font-mono">{{ $hist->created_at->format('d M Y, h:i A') }}</span>
                                        </div>
                                        @if($hist->notes)
                                            <p class="text-slate-600 mt-1 leading-relaxed">{{ $hist->notes }}</p>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                <div class="p-6 bg-slate-50 border-t border-slate-200 flex justify-between items-center text-xs">
                    <span class="text-slate-500">Need clarification? Quote your reference to our intake desk.</span>
                    <a href="{{ route('login') }}" class="font-bold text-pipra-800 hover:underline">
                        Sign in to Portal for Full Records &rarr;
                    </a>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
