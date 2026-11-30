@extends('layouts.staff')

@section('title', 'Staff Regulatory Alerts')
@section('page_title', 'Regulatory Workflow Alerts & Dispatch Log')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    {{-- Header & Action Bar --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-xl font-bold text-slate-900">Regulatory Dispatch & Workflow Alerts</h1>
            <p class="text-xs text-slate-500 mt-0.5">
                Real-time regulatory milestones, applicant submissions, deficiency resolutions, and SLA deadline warnings.
            </p>
        </div>

        @if($unreadCount > 0)
            <form method="POST" action="{{ route('staff.notifications.read_all') }}">
                @csrf
                <button type="submit" class="px-3 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-lg transition shadow-2xs">
                    Mark All ({{ $unreadCount }}) as Read
                </button>
            </form>
        @endif
    </div>

    {{-- Notification List Card --}}
    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs">
        <div class="divide-y divide-slate-100">
            @forelse($notifications as $notif)
                @php
                    $isUnread = is_null($notif->read_at);
                    $data = $notif->data;
                @endphp
                <div class="p-4 sm:p-5 flex items-start gap-4 transition hover:bg-slate-50/70 {{ $isUnread ? 'bg-amber-50/20 border-l-4 border-l-amber-500' : '' }}">
                    <div class="w-9 h-9 rounded-full flex items-center justify-center shrink-0
                        {{ ($data['type'] ?? '') === 'warning' ? 'bg-red-100 text-red-800' : (($data['type'] ?? '') === 'success' ? 'bg-green-100 text-green-800' : 'bg-slate-100 text-slate-700') }}">
                        @if(($data['type'] ?? '') === 'warning')
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                        @elseif(($data['type'] ?? '') === 'success')
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        @else
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                        @endif
                    </div>

                    <div class="flex-1 min-w-0">
                        <div class="flex items-center justify-between gap-2 mb-1">
                            <h3 class="text-xs font-bold text-slate-900">
                                {{ $data['title'] ?? 'Staff Alert' }}
                            </h3>
                            <span class="text-[11px] font-mono text-slate-400">
                                {{ $notif->created_at->diffForHumans() }}
                            </span>
                        </div>

                        <p class="text-xs text-slate-600 leading-relaxed">
                            {{ $data['message'] ?? '' }}
                        </p>

                        @if(!empty($data['reference_number']))
                            <div class="mt-2 flex items-center gap-2">
                                <span class="font-mono text-[10px] font-bold px-2 py-0.5 bg-slate-100 text-slate-700 rounded">
                                    {{ $data['reference_number'] }}
                                </span>
                            </div>
                        @endif

                        <div class="mt-3 flex items-center gap-3">
                            <form method="POST" action="{{ route('staff.notifications.read', $notif->id) }}">
                                @csrf
                                <button type="submit" class="text-xs font-bold text-pipra-800 hover:text-pipra-900">
                                    {{ !empty($data['action_url']) ? 'Open Dossier →' : 'Dismiss Alert' }}
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <div class="p-12 text-center text-slate-400 space-y-2">
                    <svg class="w-10 h-10 mx-auto text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <p class="text-xs font-medium">All clear! No pending workflow alerts.</p>
                </div>
            @endforelse
        </div>

        @if($notifications->hasPages())
            <div class="p-4 border-t border-slate-200">
                {{ $notifications->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
