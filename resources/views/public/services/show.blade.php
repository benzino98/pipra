@extends('layouts.public')

@section('title', $service->name . ' — Requirements & Standards | PIPRA')
@section('meta_description', 'Application requirements, document checklist, approved fees, and statutory SLA timelines for ' . $service->name . ' in Plateau State.')

@section('main')
<div class="bg-pipra-950 text-white py-10 border-b border-pipra-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav class="flex items-center space-x-2 text-xs text-slate-400 mb-4">
            <a href="{{ route('home') }}" class="hover:text-white">Home</a>
            <span>&rsaquo;</span>
            <a href="{{ route('services.index') }}" class="hover:text-white">Services</a>
            <span>&rsaquo;</span>
            <span class="text-pipra-gold-400 font-medium truncate max-w-sm">{{ $service->name }}</span>
        </nav>

        <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-6">
            <div>
                <div class="flex items-center space-x-2 mb-2">
                    <span class="text-xs font-mono bg-pipra-900 border border-pipra-700 px-2 py-0.5 rounded text-pipra-gold-400">{{ $service->code }}</span>
                    <span class="text-xs bg-emerald-900 text-emerald-200 px-2.5 py-0.5 rounded-full font-semibold">SLA: {{ $service->target_sla_days }} Working Days</span>
                </div>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-white leading-tight max-w-3xl">{{ $service->name }}</h1>
                <p class="text-xs text-gray-400 mt-2">
                    Responsible Unit: <strong>{{ $service->responsible_unit }}</strong> • Legal Basis: <strong>{{ $service->legal_basis }}</strong>
                </p>
            </div>

            <a href="{{ route('apply.start') }}" class="shrink-0 bg-pipra-gold-400 hover:bg-pipra-gold-300 text-pipra-950 font-bold px-6 py-3 rounded-md text-xs shadow-md transition">
                Begin Application Online &rarr;
            </a>
        </div>
    </div>
</div>

<div class="py-12 bg-pipra-sand">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            <!-- Left Main Column -->
            <div class="lg:col-span-8 space-y-8">
                <!-- Description -->
                <div class="bg-white rounded-lg border border-slate-200 p-6 sm:p-8 shadow-xs space-y-4">
                    <h2 class="text-lg font-bold text-slate-900 pb-3 border-b border-slate-100">Service Description &amp; Scope</h2>
                    <p class="text-xs sm:text-sm text-slate-700 leading-relaxed">{{ $service->description }}</p>
                </div>

                <!-- Mandatory Document Checklist -->
                <div class="bg-white rounded-lg border border-slate-200 p-6 sm:p-8 shadow-xs">
                    <div class="flex items-center justify-between pb-3 border-b border-slate-100 mb-6">
                        <h2 class="text-lg font-bold text-slate-900">Required KYC &amp; Technical Documents</h2>
                        <span class="text-xs text-slate-500 font-medium">{{ count($service->requirements) }} Items Listed</span>
                    </div>

                    @if($service->requirements->isEmpty())
                        <p class="text-xs text-slate-500">General corporate registration and engineering drawings are required for intake.</p>
                    @else
                        <div class="space-y-3">
                            @foreach($service->requirements as $req)
                                <div class="flex items-start justify-between p-4 rounded bg-slate-50 border border-slate-200">
                                    <div class="space-y-1">
                                        <div class="flex items-center space-x-2">
                                            <h4 class="text-xs font-bold text-slate-900">{{ $req->name }}</h4>
                                            @if($req->is_mandatory)
                                                <span class="text-[10px] bg-red-100 text-red-800 font-bold px-1.5 py-0.5 rounded">Mandatory</span>
                                            @else
                                                <span class="text-[10px] bg-slate-200 text-slate-700 font-medium px-1.5 py-0.5 rounded">Optional</span>
                                            @endif
                                        </div>
                                        <p class="text-[11px] text-slate-500 font-mono">Format: PDF, DWG, GeoTIFF, or Certified Scan (Max 10MB)</p>
                                    </div>
                                    <svg class="w-5 h-5 text-pipra-800 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                <!-- Mandatory Workflow Gates -->
                <div class="bg-white rounded-lg border border-slate-200 p-6 sm:p-8 shadow-xs">
                    <h2 class="text-lg font-bold text-slate-900 pb-3 border-b border-slate-100 mb-6">Processing Gates &amp; Service Standards</h2>
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                        <div class="p-4 bg-slate-50 rounded border border-slate-200">
                            <span class="font-bold text-slate-900 block mb-1">Gate 1: Completeness Intake Screening</span>
                            <p class="text-slate-600 leading-relaxed">Completeness checked within 24 hours. Incomplete files trigger structured Deficiency Notices.</p>
                        </div>
                        <div class="p-4 bg-slate-50 rounded border border-slate-200">
                            <span class="font-bold text-slate-900 block mb-1">Gate 2: Technical &amp; Wayleave Assessment</span>
                            <p class="text-slate-600 leading-relaxed">Engineering drawings and route alignments reviewed by state telecommunications/electrical engineers.</p>
                        </div>
                        <div class="p-4 bg-slate-50 rounded border border-slate-200">
                            <span class="font-bold text-slate-900 block mb-1">Gate 3: Field Inspection &amp; Clearance</span>
                            <p class="text-slate-600 leading-relaxed">On-site verification conducted between 8:00 AM and 4:00 PM; security clearance logged where required.</p>
                        </div>
                        <div class="p-4 bg-slate-50 rounded border border-slate-200">
                            <span class="font-bold text-slate-900 block mb-1">Gate 4: Fee Assessment &amp; Statutory Approval</span>
                            <p class="text-slate-600 leading-relaxed">Approved tariffs assessed; permit issued with anti-tamper QR code upon verified payment confirmation.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Sidebar: Tariffs & CTA -->
            <div class="lg:col-span-4 space-y-6">
                <!-- Indicative Tariff Card -->
                <div class="bg-white rounded-lg border border-slate-200 p-6 shadow-xs space-y-4">
                    <h3 class="text-sm font-bold text-slate-900 uppercase tracking-wider pb-3 border-b border-slate-100">
                        Applicable Fee Schedule
                    </h3>

                    @if($service->currentFeeVersion && $service->currentFeeVersion->items->isNotEmpty())
                        <div class="space-y-3 text-xs">
                            @foreach($service->currentFeeVersion->items as $item)
                                <div class="p-2.5 bg-slate-50 rounded border border-slate-100">
                                    <div class="flex justify-between font-bold text-slate-900">
                                        <span>{{ $item->name }}</span>
                                        <span class="text-pipra-800">NGN {{ number_format($item->base_amount, 2) }}</span>
                                    </div>
                                    <div class="flex justify-between text-[11px] text-slate-500 mt-1">
                                        <span>Rate: {{ $item->unit_label }}</span>
                                        <span>Beneficiary: {{ $item->collecting_agency }}</span>
                                    </div>
                                </div>
                            @endforeach
                            <p class="text-[10px] text-slate-400 italic pt-1">
                                * Final assessment is calculated dynamically upon technical parameter input (meters, poles, or sites).
                            </p>
                        </div>
                    @else
                        <p class="text-xs text-slate-500">Tariff assessment is determined upon technical review.</p>
                    @endif

                    <div class="pt-4 border-t border-slate-100">
                        <a href="{{ route('apply.start') }}" class="block w-full text-center bg-pipra-800 hover:bg-pipra-900 text-white font-bold py-2.5 px-4 rounded text-xs transition">
                            Apply for this Permit Now
                        </a>
                    </div>
                </div>

                <!-- Support & Assistance -->
                <div class="bg-slate-100 rounded-lg p-5 border border-slate-200 text-xs text-slate-600 space-y-2">
                    <h4 class="font-bold text-slate-800">Need Technical Guidance?</h4>
                    <p>Our regulatory registry officers assist with coordinate validations, route wayleaves, and deficiency rectifications.</p>
                    <p class="font-medium text-slate-800 pt-1">Email: <strong>regulatory@pipra.plateaustate.gov.ng</strong></p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
