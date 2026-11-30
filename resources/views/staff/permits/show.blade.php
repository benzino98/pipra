@extends('layouts.staff')

@section('title', 'Permit Profile: ' . $permit->permit_number)
@section('page_title', 'Statutory Permit Record')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">

    <div class="flex items-center justify-between">
        <a href="{{ route('staff.permits.index') }}" class="text-xs text-slate-500 hover:text-slate-800 flex items-center gap-1 font-semibold">
            &larr; Back to Permits Register
        </a>
        <div class="flex items-center gap-3">
            <a href="{{ route('staff.permits.pdf', $permit) }}"
               class="bg-pipra-800 hover:bg-pipra-700 text-white text-xs font-bold px-4 py-2 rounded-lg transition shadow-xs flex items-center gap-1.5">
                <span>📄</span> Download Official PDF
            </a>
            <a href="{{ $permit->verification_url }}" target="_blank"
               class="bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 text-xs font-semibold px-4 py-2 rounded-lg transition flex items-center gap-1.5 shadow-xs">
                <span>🔍</span> Public Verification Link &rarr;
            </a>
        </div>
    </div>

    {{-- Permit Card Banner --}}
    <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-xs space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4 pb-6 border-b border-slate-200">
            <div>
                <span class="text-[10px] uppercase font-bold text-slate-400 tracking-wider">Official Statutory Permit</span>
                <h1 class="text-2xl font-mono font-black text-pipra-900 mt-0.5">{{ $permit->permit_number }}</h1>
                <p class="text-xs text-slate-500 mt-1">
                    Grantee: <strong class="text-slate-900">{{ $permit->organisation->name }}</strong> (CAC: {{ $permit->organisation->rc_number ?? '—' }})
                </p>
            </div>
            <div class="text-right">
                <span class="px-3 py-1 rounded-full text-xs font-bold uppercase
                    {{ $permit->status === 'active' ? 'bg-green-100 text-green-800 border border-green-200' : 'bg-amber-100 text-amber-800 border border-amber-200' }}">
                    Status: {{ $permit->status }}
                </span>
                <span class="block text-[11px] text-slate-400 mt-1 font-mono">Token: {{ $permit->verification_token }}</span>
            </div>
        </div>

        <dl class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-xs">
            <div>
                <dt class="text-slate-500 font-medium">Service Category</dt>
                <dd class="font-bold text-slate-900 mt-0.5">{{ $permit->service->name }} ({{ $permit->service->code }})</dd>
            </div>
            <div>
                <dt class="text-slate-500 font-medium">Issue Date</dt>
                <dd class="font-bold text-slate-900 mt-0.5">{{ $permit->issue_date->format('d M Y') }}</dd>
            </div>
            <div>
                <dt class="text-slate-500 font-medium">Statutory Expiration</dt>
                <dd class="font-bold text-slate-900 mt-0.5">{{ $permit->expiry_date->format('d M Y') }}</dd>
            </div>
            <div>
                <dt class="text-slate-500 font-medium">Authorizing Officer</dt>
                <dd class="font-bold text-slate-900 mt-0.5">{{ $permit->issuer->name }} ({{ $permit->issuer->designation ?? 'Director' }})</dd>
            </div>
            <div>
                <dt class="text-slate-500 font-medium">Related Application</dt>
                <dd class="font-bold text-slate-900 mt-0.5">
                    <a href="{{ route('staff.applications.show', $permit->application) }}" class="text-pipra-800 hover:underline">
                        {{ $permit->application->reference_number }}
                    </a>
                </dd>
            </div>
            <div>
                <dt class="text-slate-500 font-medium">Renewal Count</dt>
                <dd class="font-bold text-slate-900 mt-0.5">{{ $permit->renewal_count }} time(s)</dd>
            </div>
        </dl>

        {{-- Covered Assets --}}
        @if(!empty($permit->assets_covered))
            <div class="pt-4 border-t border-slate-100">
                <h3 class="text-xs font-bold text-slate-800 uppercase tracking-wider mb-2">Permitted Infrastructure & Coordinates</h3>
                <div class="p-4 bg-slate-50 rounded-xl grid grid-cols-2 gap-3 text-xs">
                    @foreach($permit->assets_covered as $aKey => $aVal)
                        <div>
                            <dt class="text-slate-500 capitalize">{{ str_replace('_', ' ', $aKey) }}</dt>
                            <dd class="font-bold text-slate-900 mt-0.5">{{ $aVal ?? '—' }}</dd>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        {{-- Conditions of Grant --}}
        @if(!empty($permit->conditions))
            <div class="pt-4 border-t border-slate-100">
                <h3 class="text-xs font-bold text-slate-800 uppercase tracking-wider mb-2">Statutory Conditions of Issuance</h3>
                <ol class="list-decimal list-inside space-y-1.5 text-xs text-slate-700 pl-1">
                    @foreach($permit->conditions as $cond)
                        <li>{{ $cond }}</li>
                    @endforeach
                </ol>
            </div>
        @endif

        {{-- Suspension Controls --}}
        <div class="pt-6 border-t border-slate-200 flex items-center justify-between">
            @if($permit->status === 'active')
                <button type="button" @click="document.getElementById('suspend-box').classList.toggle('hidden')"
                        class="text-xs font-bold text-amber-700 hover:text-amber-800 border border-amber-300 px-4 py-2 rounded-lg">
                    ⚠️ Suspend Permit for Compliance Breach
                </button>
            @elseif($permit->status === 'suspended')
                <form method="POST" action="{{ route('staff.permits.reinstate', $permit) }}">
                    @csrf
                    <button type="submit" class="text-xs font-bold text-green-700 hover:text-green-800 border border-green-300 px-4 py-2 rounded-lg">
                        ✓ Reinstate Permit to Active
                    </button>
                </form>
            @endif
        </div>

        <div id="suspend-box" class="hidden p-4 bg-amber-50 rounded-xl border border-amber-200 text-xs space-y-3">
            <h4 class="font-bold text-amber-950">Record Ground for Permit Suspension</h4>
            <form method="POST" action="{{ route('staff.permits.suspend', $permit) }}" class="space-y-3">
                @csrf
                <textarea name="suspension_reason" rows="2" required placeholder="Specify non-compliance, excavation without warning signs, failure to reinstate within 48h..."
                          class="w-full text-xs border-amber-300 rounded-md"></textarea>
                <button type="submit" class="bg-amber-800 text-white font-bold px-4 py-2 rounded-lg">
                    Confirm Suspension
                </button>
            </form>
        </div>
    </div>

</div>
@endsection
