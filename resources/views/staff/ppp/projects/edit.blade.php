@extends('layouts.staff')

@section('title', 'Edit ' . $project->project_code)
@section('page_title', 'Edit PPP Project Master Record')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    {{-- Breadcrumb & Header --}}
    <div class="flex items-center justify-between">
        <a href="{{ route('staff.ppp.projects.show', $project) }}" class="text-xs text-slate-500 hover:text-slate-800 flex items-center gap-1 font-medium">
            ← Back to Project Details ({{ $project->project_code }})
        </a>
        <span class="text-xs font-mono text-slate-400">Master Record Modification</span>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="p-6 bg-slate-900 text-white flex items-center justify-between">
            <div>
                <h1 class="text-lg font-bold">Edit PPP Project Master: {{ $project->project_code }}</h1>
                <p class="text-xs text-slate-300 mt-0.5">
                    {{ $project->title }}
                </p>
            </div>
            <span class="text-xs px-2.5 py-1 bg-pipra-800 text-white rounded font-mono font-bold">
                Stage {{ $project->current_stage }} / 14
            </span>
        </div>

        <form method="POST" action="{{ route('staff.ppp.projects.update', $project) }}" class="p-6 sm:p-8 space-y-6">
            @csrf
            @method('PUT')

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

            {{-- 1. Project Identification --}}
            <div class="space-y-4">
                <h2 class="text-xs font-bold uppercase tracking-wider text-pipra-900 border-b pb-2">
                    1. Project Identification & Institutional Sponsorship
                </h2>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Project Official Title *</label>
                    <input type="text" name="title" value="{{ old('title', $project->title) }}" required
                           class="w-full text-xs border-slate-300 rounded-lg shadow-xs focus:ring-pipra-500 focus:border-pipra-500">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Priority Sector *</label>
                        <select name="sector" required class="w-full text-xs border-slate-300 rounded-lg shadow-xs focus:ring-pipra-500 focus:border-pipra-500">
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
                                <option value="{{ $sector }}" {{ old('sector', $project->sector) === $sector ? 'selected' : '' }}>{{ $sector }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Subsector / Asset Category</label>
                        <input type="text" name="subsector" value="{{ old('subsector', $project->subsector) }}"
                               class="w-full text-xs border-slate-300 rounded-lg shadow-xs focus:ring-pipra-500 focus:border-pipra-500">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Sponsoring MDA / Institution *</label>
                        <input type="text" name="sponsoring_mda" value="{{ old('sponsoring_mda', $project->sponsoring_mda) }}" required
                               class="w-full text-xs border-slate-300 rounded-lg shadow-xs focus:ring-pipra-500 focus:border-pipra-500">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Local Government Area (LGA) *</label>
                        <select name="lga" required class="w-full text-xs border-slate-300 rounded-lg shadow-xs focus:ring-pipra-500 focus:border-pipra-500">
                            @foreach([
                                'Barkin Ladi', 'Bassa', 'Bokkos', 'Jos East', 'Jos North', 'Jos South',
                                'Kanam', 'Kanke', 'Langtang North', 'Langtang South', 'Mangu', 'Mikang',
                                'Pankshin', "Quan'an Pan", 'Riyom', 'Shendam', 'Wase', 'State-wide (Multi-LGA)'
                            ] as $lga)
                                <option value="{{ $lga }}" {{ old('lga', $project->lga) === $lga ? 'selected' : '' }}>{{ $lga }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Location Details / Corridor</label>
                    <input type="text" name="location_description" value="{{ old('location_description', $project->location_description) }}"
                           class="w-full text-xs border-slate-300 rounded-lg shadow-xs focus:ring-pipra-500 focus:border-pipra-500">
                </div>
            </div>

            {{-- 2. Lifecycle Stage & Status --}}
            <div class="space-y-4 pt-4 border-t">
                <h2 class="text-xs font-bold uppercase tracking-wider text-pipra-900 border-b pb-2">
                    2. Lifecycle Stage Progression & Procurement Status
                </h2>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Current Lifecycle Stage (1-14) *</label>
                        <select name="current_stage" required class="w-full text-xs border-slate-300 rounded-lg shadow-xs focus:ring-pipra-500 focus:border-pipra-500">
                            @foreach($stages as $num => $stageName)
                                <option value="{{ $num }}" {{ old('current_stage', $project->current_stage) == $num ? 'selected' : '' }}>
                                    Stage {{ $num }}: {{ $stageName }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Project Status *</label>
                        <select name="status" required class="w-full text-xs border-slate-300 rounded-lg shadow-xs focus:ring-pipra-500 focus:border-pipra-500">
                            <option value="in_development" {{ old('status', $project->status) === 'in_development' ? 'selected' : '' }}>In Development (Project Prep / Feasibility)</option>
                            <option value="procurement" {{ old('status', $project->status) === 'procurement' ? 'selected' : '' }}>Procurement (RFQ / RFP Active)</option>
                            <option value="awarded" {{ old('status', $project->status) === 'awarded' ? 'selected' : '' }}>Awarded (Commercial / Financial Close)</option>
                            <option value="under_construction" {{ old('status', $project->status) === 'under_construction' ? 'selected' : '' }}>Under Construction</option>
                            <option value="operational" {{ old('status', $project->status) === 'operational' ? 'selected' : '' }}>Operational (Concession Live)</option>
                            <option value="closed" {{ old('status', $project->status) === 'closed' ? 'selected' : '' }}>Closed / Transferred to State</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Estimated Capital Value</label>
                        <input type="number" step="0.01" name="estimated_capital_value" value="{{ old('estimated_capital_value', $project->estimated_capital_value) }}"
                               class="w-full text-xs border-slate-300 rounded-lg shadow-xs focus:ring-pipra-500 focus:border-pipra-500">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Currency *</label>
                        <select name="currency" required class="w-full text-xs border-slate-300 rounded-lg shadow-xs focus:ring-pipra-500 focus:border-pipra-500">
                            <option value="NGN" {{ old('currency', $project->currency) === 'NGN' ? 'selected' : '' }}>NGN (Nigerian Naira)</option>
                            <option value="USD" {{ old('currency', $project->currency) === 'USD' ? 'selected' : '' }}>USD (United States Dollar)</option>
                            <option value="EUR" {{ old('currency', $project->currency) === 'EUR' ? 'selected' : '' }}>EUR (Euro)</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">PPP Delivery Model</label>
                        <input type="text" name="ppp_model" value="{{ old('ppp_model', $project->ppp_model) }}"
                               class="w-full text-xs border-slate-300 rounded-lg shadow-xs focus:ring-pipra-500 focus:border-pipra-500">
                    </div>
                </div>
            </div>

            {{-- 3. Narrative & Descriptions --}}
            <div class="space-y-4 pt-4 border-t">
                <h2 class="text-xs font-bold uppercase tracking-wider text-pipra-900 border-b pb-2">
                    3. Project Description & Public Rationale
                </h2>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Executive Summary / Scope Description *</label>
                    <textarea name="description" rows="4" required
                              class="w-full text-xs border-slate-300 rounded-lg shadow-xs focus:ring-pipra-500 focus:border-pipra-500">{{ old('description', $project->description) }}</textarea>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Public & Socio-Economic Rationale</label>
                    <textarea name="public_rationale" rows="3"
                              class="w-full text-xs border-slate-300 rounded-lg shadow-xs focus:ring-pipra-500 focus:border-pipra-500">{{ old('public_rationale', $project->public_rationale) }}</textarea>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Asset Description / Technical Specifications</label>
                        <textarea name="asset_description" rows="3"
                                  class="w-full text-xs border-slate-300 rounded-lg shadow-xs focus:ring-pipra-500 focus:border-pipra-500">{{ old('asset_description', $project->asset_description) }}</textarea>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Expected Socio-Economic Outcomes</label>
                        <textarea name="expected_outcomes" rows="3"
                                  class="w-full text-xs border-slate-300 rounded-lg shadow-xs focus:ring-pipra-500 focus:border-pipra-500">{{ old('expected_outcomes', $project->expected_outcomes) }}</textarea>
                    </div>
                </div>
            </div>

            {{-- 4. Visibility & Settings --}}
            <div class="space-y-3 pt-4 border-t">
                <h2 class="text-xs font-bold uppercase tracking-wider text-pipra-900 border-b pb-2">
                    4. Public Visibility & Investment Settings
                </h2>

                <div class="flex items-center gap-3">
                    <input type="checkbox" name="is_open_for_investment" id="is_open_for_investment" value="1"
                           {{ old('is_open_for_investment', $project->is_open_for_investment) ? 'checked' : '' }}
                           class="rounded text-pipra-800 focus:ring-pipra-500 h-4 w-4">
                    <label for="is_open_for_investment" class="text-xs font-semibold text-slate-700">
                        Open for Investor Expressions of Interest (EOI / Enquiries)
                    </label>
                </div>

                <div class="flex items-center gap-3">
                    <input type="checkbox" name="is_featured" id="is_featured" value="1"
                           {{ old('is_featured', $project->is_featured) ? 'checked' : '' }}
                           class="rounded text-pipra-800 focus:ring-pipra-500 h-4 w-4">
                    <label for="is_featured" class="text-xs font-semibold text-slate-700">
                        Feature prominently on Public Portal Homepage & Investor Showcase
                    </label>
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 pt-6 border-t">
                <a href="{{ route('staff.ppp.projects.show', $project) }}" class="px-4 py-2 border border-slate-300 text-xs font-bold rounded-lg text-slate-600 hover:bg-slate-50">
                    Cancel
                </a>
                <button type="submit" class="px-6 py-2 bg-pipra-800 hover:bg-pipra-700 text-white text-xs font-bold rounded-lg shadow-sm">
                    Save Changes
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
