@extends('layouts.public')

@section('title', 'Grievance Redress Mechanism (GRM) — PIPRA Plateau State')
@section('meta_description', 'Official grievance redress channel for lodging complaints regarding service turnaround delays, inspection conduct, or fee assessments.')

@section('main')
<div class="bg-pipra-950 text-white py-12 border-b border-pipra-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <span class="text-xs font-bold text-pipra-gold-400 tracking-widest uppercase">Service Accountability</span>
        <h1 class="text-3xl font-extrabold text-white mt-1">Grievance Redress Mechanism (GRM)</h1>
        <p class="text-sm text-gray-300 mt-2 max-w-3xl leading-relaxed">
            In accordance with our Service Level Agreement (SLA) Citizen Charter, applicants and citizens can lodge formal grievances regarding regulatory service delays, officer conduct, or fee disputes for independent investigation and resolution.
        </p>
    </div>
</div>

<div class="py-12 bg-pipra-sand">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-lg border border-slate-200 p-8 shadow-xs">
            @if(session('success'))
                <div class="mb-6 p-4 bg-emerald-50 border-l-4 border-emerald-500 rounded-r text-xs text-emerald-900">
                    <p class="font-bold text-sm">{{ session('success') }}</p>
                </div>
            @endif

            <form method="POST" action="{{ route('grievance.submit') }}" enctype="multipart/form-data" class="space-y-6 text-xs">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <div>
                        <label for="complainant_name" class="block font-semibold text-slate-800 mb-1">Your Full Name *</label>
                        <input type="text" name="complainant_name" id="complainant_name" required value="{{ old('complainant_name') }}" placeholder="Full name of complainant" class="w-full px-3.5 py-2.5 border border-slate-300 rounded-md focus:ring-2 focus:ring-pipra-700 bg-slate-50">
                        @error('complainant_name') <span class="text-red-600 text-[11px]">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label for="email" class="block font-semibold text-slate-800 mb-1">Official Email Address *</label>
                        <input type="email" name="email" id="email" required value="{{ old('email') }}" placeholder="Email for resolution correspondence" class="w-full px-3.5 py-2.5 border border-slate-300 rounded-md focus:ring-2 focus:ring-pipra-700 bg-slate-50">
                        @error('email') <span class="text-red-600 text-[11px]">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label for="phone" class="block font-semibold text-slate-800 mb-1">Contact Telephone</label>
                        <input type="text" name="phone" id="phone" value="{{ old('phone') }}" placeholder="+234 ..." class="w-full px-3.5 py-2.5 border border-slate-300 rounded-md focus:ring-2 focus:ring-pipra-700 bg-slate-50">
                        @error('phone') <span class="text-red-600 text-[11px]">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label for="organisation_name" class="block font-semibold text-slate-800 mb-1">Affected Organisation (if applicable)</label>
                        <input type="text" name="organisation_name" id="organisation_name" value="{{ old('organisation_name') }}" placeholder="Company / Operator name" class="w-full px-3.5 py-2.5 border border-slate-300 rounded-md focus:ring-2 focus:ring-pipra-700 bg-slate-50">
                    </div>

                    <div>
                        <label for="related_application_ref" class="block font-semibold text-slate-800 mb-1">Related Application Reference (Optional)</label>
                        <input type="text" name="related_application_ref" id="related_application_ref" value="{{ old('related_application_ref') }}" placeholder="e.g. PIPRA-APP-2026-0001" class="w-full px-3.5 py-2.5 border border-slate-300 rounded-md focus:ring-2 focus:ring-pipra-700 bg-slate-50 font-mono">
                    </div>

                    <div>
                        <label for="category" class="block font-semibold text-slate-800 mb-1">Grievance Classification *</label>
                        <select name="category" id="category" required class="w-full px-3.5 py-2.5 border border-slate-300 rounded-md focus:ring-2 focus:ring-pipra-700 bg-slate-50">
                            <option value="service_delay" {{ old('category') == 'service_delay' ? 'selected' : '' }}>5-Day SLA Processing Delay</option>
                            <option value="fee_dispute" {{ old('category') == 'fee_dispute' ? 'selected' : '' }}>Fee Assessment / Tariff Dispute</option>
                            <option value="officer_conduct" {{ old('category') == 'officer_conduct' ? 'selected' : '' }}>Inspection / Staff Conduct Issue</option>
                            <option value="right_of_way_encroachment" {{ old('category') == 'right_of_way_encroachment' ? 'selected' : '' }}>Right-of-Way Encroachment / Damage</option>
                            <option value="general" {{ old('category') == 'general' ? 'selected' : '' }}>General Regulatory Complaint</option>
                        </select>
                        @error('category') <span class="text-red-600 text-[11px]">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div>
                    <label for="description" class="block font-semibold text-slate-800 mb-1">Detailed Description of Incident / Grievance *</label>
                    <textarea name="description" id="description" rows="5" required placeholder="Please provide specific facts, dates, officers involved, and the remedy sought..." class="w-full px-3.5 py-2.5 border border-slate-300 rounded-md focus:ring-2 focus:ring-pipra-700 bg-slate-50">{{ old('description') }}</textarea>
                    <span class="text-[11px] text-slate-400">Minimum 20 characters. Treated confidentially by the Grievance Redress Officer.</span>
                    @error('description') <span class="text-red-600 text-[11px] block">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label for="evidence_file" class="block font-semibold text-slate-800 mb-1">Supporting Evidence / Document (Optional)</label>
                    <input type="file" name="evidence_file" id="evidence_file" accept=".pdf,.jpg,.jpeg,.png" class="w-full px-3.5 py-2 border border-slate-300 rounded-md text-xs bg-slate-50 file:mr-4 file:py-1 file:px-3 file:rounded file:border-0 file:text-xs file:font-semibold file:bg-pipra-800 file:text-white hover:file:bg-pipra-700">
                    <span class="text-[11px] text-slate-400">Accepted: PDF, PNG, JPG (Max 5MB)</span>
                    @error('evidence_file') <span class="text-red-600 text-[11px] block">{{ $message }}</span> @enderror
                </div>

                <div class="pt-4 border-t border-slate-100 flex justify-between items-center">
                    <span class="text-slate-400 text-[11px]">All grievances are acknowledged with a tracking ID within 24 hours.</span>
                    <button type="submit" class="bg-pipra-800 hover:bg-pipra-900 text-white font-bold py-3 px-8 rounded-md text-xs shadow-md transition">
                        Submit Formal Grievance &rarr;
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
