@extends('layouts.public')

@section('title', 'Leadership & Governance — PIPRA Plateau State')
@section('meta_description', 'Board of Directors, Executive Management, and departmental structure of PIPRA Plateau State.')

@section('main')
<div class="bg-pipra-950 text-white py-12 border-b border-pipra-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <span class="text-xs font-bold text-pipra-gold-400 tracking-widest uppercase">Executive Governance</span>
        <h1 class="text-3xl font-extrabold text-white mt-1">Leadership &amp; Organizational Structure</h1>
        <p class="text-sm text-gray-300 mt-2 max-w-3xl leading-relaxed">
            Led by a multidisciplinary team of engineers, transaction advisors, legal counsels, and regulatory specialists committed to good governance and operational transparency.
        </p>
    </div>
</div>

<div class="py-12 bg-pipra-sand">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
        <!-- Directorates Grid -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="bg-white p-6 rounded-lg border border-slate-200 shadow-xs">
                <span class="text-[10px] uppercase font-bold text-pipra-800 tracking-wider">Directorate 01</span>
                <h3 class="text-base font-bold text-slate-900 mt-1 mb-2">Office of the Director-General</h3>
                <p class="text-xs text-slate-600 leading-relaxed">
                    Provides overall strategic steering, inter-agency MDA coordination, Executive Council policy reporting, and bilateral donor relations.
                </p>
            </div>

            <div class="bg-white p-6 rounded-lg border border-slate-200 shadow-xs">
                <span class="text-[10px] uppercase font-bold text-pipra-800 tracking-wider">Directorate 02</span>
                <h3 class="text-base font-bold text-slate-900 mt-1 mb-2">Regulatory &amp; Permit Services</h3>
                <p class="text-xs text-slate-600 leading-relaxed">
                    Manages right-of-way wayleave evaluations, telecoms mast certifications, engineering standard assessments, and the 5-day SLA intake portal.
                </p>
            </div>

            <div class="bg-white p-6 rounded-lg border border-slate-200 shadow-xs">
                <span class="text-[10px] uppercase font-bold text-pipra-800 tracking-wider">Directorate 03</span>
                <h3 class="text-base font-bold text-slate-900 mt-1 mb-2">Public-Private Partnerships &amp; PFF</h3>
                <p class="text-xs text-slate-600 leading-relaxed">
                    Coordinates the 14-stage project pipeline, bankable feasibility studies, transaction advisory procurement, and Project Facilitation Fund oversight.
                </p>
            </div>

            <div class="bg-white p-6 rounded-lg border border-slate-200 shadow-xs">
                <span class="text-[10px] uppercase font-bold text-pipra-800 tracking-wider">Directorate 04</span>
                <h3 class="text-base font-bold text-slate-900 mt-1 mb-2">Compliance, Inspections &amp; Field Monitoring</h3>
                <p class="text-xs text-slate-600 leading-relaxed">
                    Conducts on-site verification (8am–4pm), verifies road reinstatements, coordinates security clearances, and executes enforcement actions.
                </p>
            </div>

            <div class="bg-white p-6 rounded-lg border border-slate-200 shadow-xs">
                <span class="text-[10px] uppercase font-bold text-pipra-800 tracking-wider">Directorate 05</span>
                <h3 class="text-base font-bold text-slate-900 mt-1 mb-2">Finance, Revenue &amp; Accounts</h3>
                <p class="text-xs text-slate-600 leading-relaxed">
                    Performs fee assessment verification, bank reconciliation, revenue disbursements to collecting authorities, and financial auditing.
                </p>
            </div>

            <div class="bg-white p-6 rounded-lg border border-slate-200 shadow-xs">
                <span class="text-[10px] uppercase font-bold text-pipra-800 tracking-wider">Directorate 06</span>
                <h3 class="text-base font-bold text-slate-900 mt-1 mb-2">Legal Services &amp; Grievance Redress</h3>
                <p class="text-xs text-slate-600 leading-relaxed">
                    Drafts concession agreements, ensures statutory compliance with PIPRA Law 2017, and investigates escalated citizen grievances.
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
