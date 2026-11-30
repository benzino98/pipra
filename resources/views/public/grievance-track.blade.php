@extends('layouts.public')

@section('title', 'Track Grievance Ticket | PIPRA')
@section('meta_description', 'Track your grievance redress ticket status with the Plateau State Infrastructure Promotion and Regulatory Agency.')

@section('main')
<!-- Header -->
<div class="bg-pipra-950 text-white py-12 border-b border-pipra-800">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-2xl sm:text-3xl font-extrabold text-white">Grievance Ticket Tracker</h1>
        <p class="text-xs sm:text-sm text-gray-300 mt-2 max-w-xl mx-auto">
            Plateau State Grievance Redress Mechanism (GRM). Enter your official tracking ticket number to view investigation progress.
        </p>

        <!-- Search Form -->
        <form method="GET" action="{{ route('grievance.track') }}" class="mt-6 max-w-md mx-auto flex gap-2">
            <input type="text" name="ticket" value="{{ $ticketNumber }}" required
                   placeholder="e.g. PIPRA-GRM-2026-0001"
                   class="flex-1 bg-white text-slate-900 text-xs rounded-lg px-4 py-2.5 font-mono border-0 focus:ring-2 focus:ring-pipra-gold-400">
            <button type="submit" class="bg-pipra-gold-400 hover:bg-pipra-gold-300 text-pipra-950 text-xs font-bold px-5 py-2.5 rounded-lg shadow-sm transition">
                Track Ticket
            </button>
        </form>
    </div>
</div>

<div class="py-12 bg-pipra-sand">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        @if($ticketNumber && !$ticket)
            <div class="bg-white rounded-2xl border border-red-200 p-8 text-center space-y-3 shadow-xs">
                <div class="w-12 h-12 rounded-full bg-red-100 text-red-600 flex items-center justify-center mx-auto text-lg font-bold">✕</div>
                <h2 class="text-base font-bold text-slate-900">No Record Found</h2>
                <p class="text-xs text-slate-500 max-w-md mx-auto">
                    No grievance ticket matches <strong class="font-mono text-slate-700">{{ $ticketNumber }}</strong>. Please check your acknowledgement slip or contact our ombudsman desk.
                </p>
                <a href="{{ route('grievance') }}" class="inline-block text-xs font-bold text-pipra-800 hover:underline pt-2">
                    Submit New Grievance →
                </a>
            </div>
        @elseif($ticket)
            <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs space-y-6 p-6 sm:p-8">
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 pb-4">
                    <div>
                        <span class="font-mono text-xs font-bold px-2.5 py-0.5 bg-slate-100 text-slate-800 rounded">
                            {{ $ticket->ticket_number }}
                        </span>
                        <h2 class="text-base font-bold text-slate-900 mt-1">
                            {{ ucwords(str_replace('_', ' ', $ticket->category)) }}
                        </h2>
                    </div>
                    <span class="text-xs px-3 py-1 rounded-full font-bold uppercase tracking-wider
                        {{ $ticket->status === 'resolved' ? 'bg-green-100 text-green-800' : ($ticket->status === 'closed' ? 'bg-slate-100 text-slate-600' : 'bg-blue-100 text-blue-800') }}">
                        {{ ucfirst($ticket->status) }}
                    </span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                    <div>
                        <span class="text-slate-400 block text-[11px]">Complainant</span>
                        <span class="font-bold text-slate-800 block mt-0.5">{{ $ticket->complainant_name }}</span>
                    </div>
                    <div>
                        <span class="text-slate-400 block text-[11px]">Submission Date</span>
                        <span class="font-bold text-slate-800 block mt-0.5">{{ $ticket->created_at->format('d M Y, H:i') }}</span>
                    </div>
                    @if($ticket->related_application_ref)
                        <div>
                            <span class="text-slate-400 block text-[11px]">Linked Regulatory Dossier</span>
                            <span class="font-mono font-bold text-slate-800 block mt-0.5">{{ $ticket->related_application_ref }}</span>
                        </div>
                    @endif
                </div>

                <div class="p-4 bg-slate-50 rounded-xl border border-slate-200 text-xs">
                    <span class="text-slate-400 font-semibold block text-[11px] mb-1">Grievance Summary</span>
                    <p class="text-slate-700 leading-relaxed whitespace-pre-line">{{ $ticket->description }}</p>
                </div>

                @if($ticket->status === 'resolved' && $ticket->resolution_notes)
                    <div class="p-4 bg-emerald-50 rounded-xl border border-emerald-200 text-xs text-emerald-950 space-y-1">
                        <span class="font-bold uppercase tracking-wider text-[11px] text-emerald-800 block">Official PIPRA Ombudsman Resolution</span>
                        <p class="leading-relaxed whitespace-pre-line">{{ $ticket->resolution_notes }}</p>
                        @if($ticket->resolved_at)
                            <span class="text-[10px] text-emerald-700 block mt-2">
                                Resolved on {{ \Carbon\Carbon::parse($ticket->resolved_at)->format('d M Y \a\t H:i') }}
                            </span>
                        @endif
                    </div>
                @else
                    <div class="p-4 bg-amber-50 rounded-xl border border-amber-200 text-xs text-amber-900 space-y-1">
                        <span class="font-bold uppercase tracking-wider text-[11px] text-amber-800 block">Investigation Active</span>
                        <p class="leading-relaxed">
                            Your ticket is currently assigned to a designated GRM officer and undergoing administrative investigation under Plateau State Public Service Regulations.
                        </p>
                    </div>
                @endif
            </div>
        @else
            <div class="bg-white rounded-2xl border border-slate-200 p-8 text-center space-y-3 shadow-xs">
                <div class="w-12 h-12 rounded-full bg-pipra-50 text-pipra-800 flex items-center justify-center mx-auto text-lg font-bold">?</div>
                <h2 class="text-base font-bold text-slate-900">Enter Your Ticket Number Above</h2>
                <p class="text-xs text-slate-500 max-w-md mx-auto">
                    You can find your GRM ticket reference in your submission acknowledgement receipt or confirmation email.
                </p>
            </div>
        @endif
    </div>
</div>
@endsection
