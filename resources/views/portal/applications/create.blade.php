@extends('layouts.portal')

@section('title', 'Apply for ' . $service->name)
@section('page_title', 'Application: ' . $service->code)

@section('content')
<div class="max-w-4xl mx-auto space-y-6" x-data="{ currentStep: 1, totalSteps: 3 }">

    {{-- Breadcrumb & Back --}}
    <div class="flex items-center justify-between">
        <a href="{{ route('portal.applications.select_service') }}" class="text-xs text-slate-500 hover:text-pipra-700 flex items-center gap-1 font-medium">
            &larr; Back to Service Catalogue
        </a>
        <span class="text-xs font-mono text-slate-400">
            Organisation: <strong class="text-slate-700">{{ $org->name }}</strong>
        </span>
    </div>

    {{-- Service Overview Header --}}
    <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-xs flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2">
                <span class="text-xs font-mono font-bold px-2.5 py-0.5 bg-pipra-100 text-pipra-800 rounded">
                    {{ $service->code }}
                </span>
                <span class="text-xs text-slate-500">
                    {{ $service->category?->name }}
                </span>
            </div>
            <h1 class="text-xl font-bold text-slate-900 mt-1">
                {{ $service->name }}
            </h1>
            <p class="text-xs text-slate-500 mt-1">
                Statutory Target SLA: <span class="font-semibold text-emerald-700">{{ $service->target_sla_days }} Working Days</span> · Validity: {{ $service->validity_months }} Months
            </p>
        </div>
        <div class="text-right">
            <span class="text-[11px] uppercase tracking-wider text-slate-400 block">Statutory Gate</span>
            <span class="text-xs font-bold text-slate-700 bg-slate-100 px-3 py-1 rounded-full inline-block mt-0.5">
                {{ implode(' → ', array_map('ucfirst', $service->required_gates ?? ['screening', 'approval'])) }}
            </span>
        </div>
    </div>

    {{-- Multi-step Progress Bar --}}
    <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-xs">
        <div class="grid grid-cols-3 gap-2 text-center text-xs">
            <div :class="currentStep >= 1 ? 'text-pipra-700 font-bold border-b-2 border-pipra-600 pb-2' : 'text-slate-400 pb-2'">
                1. Project & Location Details
            </div>
            <div :class="currentStep >= 2 ? 'text-pipra-700 font-bold border-b-2 border-pipra-600 pb-2' : 'text-slate-400 pb-2'">
                2. Technical Specifications
            </div>
            <div :class="currentStep >= 3 ? 'text-pipra-700 font-bold border-b-2 border-pipra-600 pb-2' : 'text-slate-400 pb-2'">
                3. Review & Lodgement
            </div>
        </div>
    </div>

    {{-- Application Form --}}
    <form method="POST" action="{{ route('portal.applications.store', $service) }}" class="space-y-6">
        @csrf

        {{-- STEP 1: Basic Information & Site Location --}}
        <div x-show="currentStep === 1" class="bg-white rounded-xl border border-slate-200 p-6 sm:p-8 shadow-xs space-y-6">
            <div>
                <h2 class="text-base font-bold text-slate-900">Step 1: Project Information & Geographic Location</h2>
                <p class="text-xs text-slate-500 mt-1">Identify the infrastructure project title, Plateau State Local Government Area, and corridor or coordinates.</p>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">
                    Project / Installation Title <span class="text-red-500">*</span>
                </label>
                <input type="text" name="project_title" value="{{ old('project_title') }}" required
                       placeholder="e.g., Jos-Bukuru Metro Fiber Optic Expansion Phase II"
                       class="w-full text-sm border-slate-300 rounded-lg shadow-xs focus:ring-pipra-500 focus:border-pipra-500">
                @error('project_title') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">
                        Plateau Local Government Area (LGA) <span class="text-red-500">*</span>
                    </label>
                    <select name="lga" required class="w-full text-sm border-slate-300 rounded-lg shadow-xs focus:ring-pipra-500 focus:border-pipra-500">
                        <option value="">-- Select LGA --</option>
                        @foreach($lgas as $lga)
                            <option value="{{ $lga }}" {{ old('lga') === $lga ? 'selected' : '' }}>{{ $lga }}</option>
                        @endforeach
                    </select>
                    @error('lga') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">
                        Specific Corridor / Site Address <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="location_address" value="{{ old('location_address') }}" required
                           placeholder="e.g., Old Airport Junction along Yakubu Gowon Way"
                           class="w-full text-sm border-slate-300 rounded-lg shadow-xs focus:ring-pipra-500 focus:border-pipra-500">
                    @error('location_address') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">
                        GPS Latitude (Decimal Degrees)
                    </label>
                    <input type="number" step="any" name="coordinates_lat" value="{{ old('coordinates_lat') }}"
                           placeholder="e.g., 9.8965"
                           class="w-full text-sm border-slate-300 rounded-lg shadow-xs focus:ring-pipra-500 focus:border-pipra-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">
                        GPS Longitude (Decimal Degrees)
                    </label>
                    <input type="number" step="any" name="coordinates_lng" value="{{ old('coordinates_lng') }}"
                           placeholder="e.g., 8.8583"
                           class="w-full text-sm border-slate-300 rounded-lg shadow-xs focus:ring-pipra-500 focus:border-pipra-500">
                </div>
            </div>

            {{-- Service-Specific Quantities --}}
            <div class="pt-4 border-t border-slate-100">
                <h3 class="text-xs font-bold text-slate-800 uppercase tracking-wider mb-3">Scope Dimensions & Quantitative Metrics</h3>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    @if(str_contains($service->code, 'FIB') || str_contains($service->code, 'ROW'))
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">
                            Linear Distance (Metres)
                        </label>
                        <input type="number" step="0.01" name="route_length_meters" value="{{ old('route_length_meters') }}"
                               placeholder="e.g., 2500"
                               class="w-full text-sm border-slate-300 rounded-lg shadow-xs focus:ring-pipra-500 focus:border-pipra-500">
                        <span class="text-[11px] text-slate-500 mt-0.5 block">Used for RoW statutory wayleave computation.</span>
                    </div>
                    @endif

                    @if(str_contains($service->code, 'MAST'))
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">
                            Number of Masts / Towers
                        </label>
                        <input type="number" name="mast_count" value="{{ old('mast_count', 1) }}" min="1"
                               class="w-full text-sm border-slate-300 rounded-lg shadow-xs focus:ring-pipra-500 focus:border-pipra-500">
                        <span class="text-[11px] text-slate-500 mt-0.5 block">Number of distinct tower structures.</span>
                    </div>
                    @endif

                    @if(str_contains($service->code, 'PWR') || str_contains($service->code, 'POLE'))
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">
                            Number of Utility Poles
                        </label>
                        <input type="number" name="pole_count" value="{{ old('pole_count') }}" min="0"
                               class="w-full text-sm border-slate-300 rounded-lg shadow-xs focus:ring-pipra-500 focus:border-pipra-500">
                        <span class="text-[11px] text-slate-500 mt-0.5 block">Concrete or steel distribution poles.</span>
                    </div>
                    @endif
                </div>
            </div>

            <div class="flex justify-end pt-4">
                <button type="button" @click="currentStep = 2"
                        class="bg-pipra-800 hover:bg-pipra-700 text-white text-xs font-semibold px-5 py-2.5 rounded-lg transition shadow-xs">
                    Next: Technical Specifications &rarr;
                </button>
            </div>
        </div>

        {{-- STEP 2: Technical Specifications (Dynamic Form Schema) --}}
        <div x-show="currentStep === 2" class="bg-white rounded-xl border border-slate-200 p-6 sm:p-8 shadow-xs space-y-6" style="display: none;">
            <div>
                <h2 class="text-base font-bold text-slate-900">Step 2: Technical Specifications & Methodology</h2>
                <p class="text-xs text-slate-500 mt-1">Provide technical dimensions, safety measures, and engineering protocols tailored to {{ $service->name }}.</p>
            </div>

            @if(!empty($schema['steps']))
                @foreach($schema['steps'] as $sIndex => $schemaStep)
                    <div class="p-4 bg-slate-50 rounded-xl border border-slate-200 space-y-4">
                        <h3 class="text-xs font-bold text-slate-800 uppercase tracking-wider pb-2 border-b border-slate-200">
                            {{ $schemaStep['title'] ?? 'Section ' . ($sIndex + 1) }}
                        </h3>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            @foreach($schemaStep['fields'] ?? [] as $field)
                                <div class="{{ in_array($field['type'] ?? '', ['textarea', 'checkbox']) ? 'md:col-span-2' : '' }}">
                                    <label class="block text-xs font-semibold text-slate-700 mb-1">
                                        {{ $field['label'] }}
                                        @if(!empty($field['required'])) <span class="text-red-500">*</span> @endif
                                    </label>

                                    @if($field['type'] === 'textarea')
                                        <textarea name="form_data[{{ $field['name'] }}]" rows="3"
                                                  class="w-full text-sm border-slate-300 rounded-lg shadow-xs focus:ring-pipra-500 focus:border-pipra-500"
                                                  placeholder="{{ $field['placeholder'] ?? '' }}">{{ old("form_data.{$field['name']}", $field['default'] ?? '') }}</textarea>
                                    @elseif($field['type'] === 'select')
                                        <select name="form_data[{{ $field['name'] }}]"
                                                class="w-full text-sm border-slate-300 rounded-lg shadow-xs focus:ring-pipra-500 focus:border-pipra-500">
                                            <option value="">-- Select option --</option>
                                            @foreach($field['options'] ?? [] as $opt)
                                                <option value="{{ $opt }}" {{ old("form_data.{$field['name']}") === $opt ? 'selected' : '' }}>{{ $opt }}</option>
                                            @endforeach
                                        </select>
                                    @elseif($field['type'] === 'checkbox')
                                        <label class="flex items-start gap-2.5 cursor-pointer mt-1">
                                            <input type="checkbox" name="form_data[{{ $field['name'] }}]" value="1"
                                                   {{ old("form_data.{$field['name']}") ? 'checked' : '' }}
                                                   class="rounded border-slate-300 text-pipra-600 focus:ring-pipra-500 mt-0.5">
                                            <span class="text-xs text-slate-700">{{ $field['text'] ?? $field['label'] }}</span>
                                        </label>
                                    @else
                                        <input type="{{ $field['type'] ?? 'text' }}" name="form_data[{{ $field['name'] }}]"
                                               value="{{ old("form_data.{$field['name']}", $field['default'] ?? '') }}"
                                               class="w-full text-sm border-slate-300 rounded-lg shadow-xs focus:ring-pipra-500 focus:border-pipra-500">
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            @else
                <div class="p-4 bg-slate-50 rounded-lg text-xs text-slate-500">
                    Standard technical specifications will be verified during statutory screening and on-site inspection.
                </div>
            @endif

            <div class="flex justify-between pt-4">
                <button type="button" @click="currentStep = 1"
                        class="text-slate-600 hover:text-slate-900 text-xs font-semibold px-4 py-2 rounded-lg border border-slate-300 transition">
                    &larr; Previous Step
                </button>
                <button type="button" @click="currentStep = 3"
                        class="bg-pipra-800 hover:bg-pipra-700 text-white text-xs font-semibold px-5 py-2.5 rounded-lg transition shadow-xs">
                    Next: Review & Documents &rarr;
                </button>
            </div>
        </div>

        {{-- STEP 3: Review, Documents & Declarations --}}
        <div x-show="currentStep === 3" class="bg-white rounded-xl border border-slate-200 p-6 sm:p-8 shadow-xs space-y-6" style="display: none;">
            <div>
                <h2 class="text-base font-bold text-slate-900">Step 3: Document Checklist & Statutory Declaration</h2>
                <p class="text-xs text-slate-500 mt-1">Review the checklist of required documents and complete the legal declaration before lodging the application.</p>
            </div>

            {{-- Document Checklist Information --}}
            <div class="p-4 bg-slate-50 rounded-xl border border-slate-200 space-y-3">
                <h3 class="text-xs font-bold text-slate-800 uppercase tracking-wider">Required Supporting Documents Checklist</h3>
                <p class="text-xs text-slate-600 leading-relaxed">
                    Once saved or submitted, you can upload electronic copies (PDF, CAD/DWG, high-res PNG/JPG) for each requirement on the Application Documents Vault.
                </p>
                <div class="divide-y divide-slate-200">
                    @foreach($service->requirements as $req)
                        <div class="py-2.5 flex items-center justify-between text-xs">
                            <div class="flex items-center gap-2">
                                <span class="w-1.5 h-1.5 rounded-full {{ $req->is_mandatory ? 'bg-red-500' : 'bg-slate-400' }}"></span>
                                <span class="font-medium text-slate-800">{{ $req->name }}</span>
                            </div>
                            <span class="text-[11px] font-mono px-2 py-0.5 rounded {{ $req->is_mandatory ? 'bg-red-50 text-red-700 border border-red-200' : 'bg-slate-100 text-slate-600' }}">
                                {{ $req->is_mandatory ? 'Mandatory' : 'Optional' }}
                            </span>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Statutory Declarations --}}
            <div class="p-4 bg-amber-50 rounded-xl border border-amber-200 text-xs text-amber-900 space-y-3">
                <h3 class="font-bold text-amber-950 uppercase tracking-wider text-[11px]">Statutory Applicant Declaration</h3>
                <p class="leading-relaxed">
                    By submitting this application, I confirm on behalf of <strong class="text-amber-950">{{ $org->name }}</strong> that:
                </p>
                <ul class="list-disc list-inside space-y-1 text-amber-800 pl-1">
                    <li>All submitted specifications, measurements, and alignments are true, accurate, and comply with Plateau State infrastructure standards.</li>
                    <li>The applicant commits to comply with all safety regulations, public convenience mandates, and road pavement reinstatement guarantees within the statutory 48-hour timeline.</li>
                    <li>Any misleading information or unauthorized deviation from approved coordinates shall constitute grounds for immediate revocation and enforcement sanctions under PIPRA Law 2017.</li>
                </ul>
            </div>

            <div class="flex flex-col sm:flex-row items-center justify-between gap-4 pt-4 border-t border-slate-100">
                <button type="button" @click="currentStep = 2"
                        class="w-full sm:w-auto text-slate-600 hover:text-slate-900 text-xs font-semibold px-4 py-2.5 rounded-lg border border-slate-300 transition">
                    &larr; Back to Specifications
                </button>

                <div class="flex items-center gap-3 w-full sm:w-auto">
                    <button type="submit" name="action" value="draft"
                            class="w-full sm:w-auto bg-slate-100 hover:bg-slate-200 text-slate-800 text-xs font-semibold px-5 py-2.5 rounded-lg border border-slate-300 transition">
                        💾 Save as Draft
                    </button>
                    <button type="submit" name="action" value="submit"
                            class="w-full sm:w-auto bg-pipra-800 hover:bg-pipra-700 text-white text-xs font-semibold px-6 py-2.5 rounded-lg transition shadow-xs">
                        🚀 Submit Application
                    </button>
                </div>
            </div>
        </div>

    </form>
</div>
@endsection
