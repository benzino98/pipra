@extends('layouts.public')

@section('title', 'Plateau State PPP Framework & 14-Stage Lifecycle — PIPRA')
@section('meta_description', 'Detailed breakdown of the 14-stage Public-Private Partnership lifecycle adopted by Plateau State under the 2021 PPP Policy and Guidelines.')

@section('main')
<div class="bg-pipra-950 text-white py-12 border-b border-pipra-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <span class="text-xs font-bold text-pipra-gold-400 tracking-widest uppercase">Institutional Policy</span>
        <h1 class="text-3xl font-extrabold text-white mt-1">Plateau State PPP Policy &amp; 14-Stage Lifecycle</h1>
        <p class="text-sm text-gray-300 mt-2 max-w-3xl leading-relaxed">
            The Plateau State Public-Private Partnership Policy and Guidelines (2021) govern private sector participation in state infrastructure, ensuring bankability, transparency, and value for money.
        </p>
    </div>
</div>

<div class="py-12 bg-pipra-sand">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            <div class="lg:col-span-8 bg-white p-8 rounded-lg border border-slate-200 shadow-xs space-y-8">
                <div>
                    <h2 class="text-xl font-bold text-slate-900 mb-3">1. Policy Rationale &amp; Legal Foundation</h2>
                    <p class="text-xs sm:text-sm text-slate-700 leading-relaxed mb-4">
                        To bridge Plateau State's infrastructure gap, stimulate inclusive economic growth, and leverage private capital and operational expertise, the Plateau State Government established PIPRA and enacted the Plateau State PPP Policy and Guidelines.
                    </p>
                    <p class="text-xs sm:text-sm text-slate-700 leading-relaxed">
                        Under SABER DLI 3, Plateau State operationalized the <strong>Project Facilitation Fund (PFF)</strong> to finance preparatory transaction advisory, comprehensive feasibility studies, and robust risk allocation models prior to market engagement.
                    </p>
                </div>

                <div>
                    <h2 class="text-xl font-bold text-slate-900 mb-4">2. The 14-Stage Standard Lifecycle</h2>
                    <div class="space-y-4">
                        @php
                            $stages = [
                                1 => ['name' => 'Concept / Project Identification', 'desc' => 'MDA or private proponent identifies an infrastructure deficit aligned with state developmental priorities.'],
                                2 => ['name' => 'Screening & Prioritisation', 'desc' => 'PIPRA screens the proposal against strategic criteria, initial affordability, and legal feasibility.'],
                                3 => ['name' => 'Pre-Feasibility & Value-for-Money Study', 'desc' => 'High-level commercial viability assessment comparing public sector delivery against PPP efficiency.'],
                                4 => ['name' => 'Approval-in-Principle (Executive Council)', 'desc' => 'Formal authorization by the Plateau State Executive Council to allocate transaction resources.'],
                                5 => ['name' => 'Project Inception & Steering Committee', 'desc' => 'Formation of project delivery team and engagement of transaction advisors funded by the PFF.'],
                                6 => ['name' => 'Bankable Feasibility & Business Case', 'desc' => 'Detailed technical, financial, environmental, legal, and risk allocation modeling.'],
                                7 => ['name' => 'Procurement Structuring & Bidding Documents', 'desc' => 'Preparation of transparent Expression of Interest (EOI), RFQ, and RFP dossiers.'],
                                8 => ['name' => 'Market Notice / RFQ / RFP Launch', 'desc' => 'Public competitive tender notice advertised nationally and internationally.'],
                                9 => ['name' => 'Bid Evaluation & Preferred Bidder', 'desc' => 'Rigorous technical and commercial bid evaluation following public procurement guidelines.'],
                                10 => ['name' => 'Contract Negotiation & Final Approvals', 'desc' => 'Agreement on terms, risk matrix, concession fees, and legal sign-offs.'],
                                11 => ['name' => 'Financial Close & Agreement Execution', 'desc' => 'Private partner demonstrates committed financing; official concession contract signing.'],
                                12 => ['name' => 'Construction / Project Implementation', 'desc' => 'Civil construction, equipment installation, and independent engineering supervision.'],
                                13 => ['name' => 'Operations & Performance Monitoring', 'desc' => 'Ongoing operational monitoring against service level agreements and KPI audits by PIPRA.'],
                                14 => ['name' => 'Asset Handback & Contract Closeout', 'desc' => 'Reversion of public infrastructure asset to Plateau State Government in agreed maintenance condition.'],
                            ];
                        @endphp

                        @foreach($stages as $num => $st)
                            <div class="flex items-start space-x-4 p-4 rounded-lg bg-slate-50 border border-slate-200">
                                <span class="w-8 h-8 rounded-full bg-pipra-800 text-white font-bold text-xs flex items-center justify-center shrink-0 mt-0.5">
                                    {{ $num }}
                                </span>
                                <div>
                                    <h3 class="text-sm font-bold text-slate-900 leading-snug">{{ $st['name'] }}</h3>
                                    <p class="text-xs text-slate-600 mt-1 leading-relaxed">{{ $st['desc'] }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="lg:col-span-4 space-y-6">
                <div class="bg-white p-6 rounded-lg border border-slate-200 shadow-xs space-y-4">
                    <h3 class="text-sm font-bold text-slate-900 uppercase tracking-wider pb-3 border-b border-slate-100">
                        Download Policy Frameworks
                    </h3>
                    <ul class="space-y-3 text-xs">
                        <li>
                            <a href="{{ route('resources.index') }}?category=ppp_policies" class="text-pipra-800 font-bold hover:underline block">
                                &bull; Plateau State PPP Policy (2021) [PDF]
                            </a>
                            <span class="text-slate-500 text-[11px]">Core policy, institutional mandates &amp; rules</span>
                        </li>
                        <li>
                            <a href="{{ route('resources.index') }}?category=ppp_policies" class="text-pipra-800 font-bold hover:underline block">
                                &bull; PPP Disclosure Framework (Annex L) [PDF]
                            </a>
                            <span class="text-slate-500 text-[11px]">Proactive disclosure schedules &amp; templates</span>
                        </li>
                        <li>
                            <a href="{{ route('resources.index') }}?category=pff_framework" class="text-pipra-800 font-bold hover:underline block">
                                &bull; PFF Operational Manual (SABER DLI 3) [PDF]
                            </a>
                            <span class="text-slate-500 text-[11px]">Governance rules for project preparation funding</span>
                        </li>
                    </ul>
                </div>

                <div class="bg-pipra-900 text-white p-6 rounded-lg shadow-xs space-y-3">
                    <h3 class="text-base font-bold text-pipra-gold-400">View Active Pipeline</h3>
                    <p class="text-xs text-gray-300 leading-relaxed">
                        Explore infrastructure projects currently moving through the 14-stage lifecycle across Plateau State.
                    </p>
                    <a href="{{ route('projects.index') }}" class="inline-block mt-2 bg-white text-pipra-950 hover:bg-gray-100 text-xs font-bold px-4 py-2.5 rounded transition">
                        Explore Pipeline Directory &rarr;
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
