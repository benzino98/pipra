@extends('layouts.staff')

@section('title', 'Initiate PPP Project')
@section('page_title', 'Initiate New PPP Infrastructure Project')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    {{-- Breadcrumb & Header --}}
    <div class="flex items-center justify-between">
        <a href="{{ route('staff.ppp.projects.index') }}" class="text-xs text-slate-500 hover:text-slate-800 flex items-center gap-1 font-medium">
            ← Back to PPP Pipeline Directory
        </a>
        <span class="text-xs font-mono text-slate-400">14-Stage Statutory Standard Framework</span>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="p-6 bg-slate-900 text-white">
            <h1 class="text-lg font-bold">New PPP Project Master Initiation</h1>
            <p class="text-xs text-slate-300 mt-1">
                Register an infrastructure asset into the statutory pipeline for structured lifecycle governance and public disclosure.
            </p>
        </div>

        <form method="POST" action="{{ route('staff.ppp.projects.store') }}" class="p-6 sm:p-8 space-y-6">
            @csrf

            @if($errors->any())
                <div class="p-4 bg-red-50 border-l-4 border-red-500 rounded-r-lg text-xs text-red-700 space-y-1">
                    <p class="font-bold">Please correct the highlighted issues:</p>
                    <ul class="list-disc pl-4 space-y-0.5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Basic Identifiers --}}
            <div class="space-y-4">
                <h2 class="text-xs font-bold uppercase tracking-wider text-pipra-900 border-b pb-2">
                    1. Project Identification & Institutional Sponsorship
                </h2>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Project Official Title *</label>
                    <input type="text" name="title" value="{{ old('title') }}" required
                           placeholder="e.g. Greater Jos BRT Rapid Transit System & Terminals"
                           class="w-full text-xs border-slate-300 rounded-lg shadow-xs focus:ring-pipra-500 focus:border-pipra-500">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Priority Sector *</label>
                        <select name="sector" required class="w-full text-xs border-slate-300 rounded-lg shadow-xs focus:ring-pipra-500 focus:border-pipra-500">
                            <option value="">Select Sector</option>
                            @foreach([
                                'Transportation, Roads & Logistics',
                                'Power & Renewable Energy',
                                'Agriculture, Processing & Agro-allied',
                                'Solid Minerals, Mining & Metallurgy',
                                'Water Resources & Sanitation',
                                'Tourism, Hospitality & Creative Industries',
                                'Information & Communication Technology',
                                'Urban Infrastructure & Housing'
                            ] as $sector)
                                <option value="{{ $sector }}" {{ old('sector') === $sector ? 'selected' : '' }}>{{ $sector }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Subsector / Asset Category</label>
                        <input type="text" name="subsector" value="{{ old('subsector') }}"
                               placeholder="e.g. Mass Transit, Solar Mini-grid, Bulk Cold Storage"
                               class="w-full text-xs border-slate-300 rounded-lg shadow-xs focus:ring-pipra-500 focus:border-pipra-500">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Sponsoring MDA / Institution *</label>
                        <input type="text" name="sponsoring_mda" value="{{ old('sponsoring_mda') }}" required
                               placeholder="e.g. Plateau State Ministry of Transport"
                               class="w-full text-xs border-slate-300 rounded-lg shadow-xs focus:ring-pipra-500 focus:border-pipra-500">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Local Government Area (LGA) *</label>
                        <select name="lga" required class="w-full text-xs border-slate-300 rounded-lg shadow-xs focus:ring-pipra-500 focus:border-pipra-500">
                            <option value="">Select LGA</option>
                            @foreach([
                                'Barkin Ladi', 'Bassa', 'Bokkos', 'Jos East', 'Jos North', 'Jos South',
                                'Kanam', 'Kanke', 'Langtang North', 'Langtang South', 'Mangu', 'Mikang',
                                'Pankshin', "Quan'an Pan", 'Riyom', 'Shendam', 'Wase', 'State-wide (Multi-LGA)'
                            ] as $lga)
                                <option value="{{ $lga }}" {{ old('lga') === $lga ? 'selected' : '' }}>{{ $lga }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Location Details / Corridor</label>
                    <input type="text" name="location_description" value="{{ old('location_description') }}"
                           placeholder="e.g. Mararaban Jama'a to British America Junction Corridor, Jos Metro"
                           class="w-full text-xs border-slate-300 rounded-lg shadow-xs focus:ring-pipra-500 focus:border-pipra-500">
                </div>
            </div>

            {{-- Lifecycle & Governance --}}
            <div class="space-y-4 pt-4 border-t">
                <h2 class="text-xs font-bold uppercase tracking-wider text-pipra-900 border-b pb-2">
                    2. Lifecycle Stage & Procurement Status
                </h2>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Starting Lifecycle Stage (1-14) *</label>
                        <select name="current_stage" required class="w-full text-xs border-slate-300 rounded-lg shadow-xs focus:ring-pipra-500 focus:border-pipra-500">
                            @foreach($stages as $num => $stageName)
                                <option value="{{ $num }}" {{ old('current_stage', 1) == $num ? 'selected' : '' }}>
                                    Stage {{ $num }}: {{ $stageName }}
                                </option>
                            @endforeach
                        </select>
                        <p class="text-[11px] text-slate-500 mt-1">Select the verified statutory entry point for this infrastructure scheme.</p>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Project Status *</label>
                        <select name="status" required class="w-full text-xs border-slate-300 rounded-lg shadow-xs focus:ring-pipra-500 focus:border-pipra-500">
                            <option value="in_development" {{ old('status') === 'in_development' ? 'selected' : '' }}>In Development (Project Prep / Feasibility)</option>
                            <option value="procurement" {{ old('status') === 'procurement' ? 'selected' : '' }}>Procurement (RFQ / RFP Active)</option>
                            <option value="awarded" {{ old('status') === 'awarded' ? 'selected' : '' }}>Awarded (Commercial / Financial Close)</option>
                            <option value="under_construction" {{ old('status') === 'under_construction' ? 'selected' : '' }}>Under Construction</option>
                            <option value="operational" {{ old('status') === 'operational' ? 'selected' : '' }}>Operational (Concession Live)</option>
                            <option value="closed" {{ old('status') === 'closed' ? 'selected' : '' }}>Closed / Transferred to State</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Estimated Capital Value</label>
                        <input type="number" step="0.01" name="estimated_capital_value" value="{{ old('estimated_capital_value') }}"
                               placeholder="e.g. 15000000000"
                               class="w-full text-xs border-slate-300 rounded-lg shadow-xs focus:ring-pipra-500 focus:border-pipra-500">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Currency *</label>
                        <select name="currency" required class="w-full text-xs border-slate-300 rounded-lg shadow-xs focus:ring-pipra-500 focus:border-pipra-500">
                            <option value="NGN" {{ old('currency', 'NGN') === 'NGN' ? 'selected' : '' }}>NGN (Nigerian Naira)</option>
                            <option value="USD" {{ old('currency') === 'USD' ? 'selected' : '' }}>USD (United States Dollar)</option>
                            <option value="EUR" {{ old('currency') === 'EUR' ? 'selected' : '' }}>EUR (Euro)</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">PPP Delivery Model</label>
                        <input type="text" name="ppp_model" value="{{ old('ppp_model') }}"
                               placeholder="e.g. DBFOM, Concession, BOT"
                               class="w-full text-xs border-slate-300 rounded-lg shadow-xs focus:ring-pipra-500 focus:border-pipra-500">
                    </div>
                </div>
            </div>

            {{-- Narrative & Descriptions --}}
            <div class="space-y-4 pt-4 border-t">
                <h2 class="text-xs font-bold uppercase tracking-wider text-pipra-900 border-b pb-2">
                    3. Project Description & Public Rationale
                </h2>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Executive Summary / Scope Description *</label>
                    <textarea name="description" rows="4" required
                              placeholder="Comprehensive description of the asset, scope of private partner participation, and project objectives..."
                              class="w-full text-xs border-slate-300 rounded-lg shadow-xs focus:ring-pipra-500 focus:border-pipra-500">{{ old('description') }}</textarea>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Public & Socio-Economic Rationale</label>
                    <textarea name="public_rationale" rows="3"
                              placeholder="Why this project serves the public interest, economic multiplier, and state policy objectives..."
                              class="w-full text-xs border-slate-300 rounded-lg shadow-xs focus:ring-pipra-500 focus:border-pipra-500">{{ old('public_rationale') }}</textarea>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Asset Description / Technical Specifications</label>
                        <textarea name="asset_description" rows="3"
                                  placeholder="Physical specifications, capacity, corridors, land requirements..."
                                  class="w-full text-xs border-slate-300 rounded-lg shadow-xs focus:ring-pipra-500 focus:border-pipra-500">{{ old('asset_description') }}</textarea>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Expected Socio-Economic Outcomes</label>
                        <textarea name="expected_outcomes" rows="3"
                                  placeholder="Direct/indirect jobs, revenue generation, carbon footprint reduction..."
                                  class="w-full text-xs border-slate-300 rounded-lg shadow-xs focus:ring-pipra-500 focus:border-pipra-500">{{ old('expected_outcomes') }}</textarea>
                    </div>
                </div>
            </div>

            {{-- Publishing & Investor Flags --}}
            <div class="space-y-3 pt-4 border-t">
                <h2 class="text-xs font-bold uppercase tracking-wider text-pipra-900 border-b pb-2">
                    4. Public Directory Visibility & Investor EOI Status
                </h2>

                <div class="flex items-center gap-3">
                    <input type="checkbox" name="is_open_for_investment" id="is_open_for_investment" value="1"
                           {{ old('is_open_for_investment', true) ? 'checked' : '' }}
                           class="rounded text-pipra-800 focus:ring-pipra-500 h-4 w-4">
                    <label for="is_open_for_investment" class="text-xs font-semibold text-slate-700">
                        Open for Investor Expressions of Interest (EOI / Enquiries)
                    </label>
                </div>

                <div class="flex items-center gap-3">
                    <input type="checkbox" name="is_featured" id="is_featured" value="1"
                           {{ old('is_featured') ? 'checked' : '' }}
                           class="rounded text-pipra-800 focus:ring-pipra-500 h-4 w-4">
                    <label for="is_featured" class="text-xs font-semibold text-slate-700">
                        Feature prominently on Public Portal Homepage & Investor Showcase
                    </label>
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 pt-6 border-t">
                <a href="{{ route('staff.ppp.projects.index') }}" class="px-4 py-2 border border-slate-300 text-xs font-bold rounded-lg text-slate-600 hover:bg-slate-50">
                    Cancel
                </a>
                <button type="submit" class="px-6 py-2 bg-pipra-800 hover:bg-pipra-700 text-white text-xs font-bold rounded-lg shadow-sm">
                    Initiate Project Master Record
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
