@extends('layouts.public')

@section('title', 'Approved Tariffs & Regulatory Fee Schedule — PIPRA Plateau State')
@section('meta_description', 'Official gazetted schedule of regulatory tariffs, linear right-of-way rates, tower erection fees, and collecting agencies in Plateau State.')

@section('main')
<div class="bg-pipra-950 text-white py-12 border-b border-pipra-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <span class="text-xs font-bold text-pipra-gold-400 tracking-widest uppercase">Transparency in Revenue</span>
        <h1 class="text-3xl font-extrabold text-white mt-1">Official Tariffs &amp; Regulatory Fee Schedule</h1>
        <p class="text-sm text-gray-300 mt-2 max-w-3xl leading-relaxed">
            Statutory rates and regulatory charges prescribed by the Plateau State Infrastructure Promotion and Regulatory Agency Board pursuant to PIPRA Law 2017. Transparently listed with effective dates, units, and collecting authorities.
        </p>
    </div>
</div>

<div class="py-12 bg-pipra-sand">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
        <!-- Fee Governance Alert -->
        <div class="bg-amber-50 border-l-4 border-amber-500 p-4 rounded-r-lg text-xs text-amber-900 leading-relaxed shadow-xs">
            <h4 class="font-bold text-sm mb-1">Fee Transparency &amp; Governance Notice</h4>
            <p>
                All tariffs are assessed strictly per official approved schedules. No staff member is permitted to solicit or accept offline payments. All payments must be made to designated government revenue accounts with verified electronic receipts issued through the portal.
            </p>
        </div>

        @foreach($feeVersions as $fv)
            <div class="bg-white rounded-lg border border-slate-200 overflow-hidden shadow-xs">
                <div class="bg-slate-50 px-6 py-4 border-b border-slate-200 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-2">
                    <div>
                        <h2 class="text-base font-bold text-slate-900">{{ $fv->service->name }}</h2>
                        <span class="text-xs text-slate-500">Service Code: <strong>{{ $fv->service->code }}</strong> • Category: {{ $fv->service->category->name }}</span>
                    </div>
                    <div class="text-right text-xs">
                        <span class="inline-block px-2.5 py-0.5 rounded font-mono font-semibold bg-emerald-100 text-emerald-800 border border-emerald-300">
                            {{ $fv->version_code }}
                        </span>
                        <span class="block text-[11px] text-slate-500 mt-1">Effective: {{ $fv->effective_from->format('d M Y') }}</span>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-slate-100 text-slate-700 uppercase tracking-wider font-semibold border-b border-slate-200">
                            <tr>
                                <th class="px-6 py-3">Fee Item Code</th>
                                <th class="px-6 py-3">Description of Regulatory Charge</th>
                                <th class="px-6 py-3">Rate / Basis</th>
                                <th class="px-6 py-3">Amount (NGN)</th>
                                <th class="px-6 py-3">Collecting / Beneficiary Authority</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200">
                            @foreach($fv->items as $item)
                                <tr class="hover:bg-slate-50 transition">
                                    <td class="px-6 py-3.5 font-mono text-slate-600 font-medium">{{ $item->code }}</td>
                                    <td class="px-6 py-3.5 font-semibold text-slate-900">{{ $item->name }}</td>
                                    <td class="px-6 py-3.5 text-slate-600">{{ $item->unit_label }}</td>
                                    <td class="px-6 py-3.5 font-bold text-pipra-900">
                                        NGN {{ number_format($item->base_amount, 2) }}
                                    </td>
                                    <td class="px-6 py-3.5">
                                        <span class="inline-block px-2 py-0.5 rounded text-[11px] font-medium {{ $item->collecting_agency === 'PIPRA' ? 'bg-pipra-100 text-pipra-900' : 'bg-slate-200 text-slate-800' }}">
                                            {{ $item->collecting_agency }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if($fv->notes)
                    <div class="px-6 py-3 bg-slate-50 text-[11px] text-slate-500 border-t border-slate-100">
                        <strong>Authority Reference:</strong> {{ $fv->notes }}
                    </div>
                @endif
            </div>
        @endforeach
    </div>
</div>
@endsection
