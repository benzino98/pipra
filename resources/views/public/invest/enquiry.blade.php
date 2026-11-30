@extends('layouts.public')

@section('title', 'Submit Investor Enquiry / Expression of Interest — PIPRA')
@section('meta_description', 'Engage directly with the Plateau State One-Stop Investment Centre for project information, concessions, and investment facilitation.')

@section('main')
<div class="bg-pipra-950 text-white py-12 border-b border-pipra-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <span class="text-xs font-bold text-pipra-gold-400 tracking-widest uppercase">Investor Facilitation</span>
        <h1 class="text-3xl font-extrabold text-white mt-1">Submit Investor Enquiry / Expression of Interest (EOI)</h1>
        <p class="text-sm text-gray-300 mt-2 max-w-3xl leading-relaxed">
            Connect directly with PIPRA's One-Stop Investment Centre. Inquiries are routed immediately to sector specialists who provide data intelligence, regulatory guidance, and transaction timelines.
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

            @if($selectedProject)
                <div class="mb-6 p-4 bg-pipra-50 rounded-lg border border-pipra-200 flex justify-between items-center text-xs">
                    <div>
                        <span class="text-slate-500">Expressing Interest against Project:</span>
                        <h4 class="text-sm font-bold text-pipra-900">{{ $selectedProject->title }} ({{ $selectedProject->project_code }})</h4>
                    </div>
                    <span class="px-2 py-1 rounded bg-amber-100 text-amber-900 font-bold">Active EOI Window</span>
                </div>
            @endif

            <form method="POST" action="{{ route('invest.enquiry.submit') }}" class="space-y-6 text-xs">
                @csrf
                @if($selectedProject)
                    <input type="hidden" name="ppp_project_id" value="{{ $selectedProject->id }}">
                @endif

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <div>
                        <label for="organisation_name" class="block font-semibold text-slate-800 mb-1">Corporate / Institution Name *</label>
                        <input type="text" name="organisation_name" id="organisation_name" required value="{{ old('organisation_name') }}" placeholder="e.g. Apex Infrastructure Capital Ltd" class="w-full px-3.5 py-2.5 border border-slate-300 rounded-md focus:ring-2 focus:ring-pipra-700 bg-slate-50">
                        @error('organisation_name') <span class="text-red-600 text-[11px]">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label for="contact_person" class="block font-semibold text-slate-800 mb-1">Contact Person Name &amp; Title *</label>
                        <input type="text" name="contact_person" id="contact_person" required value="{{ old('contact_person') }}" placeholder="e.g. Sarah Bello, Managing Partner" class="w-full px-3.5 py-2.5 border border-slate-300 rounded-md focus:ring-2 focus:ring-pipra-700 bg-slate-50">
                        @error('contact_person') <span class="text-red-600 text-[11px]">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label for="email" class="block font-semibold text-slate-800 mb-1">Official Business Email Address *</label>
                        <input type="email" name="email" id="email" required value="{{ old('email') }}" placeholder="contact@corporate.com" class="w-full px-3.5 py-2.5 border border-slate-300 rounded-md focus:ring-2 focus:ring-pipra-700 bg-slate-50">
                        @error('email') <span class="text-red-600 text-[11px]">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label for="phone" class="block font-semibold text-slate-800 mb-1">Telephone Number</label>
                        <input type="text" name="phone" id="phone" value="{{ old('phone') }}" placeholder="+234 ..." class="w-full px-3.5 py-2.5 border border-slate-300 rounded-md focus:ring-2 focus:ring-pipra-700 bg-slate-50">
                        @error('phone') <span class="text-red-600 text-[11px]">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label for="country" class="block font-semibold text-slate-800 mb-1">Country of Headquarters *</label>
                        <input type="text" name="country" id="country" required value="{{ old('country', 'Nigeria') }}" class="w-full px-3.5 py-2.5 border border-slate-300 rounded-md focus:ring-2 focus:ring-pipra-700 bg-slate-50">
                        @error('country') <span class="text-red-600 text-[11px]">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label for="enquiry_type" class="block font-semibold text-slate-800 mb-1">Enquiry Classification *</label>
                        <select name="enquiry_type" id="enquiry_type" required class="w-full px-3.5 py-2.5 border border-slate-300 rounded-md focus:ring-2 focus:ring-pipra-700 bg-slate-50">
                            <option value="ppp_pipeline" {{ old('enquiry_type') == 'ppp_pipeline' ? 'selected' : '' }}>PPP Project Pipeline / Opportunity</option>
                            <option value="eoi" {{ old('enquiry_type') == 'eoi' ? 'selected' : '' }}>Formal Expression of Interest (EOI)</option>
                            <option value="incentives" {{ old('enquiry_type') == 'incentives' ? 'selected' : '' }}>State Incentives &amp; RoW Inquiries</option>
                            <option value="one_stop_center" {{ old('enquiry_type') == 'one_stop_center' ? 'selected' : '' }}>One-Stop Centre Facilitation Request</option>
                            <option value="general" {{ old('enquiry_type') == 'general' ? 'selected' : '' }}>General Investment Enquiry</option>
                        </select>
                        @error('enquiry_type') <span class="text-red-600 text-[11px]">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div>
                    <label for="sector_of_interest" class="block font-semibold text-slate-800 mb-1">Sector of Interest</label>
                    <select name="sector_of_interest" id="sector_of_interest" class="w-full px-3.5 py-2.5 border border-slate-300 rounded-md focus:ring-2 focus:ring-pipra-700 bg-slate-50">
                        <option value="">Select a sector (Optional)</option>
                        @foreach($sectors as $sec)
                            <option value="{{ $sec['name'] }}" {{ old('sector_of_interest') == $sec['name'] ? 'selected' : '' }}>{{ $sec['name'] }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="message" class="block font-semibold text-slate-800 mb-1">Detailed Message / Scope of Proposed Investment *</label>
                    <textarea name="message" id="message" rows="5" required placeholder="Please outline your organisation's track record, technical capacity, indicative investment size, and specific project of interest..." class="w-full px-3.5 py-2.5 border border-slate-300 rounded-md focus:ring-2 focus:ring-pipra-700 bg-slate-50">{{ old('message') }}</textarea>
                    <span class="text-[11px] text-slate-400">Minimum 20 characters. Confidentially handled by PIPRA PPP officers.</span>
                    @error('message') <span class="text-red-600 text-[11px] block">{{ $message }}</span> @enderror
                </div>

                <div class="pt-4 border-t border-slate-100 flex justify-between items-center">
                    <span class="text-slate-400 text-[11px]">Submissions logged in compliance with Nigeria Data Protection Act 2023.</span>
                    <button type="submit" class="bg-pipra-800 hover:bg-pipra-900 text-white font-bold py-3 px-8 rounded-md text-xs shadow-md transition">
                        Submit Official Enquiry &rarr;
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
