@extends('layouts.public')

@section('title', 'Contact Us & Agency Directory — PIPRA Plateau State')
@section('meta_description', 'Official contact channels, headquarters address, customer registry hours, and unit contacts for PIPRA Plateau State.')

@section('main')
<div class="bg-pipra-950 text-white py-12 border-b border-pipra-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <span class="text-xs font-bold text-pipra-gold-400 tracking-widest uppercase">Citizen &amp; Stakeholder Support</span>
        <h1 class="text-3xl font-extrabold text-white mt-1">Contact &amp; Directorate Directory</h1>
        <p class="text-sm text-gray-300 mt-2 max-w-3xl leading-relaxed">
            Get in touch with our regulatory registry, PPP transaction unit, compliance teams, or file a formal inquiry.
        </p>
    </div>
</div>

<div class="py-12 bg-pipra-sand">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            <div class="lg:col-span-7 bg-white p-8 rounded-lg border border-slate-200 shadow-xs space-y-6">
                <h2 class="text-xl font-bold text-slate-900 pb-3 border-b border-slate-100">Send an Official Message</h2>
                <form action="#" method="POST" class="space-y-4 text-xs">
                    @csrf
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block font-semibold text-slate-800 mb-1">Your Full Name *</label>
                            <input type="text" required placeholder="e.g. John Nanle" class="w-full px-3.5 py-2.5 border border-slate-300 rounded-md focus:ring-2 focus:ring-pipra-700 bg-slate-50">
                        </div>
                        <div>
                            <label class="block font-semibold text-slate-800 mb-1">Email Address *</label>
                            <input type="email" required placeholder="john@example.com" class="w-full px-3.5 py-2.5 border border-slate-300 rounded-md focus:ring-2 focus:ring-pipra-700 bg-slate-50">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block font-semibold text-slate-800 mb-1">Phone Number</label>
                            <input type="text" placeholder="+234 ..." class="w-full px-3.5 py-2.5 border border-slate-300 rounded-md focus:ring-2 focus:ring-pipra-700 bg-slate-50">
                        </div>
                        <div>
                            <label class="block font-semibold text-slate-800 mb-1">Directorate / Unit *</label>
                            <select class="w-full px-3.5 py-2.5 border border-slate-300 rounded-md focus:ring-2 focus:ring-pipra-700 bg-slate-50">
                                <option>Regulatory &amp; Permit Registry</option>
                                <option>PPP &amp; Project Development Directorate</option>
                                <option>Compliance, Monitoring &amp; Dismantling</option>
                                <option>Finance &amp; Revenue Reconciliation</option>
                                <option>General Administrative Inquiries</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block font-semibold text-slate-800 mb-1">Message Subject *</label>
                        <input type="text" required placeholder="Subject of correspondence" class="w-full px-3.5 py-2.5 border border-slate-300 rounded-md focus:ring-2 focus:ring-pipra-700 bg-slate-50">
                    </div>

                    <div>
                        <label class="block font-semibold text-slate-800 mb-1">Your Message *</label>
                        <textarea rows="5" required placeholder="Enter your detailed enquiry..." class="w-full px-3.5 py-2.5 border border-slate-300 rounded-md focus:ring-2 focus:ring-pipra-700 bg-slate-50"></textarea>
                    </div>

                    <button type="button" onclick="alert('Thank you. General enquiries are delivered directly to the registry desk.');" class="bg-pipra-800 hover:bg-pipra-900 text-white font-bold py-3 px-6 rounded text-xs transition">
                        Dispatch Message &rarr;
                    </button>
                </form>
            </div>

            <div class="lg:col-span-5 space-y-6">
                <!-- Physical HQ Details -->
                <div class="bg-white p-6 rounded-lg border border-slate-200 shadow-xs space-y-4 text-xs">
                    <h3 class="text-sm font-bold text-slate-900 uppercase tracking-wider pb-3 border-b border-slate-100">
                        Agency Headquarters
                    </h3>

                    <div class="space-y-3 text-slate-700">
                        <p class="flex items-start space-x-2.5">
                            <svg class="w-4 h-4 text-pipra-800 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path></svg>
                            <span>PIPRA Headquarters, Governor's Office Complex, Little Rayfield, Jos, Plateau State, Nigeria.</span>
                        </p>
                        <p class="flex items-center space-x-2.5">
                            <svg class="w-4 h-4 text-pipra-800 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            <span>Working Hours: <strong>8:00 AM – 4:00 PM</strong> (Monday through Friday, excluding public holidays)</span>
                        </p>
                        <p class="flex items-center space-x-2.5">
                            <svg class="w-4 h-4 text-pipra-800 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                            <span>Telephone: <strong>+234 803 123 4567</strong></span>
                        </p>
                        <p class="flex items-center space-x-2.5">
                            <svg class="w-4 h-4 text-pipra-800 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                            <span>Email: <strong>info@pipra.plateaustate.gov.ng</strong></span>
                        </p>
                    </div>
                </div>

                <!-- Grievance Redress Mechanism Banner -->
                <div class="bg-pipra-900 text-white p-6 rounded-lg shadow-xs space-y-3">
                    <h3 class="text-sm font-bold text-pipra-gold-400 uppercase tracking-wider">Grievance Redress Mechanism (GRM)</h3>
                    <p class="text-xs text-gray-300 leading-relaxed">
                        Have an unresolved issue with a permit timeline, inspection conduct, or fee dispute? File an escalated grievance ticket directly to our ombudsman desk.
                    </p>
                    <a href="{{ route('grievance') }}" class="inline-block bg-pipra-gold-400 hover:bg-pipra-gold-300 text-pipra-950 font-bold px-4 py-2 rounded text-xs transition">
                        File a Grievance Ticket &rarr;
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
