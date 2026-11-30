@extends('layouts.portal')

@section('title', 'Select Regulatory Service')
@section('page_title', 'New Application — Select Service')

@section('content')
<div class="max-w-6xl mx-auto space-y-8">

    {{-- Header Banner --}}
    <div class="bg-gradient-to-r from-pipra-900 via-pipra-800 to-pipra-900 rounded-2xl p-6 sm:p-8 text-white shadow-sm border border-pipra-700">
        <div class="max-w-3xl">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-pipra-gold-500/20 text-pipra-gold-300 border border-pipra-gold-500/30 uppercase tracking-wider">
                Official Regulatory Catalogue
            </span>
            <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight mt-2 text-white">
                Apply for an Infrastructure Permit
            </h1>
            <p class="text-sm sm:text-base text-pipra-100 mt-2 leading-relaxed">
                Choose the applicable regulatory service below. All applications are governed by the statutory
                <span class="font-bold text-pipra-gold-400">5-Working-Day SLA Guarantee</span> under the Plateau State Infrastructure Promotion and Regulatory Agency Law 2017.
            </p>
        </div>
    </div>

    {{-- Category Groups --}}
    @foreach($categories as $category)
        <div class="space-y-4">
            <div class="border-b border-slate-200 pb-2">
                <h2 class="text-lg font-bold text-slate-900 flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-pipra-600"></span>
                    {{ $category->name }}
                </h2>
                <p class="text-xs text-slate-500 mt-0.5">{{ $category->description }}</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @forelse($category->services as $service)
                    <div class="bg-white rounded-xl border border-slate-200 shadow-xs hover:border-pipra-500/50 hover:shadow-md transition flex flex-col justify-between p-6">
                        <div>
                            <div class="flex items-center justify-between gap-2 mb-2">
                                <span class="text-xs font-mono font-bold px-2.5 py-1 bg-slate-100 text-slate-700 rounded-md">
                                    {{ $service->code }}
                                </span>
                                <span class="inline-flex items-center gap-1 text-xs font-medium text-emerald-700 bg-emerald-50 px-2.5 py-0.5 rounded-full border border-emerald-200">
                                    ⏱ {{ $service->target_sla_days }} Working Days SLA
                                </span>
                            </div>

                            <h3 class="text-base font-bold text-slate-900 leading-snug">
                                {{ $service->name }}
                            </h3>
                            <p class="text-xs text-slate-600 mt-2 line-clamp-3 leading-relaxed">
                                {{ $service->summary }}
                            </p>

                            {{-- Key Requirements Preview --}}
                            <div class="mt-4 pt-3 border-t border-slate-100">
                                <p class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider mb-1.5">
                                    Required Documents ({{ $service->requirements->count() }}):
                                </p>
                                <ul class="space-y-1">
                                    @foreach($service->requirements->take(3) as $req)
                                        <li class="text-xs text-slate-600 flex items-center gap-2">
                                            <span class="text-pipra-600 text-sm">✓</span>
                                            <span class="truncate">{{ $req->name }}</span>
                                        </li>
                                    @endforeach
                                    @if($service->requirements->count() > 3)
                                        <li class="text-[11px] text-slate-400 pl-4">
                                            + {{ $service->requirements->count() - 3 }} more documents
                                        </li>
                                    @endif
                                </ul>
                            </div>

                            {{-- Indicative Tariff Snippet --}}
                            @if($feeVersion = $service->currentFeeVersion)
                                <div class="mt-4 p-3 bg-slate-50 rounded-lg text-xs text-slate-700 space-y-1">
                                    <p class="font-semibold text-slate-800 text-[11px] uppercase tracking-wider">Approved Tariffs ({{ $feeVersion->version_code }}):</p>
                                    @foreach($feeVersion->feeItems->take(2) as $item)
                                        <div class="flex justify-between items-center text-xs">
                                            <span class="text-slate-600 truncate">{{ $item->name }}</span>
                                            <span class="font-bold text-slate-900 ml-2 whitespace-nowrap">
                                                ₦{{ number_format($item->base_amount, 2) }}
                                            </span>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>

                        <div class="mt-6 pt-4 border-t border-slate-100 flex items-center justify-between">
                            <span class="text-xs text-slate-400">
                                Validity: {{ $service->validity_months }} Months
                            </span>
                            <a href="{{ route('portal.applications.create', $service) }}"
                               class="inline-flex items-center gap-1.5 bg-pipra-800 hover:bg-pipra-700 text-white text-xs font-semibold px-4 py-2 rounded-lg transition shadow-xs">
                                Start Application &rarr;
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="col-span-2 text-center py-6 text-sm text-slate-500 bg-white rounded-xl border border-slate-200">
                        No active regulatory services found in this category.
                    </div>
                @endforelse
            </div>
        </div>
    @endforeach

</div>
@endsection
