@extends('layouts.public')

@section('title', 'Verify Infrastructure Permit — PIPRA Plateau State')
@section('meta_description', 'Verify the statutory authenticity, current validity, and expiry date of an infrastructure or right-of-way permit issued by PIPRA Plateau State.')

@section('main')
<div class="bg-pipra-950 text-white py-12 border-b border-pipra-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center max-w-3xl">
        <span class="text-xs font-bold text-pipra-gold-400 tracking-widest uppercase">Public Verification Portal</span>
        <h1 class="text-3xl font-extrabold text-white mt-1">Verify Issued Infrastructure Permit</h1>
        <p class="text-sm text-gray-300 mt-2 leading-relaxed">
            Scan the anti-tamper QR code on the physical certificate or enter the sequential Permit Number (e.g. <span class="font-mono text-pipra-gold-300">PIPRA/PERM/2026/0001</span>).
        </p>
    </div>
</div>

<div class="py-12 bg-pipra-sand">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        <!-- Verification Input Card -->
        <div class="bg-white rounded-lg border border-slate-200 p-6 sm:p-8 shadow-xs">
            <form method="GET" action="{{ route('verify.permit') }}" class="flex flex-col sm:flex-row gap-3">
                <div class="flex-grow">
                    <label for="code" class="sr-only">Permit Number or QR Token</label>
                    <input type="text" name="code" id="code" value="{{ $code }}" required placeholder="Enter Permit Number or Token (e.g. PIPRA/PERM/2026/0001)" class="w-full text-xs px-4 py-3 border border-slate-300 rounded-md focus:ring-2 focus:ring-pipra-700 bg-slate-50 uppercase font-mono">
                </div>
                <button type="submit" class="bg-pipra-800 hover:bg-pipra-900 text-white font-bold px-6 py-3 rounded-md text-xs transition shrink-0 flex items-center justify-center space-x-1.5">
                    <svg class="w-4 h-4 text-pipra-gold-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span>Verify Authenticity</span>
                </button>
            </form>
        </div>

        @if($code && !$permit)
            <div class="bg-red-50 border border-red-200 text-red-900 rounded-lg p-6 text-center text-xs">
                <svg class="w-8 h-8 text-red-500 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                <h3 class="font-bold text-sm">Invalid or Unrecognized Permit Certificate</h3>
                <p class="mt-1 text-slate-600">The certificate code <strong>{{ $code }}</strong> does not match any official permit issued by PIPRA. Unpermitted infrastructure is subject to statutory enforcement and dismantling.</p>
            </div>
        @elseif($permit)
            <!-- Verified Authenticity Certificate Display -->
            <div class="bg-white rounded-lg border-2 {{ $permit->status === 'active' ? 'border-emerald-500' : 'border-amber-500' }} shadow-md overflow-hidden">
                <div class="p-6 {{ $permit->status === 'active' ? 'bg-emerald-50 text-emerald-950' : 'bg-amber-50 text-amber-950' }} border-b border-slate-200 flex items-center space-x-3">
                    <div class="w-10 h-10 rounded-full {{ $permit->status === 'active' ? 'bg-emerald-600' : 'bg-amber-600' }} text-white flex items-center justify-center shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    </div>
                    <div>
                        <h2 class="text-base font-extrabold uppercase tracking-wide">
                            {{ $permit->status === 'active' ? 'Official & Valid Permit Certificate' : 'Permit Status: ' . strtoupper($permit->status) }}
                        </h2>
                        <span class="text-xs">Plateau State Infrastructure Promotion and Regulatory Agency</span>
                    </div>
                </div>

                <div class="p-6 sm:p-8 space-y-4 text-xs">
                    <div class="grid grid-cols-2 gap-4 pb-4 border-b border-slate-100">
                        <div>
                            <span class="text-slate-500 block">Permit Registration Number:</span>
                            <span class="font-mono font-bold text-slate-900 text-sm">{{ $permit->permit_number }}</span>
                        </div>
                        <div>
                            <span class="text-slate-500 block">Permit Holder Organisation:</span>
                            <span class="font-bold text-slate-900 text-sm">{{ $permit->organisation->name }}</span>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4 pb-4 border-b border-slate-100">
                        <div>
                            <span class="text-slate-500 block">Permitted Service Scope:</span>
                            <span class="font-bold text-slate-800">{{ $permit->service->name }}</span>
                        </div>
                        <div>
                            <span class="text-slate-500 block">Issuing Statutory Authority:</span>
                            <span class="font-bold text-slate-800">Directorate of Regulatory Services, PIPRA</span>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4 pb-4 border-b border-slate-100">
                        <div>
                            <span class="text-slate-500 block">Date of Grant / Issue:</span>
                            <span class="font-bold text-slate-800">{{ $permit->issue_date->format('d F Y') }}</span>
                        </div>
                        <div>
                            <span class="text-slate-500 block">Statutory Expiry Date:</span>
                            <span class="font-bold text-slate-800">{{ $permit->expiry_date->format('d F Y') }}</span>
                        </div>
                    </div>

                    <div class="pt-2 text-[11px] text-slate-500 italic leading-relaxed">
                        Notice: This verification screen confirms statutory grant validity under Part III, No. 15 of PIPRA Law 2017. Detailed engineering coordinates, applicant financials, and confidential KYC documents are protected.
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
