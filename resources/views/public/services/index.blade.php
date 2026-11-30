@extends('layouts.public')

@section('title', 'Regulatory Services & Permit Catalogue — PIPRA Plateau State')
@section('meta_description', 'Official regulatory service catalogue for telecommunications, power distribution, and civil infrastructure right-of-way permissions in Plateau State.')

@section('main')
<div class="bg-pipra-950 text-white py-12 border-b border-pipra-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <span class="text-xs font-bold text-pipra-gold-400 tracking-widest uppercase">Service Standards &amp; Permits</span>
        <h1 class="text-3xl font-extrabold text-white mt-1">Regulatory Services &amp; Infrastructure Permits</h1>
        <p class="text-sm text-gray-300 mt-2 max-w-3xl leading-relaxed">
            Statutory permissions issued pursuant to the Plateau State Infrastructure Promotion and Regulatory Agency Law 2017. Transparent requirements, approved tariffs, and a 5-working-day SLA guarantee for complete applications.
        </p>
    </div>
</div>

<div class="py-12 bg-pipra-sand">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
        @foreach($categories as $category)
            <div>
                <div class="border-b border-slate-300 pb-3 mb-6">
                    <h2 class="text-xl font-bold text-slate-900">{{ $category->name }}</h2>
                    <p class="text-xs text-slate-600 mt-0.5">{{ $category->description }}</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($category->services as $service)
                        <div class="bg-white rounded-lg border border-slate-200 p-6 flex flex-col justify-between hover:shadow-md transition">
                            <div>
                                <div class="flex justify-between items-start mb-2">
                                    <span class="text-[11px] font-mono font-semibold px-2 py-0.5 rounded bg-pipra-50 text-pipra-800 border border-pipra-200">{{ $service->code }}</span>
                                    <span class="text-xs font-bold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded">SLA: {{ $service->target_sla_days }} Days</span>
                                </div>
                                <h3 class="text-base font-bold text-slate-900 mb-2 leading-snug">
                                    <a href="{{ route('services.show', $service->slug) }}" class="hover:text-pipra-800 transition">
                                        {{ $service->name }}
                                    </a>
                                </h3>
                                <p class="text-xs text-slate-600 line-clamp-3 mb-4 leading-relaxed">{{ $service->summary }}</p>

                                <div class="bg-slate-50 p-3 rounded text-xs space-y-1 border border-slate-100 mb-4">
                                    <div class="flex justify-between">
                                        <span class="text-slate-500">Legal Authority:</span>
                                        <span class="font-medium text-slate-800 truncate max-w-[170px]">{{ $service->legal_basis ?? 'PIPRA Law 2017' }}</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-slate-500">Permit Validity:</span>
                                        <span class="font-medium text-slate-800">{{ $service->validity_months }} Months</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-slate-500">Mandatory Gates:</span>
                                        <span class="font-medium text-pipra-800">{{ count($service->required_gates ?? []) }} Workflow Gates</span>
                                    </div>
                                </div>
                            </div>

                            <div class="pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                                <a href="{{ route('services.show', $service->slug) }}" class="font-bold text-pipra-800 hover:text-pipra-900">
                                    View Requirements &rarr;
                                </a>
                                <a href="{{ route('apply.start') }}" class="font-semibold text-white bg-pipra-800 hover:bg-pipra-900 px-3 py-1.5 rounded transition">
                                    Apply Online
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach

        <!-- Public Fee Schedule Banner -->
        <div class="bg-pipra-900 text-white rounded-lg p-8 flex flex-col md:flex-row justify-between items-center gap-6">
            <div class="space-y-1 max-w-2xl">
                <h3 class="text-lg font-bold text-pipra-gold-400">Approved Tariffs &amp; Regulatory Fees Schedule</h3>
                <p class="text-xs text-gray-300 leading-relaxed">
                    View official gazetted rates for right-of-way wayleaves, tower site verifications, duct leases, and annual recertification audits.
                </p>
            </div>
            <a href="{{ route('fees.index') }}" class="shrink-0 bg-white hover:bg-slate-100 text-pipra-950 font-bold px-6 py-3 rounded text-xs transition">
                View Full Fee Schedule &rarr;
            </a>
        </div>
    </div>
</div>
@endsection
