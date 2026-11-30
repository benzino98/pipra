@extends('layouts.public')

@section('title', 'Plateau State Infrastructure Promotion and Regulatory Agency (PIPRA) — Official Gateway')
@section('meta_description', 'Official portal of PIPRA: Regulating physical infrastructure, standardizing linear right-of-way permissions, and structuring high-impact public-private partnerships in Plateau State.')

@section('main')
<!-- 1. Hero Section -->
<section class="relative bg-pipra-950 text-white overflow-hidden py-16 lg:py-24 border-b-4 border-pipra-gold-500">
    <!-- Subtle architectural geometric pattern background -->
    <div class="absolute inset-0 opacity-10 bg-[radial-gradient(#d9ab3e_1px,transparent_1px)] [background-size:24px_24px]"></div>
    
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            <div class="lg:col-span-8 space-y-6">
                <!-- Authority Eyebrow Badge -->
                <div class="inline-flex items-center space-x-2 bg-pipra-900 border border-pipra-700 px-3.5 py-1.5 rounded-full text-xs font-medium text-pipra-gold-300">
                    <span class="w-2 h-2 rounded-full bg-pipra-gold-400 animate-pulse"></span>
                    <span>Plateau State Government • Statutory Infrastructure Regulator</span>
                </div>

                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight text-white leading-tight">
                    Enabling Sustainable <span class="text-pipra-gold-400">Infrastructure Investment</span> &amp; Responsible Regulation.
                </h1>

                <p class="text-base sm:text-lg text-gray-300 max-w-2xl leading-relaxed">
                    PIPRA coordinates private sector capital, standardizes right-of-way permissions, and enforces compliance to make Plateau State the premier infrastructure gateway in North Central Nigeria.
                </p>

                <!-- Dual Task-Oriented Action Buttons -->
                <div class="flex flex-col sm:flex-row items-stretch sm:items-center space-y-3 sm:space-y-0 sm:space-x-4 pt-3">
                    <a href="{{ route('apply.start') }}" class="inline-flex justify-center items-center px-6 py-3.5 rounded-lg text-sm font-bold text-white bg-pipra-700 hover:bg-pipra-600 shadow-lg border border-pipra-500 transition">
                        <svg class="w-4 h-4 mr-2 text-pipra-gold-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                        <span>Access Regulatory Services</span>
                    </a>
                    <a href="{{ route('projects.index') }}" class="inline-flex justify-center items-center px-6 py-3.5 rounded-lg text-sm font-bold text-pipra-900 bg-pipra-gold-400 hover:bg-pipra-gold-300 shadow-md transition">
                        <span>Explore PPP Project Pipeline &rarr;</span>
                    </a>
                </div>

                <!-- SLA Commitment Banner -->
                <div class="pt-4 flex items-center space-x-3 text-xs text-gray-400 border-t border-pipra-800">
                    <span class="text-pipra-gold-400 font-bold uppercase tracking-wider">Service Guarantee:</span>
                    <span>5-Working-Day SLA for complete right-of-way &amp; tower permit applications.</span>
                </div>
            </div>

            <!-- Quick Service Intake Card -->
            <div class="lg:col-span-4 bg-white text-slate-800 rounded-xl shadow-2xl p-6 border-t-4 border-pipra-800">
                <h3 class="text-lg font-bold text-pipra-950 mb-1">Track or Verify Permits</h3>
                <p class="text-xs text-slate-500 mb-5">Access your statutory records instantly with an official reference code.</p>

                <form action="{{ route('track') }}" method="GET" class="space-y-4">
                    <div>
                        <label for="track_ref" class="block text-xs font-semibold text-slate-700 mb-1">Application Reference Number</label>
                        <input type="text" id="track_ref" name="ref" placeholder="e.g. PIPRA-APP-2026-0001" class="w-full px-3.5 py-2.5 text-sm border border-slate-300 rounded-md focus:ring-2 focus:ring-pipra-700 focus:border-pipra-700 bg-slate-50">
                    </div>
                    <button type="submit" class="w-full bg-pipra-900 hover:bg-pipra-800 text-white font-semibold py-2.5 px-4 rounded-md text-xs transition flex justify-center items-center space-x-1.5">
                        <svg class="w-4 h-4 text-pipra-gold-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        <span>Check Status Timeline</span>
                    </button>
                </form>

                <div class="mt-6 pt-5 border-t border-slate-100 flex justify-between items-center text-xs">
                    <a href="{{ route('fees.index') }}" class="text-pipra-700 font-semibold hover:underline">View Fee Schedule</a>
                    <span class="text-slate-300">•</span>
                    <a href="{{ route('verify.permit') }}" class="text-slate-600 hover:text-pipra-800">Verify QR Permit</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 2. Institutional Proof Strip -->
<section class="bg-pipra-900 text-white py-6 border-b border-pipra-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6 text-center divide-y md:divide-y-0 md:divide-x divide-pipra-800">
            <div class="p-2">
                <span class="block text-2xl lg:text-3xl font-extrabold text-pipra-gold-400">17 LGAs</span>
                <span class="text-xs text-gray-300 uppercase tracking-wider font-medium">State-Wide Spatial Coverage</span>
            </div>
            <div class="p-2">
                <span class="block text-2xl lg:text-3xl font-extrabold text-white">5 Working Days</span>
                <span class="text-xs text-gray-300 uppercase tracking-wider font-medium">Statutory SLA Commitment</span>
            </div>
            <div class="p-2">
                <span class="block text-2xl lg:text-3xl font-extrabold text-pipra-gold-400">14 Stages</span>
                <span class="text-xs text-gray-300 uppercase tracking-wider font-medium">Bankable PPP Lifecycle</span>
            </div>
            <div class="p-2">
                <span class="block text-2xl lg:text-3xl font-extrabold text-white">SABER DLI 3</span>
                <span class="text-xs text-gray-300 uppercase tracking-wider font-medium">Project Facilitation Fund</span>
            </div>
        </div>
    </div>
</section>

<!-- 3. Featured Regulatory Services -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-end mb-10 pb-4 border-b border-gray-100">
            <div>
                <span class="text-xs font-bold text-pipra-700 tracking-widest uppercase">Statutory Permissions</span>
                <h2 class="text-2xl sm:text-3xl font-bold text-slate-900 mt-1">Regulatory Services &amp; Permits</h2>
                <p class="text-sm text-slate-600 mt-1">Clear procedures, transparent requirements, and predictable processing timelines.</p>
            </div>
            <a href="{{ route('services.index') }}" class="mt-4 md:mt-0 text-sm font-semibold text-pipra-800 hover:text-pipra-600 flex items-center">
                <span>View all services catalogue</span>
                <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($services as $service)
                <div class="bg-pipra-sand border border-slate-200 rounded-lg p-6 flex flex-col justify-between hover:shadow-md transition">
                    <div>
                        <div class="flex justify-between items-start mb-3">
                            <span class="text-xs font-semibold px-2 py-0.5 rounded bg-pipra-100 text-pipra-800">{{ $service->code }}</span>
                            <span class="text-xs font-medium text-slate-500">SLA: {{ $service->target_sla_days }} Days</span>
                        </div>
                        <h3 class="text-base font-bold text-slate-900 mb-2 leading-snug">{{ $service->name }}</h3>
                        <p class="text-xs text-slate-600 line-clamp-3 mb-4 leading-relaxed">{{ $service->summary }}</p>
                    </div>
                    <div class="pt-4 border-t border-slate-200">
                        <div class="flex justify-between items-center text-xs mb-3">
                            <span class="text-slate-500 font-medium">Validity:</span>
                            <span class="font-semibold text-slate-800">{{ $service->validity_months }} Months</span>
                        </div>
                        <a href="{{ route('services.show', $service->slug) }}" class="block w-full text-center py-2 px-3 bg-white border border-pipra-800 text-pipra-800 hover:bg-pipra-800 hover:text-white rounded text-xs font-semibold transition">
                            View Requirements &rarr;
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- 4. Featured Priority PPP Projects -->
<section class="py-16 bg-pipra-sand border-y border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-end mb-10 pb-4 border-b border-slate-200">
            <div>
                <span class="text-xs font-bold text-pipra-gold-600 tracking-widest uppercase">Investment Opportunities</span>
                <h2 class="text-2xl sm:text-3xl font-bold text-slate-900 mt-1">Priority Infrastructure Pipeline</h2>
                <p class="text-sm text-slate-600 mt-1">De-risked, bankable projects prepared in accordance with the Plateau State PPP Policy.</p>
            </div>
            <a href="{{ route('projects.index') }}" class="mt-4 md:mt-0 text-sm font-semibold text-pipra-800 hover:text-pipra-600 flex items-center">
                <span>Browse all pipeline projects</span>
                <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @foreach($featuredProjects as $project)
                <div class="bg-white rounded-lg shadow-xs border border-slate-200 overflow-hidden flex flex-col justify-between hover:border-pipra-600 transition">
                    <div class="p-6">
                        <div class="flex justify-between items-center mb-3">
                            <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-slate-100 text-slate-700">{{ $project->sector }}</span>
                            @if($project->is_open_for_investment)
                                <span class="text-xs font-bold px-2 py-0.5 rounded bg-amber-100 text-amber-900 border border-amber-300">Open for EOI</span>
                            @endif
                        </div>

                        <h3 class="text-lg font-bold text-slate-900 mb-2 leading-snug">
                            <a href="{{ route('projects.show', $project->slug) }}" class="hover:text-pipra-800 transition">
                                {{ $project->title }}
                            </a>
                        </h3>
                        <p class="text-xs text-slate-600 line-clamp-3 mb-4 leading-relaxed">{{ $project->description }}</p>

                        <div class="bg-slate-50 p-3 rounded text-xs space-y-1.5 border border-slate-100 mb-2">
                            <div class="flex justify-between">
                                <span class="text-slate-500">Location:</span>
                                <span class="font-semibold text-slate-800">{{ $project->lga }} LGA</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-slate-500">Lifecycle Stage:</span>
                                <span class="font-semibold text-pipra-800">Stage {{ $project->current_stage }}: {{ $project->stage_name }}</span>
                            </div>
                            @if($project->estimated_capital_value)
                                <div class="flex justify-between">
                                    <span class="text-slate-500">Estimated Capex:</span>
                                    <span class="font-bold text-slate-900">NGN {{ number_format($project->estimated_capital_value, 0) }}</span>
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="px-6 py-4 bg-slate-50 border-t border-slate-100 flex justify-between items-center">
                        <a href="{{ route('projects.show', $project->slug) }}" class="text-xs font-bold text-pipra-800 hover:text-pipra-900">
                            View Public Disclosures &rarr;
                        </a>
                        @if($project->is_open_for_investment)
                            <a href="{{ route('invest.enquiry') }}?project_id={{ $project->id }}" class="text-xs font-semibold text-amber-900 hover:underline">
                                Submit EOI
                            </a>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- 5. How PIPRA Facilitates PPPs -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto mb-14">
            <span class="text-xs font-bold text-pipra-700 tracking-widest uppercase">Predictable Governance</span>
            <h2 class="text-2xl sm:text-3xl font-bold text-slate-900 mt-1">The Plateau State 14-Stage PPP Lifecycle</h2>
            <p class="text-sm text-slate-600 mt-2">Every PPP transaction in Plateau State follows rigorous, transparent project preparation guidelines to guarantee bankability, public value, and investor confidence.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 text-center">
            <div class="bg-pipra-sand p-6 rounded-lg border border-slate-200">
                <div class="w-10 h-10 rounded-full bg-pipra-800 text-white font-bold flex items-center justify-center mx-auto mb-4 text-sm">1–4</div>
                <h3 class="font-bold text-slate-900 text-sm mb-1">Inception &amp; Screening</h3>
                <p class="text-xs text-slate-600 leading-relaxed">Project identification, strategic rationale, affordability screening, and Executive Council approval-in-principle.</p>
            </div>

            <div class="bg-pipra-sand p-6 rounded-lg border border-slate-200">
                <div class="w-10 h-10 rounded-full bg-pipra-800 text-white font-bold flex items-center justify-center mx-auto mb-4 text-sm">5–7</div>
                <h3 class="font-bold text-slate-900 text-sm mb-1">Feasibility &amp; PFF Advisory</h3>
                <p class="text-xs text-slate-600 leading-relaxed">Bankable feasibility study, value-for-money verification, EIA, and Project Facilitation Fund advisory structuring.</p>
            </div>

            <div class="bg-pipra-sand p-6 rounded-lg border border-slate-200">
                <div class="w-10 h-10 rounded-full bg-pipra-800 text-white font-bold flex items-center justify-center mx-auto mb-4 text-sm">8–11</div>
                <h3 class="font-bold text-slate-900 text-sm mb-1">Procurement &amp; Award</h3>
                <p class="text-xs text-slate-600 leading-relaxed">International competitive bidding (RFQ/RFP), transparent evaluation, contract negotiation, and financial close.</p>
            </div>

            <div class="bg-pipra-sand p-6 rounded-lg border border-slate-200">
                <div class="w-10 h-10 rounded-full bg-pipra-800 text-white font-bold flex items-center justify-center mx-auto mb-4 text-sm">12–14</div>
                <h3 class="font-bold text-slate-900 text-sm mb-1">Execution &amp; Monitoring</h3>
                <p class="text-xs text-slate-600 leading-relaxed">Construction milestone oversight, key performance indicators (KPIs) monitoring, and eventual asset handback.</p>
            </div>
        </div>

        <div class="mt-10 text-center">
            <a href="{{ route('ppp.framework') }}" class="inline-flex items-center text-xs font-bold text-pipra-800 hover:text-pipra-600">
                <span>Read the complete Plateau State PPP Policy &amp; Disclosure Guidelines</span>
                <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
            </a>
        </div>
    </div>
</section>

<!-- 6. Transparency, Policy Library & News -->
<section class="py-16 bg-slate-50 border-t border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
            <!-- Left: Downloadable Policy Frameworks -->
            <div class="lg:col-span-6 space-y-6">
                <div>
                    <span class="text-xs font-bold text-pipra-700 tracking-widest uppercase">Transparency</span>
                    <h3 class="text-xl sm:text-2xl font-bold text-slate-900 mt-1">Official Laws, Policies &amp; Guidelines</h3>
                    <p class="text-xs text-slate-600 mt-1">Authoritative regulatory texts available for public review and download.</p>
                </div>

                <div class="space-y-3">
                    @foreach($featuredPolicies as $policy)
                        <div class="bg-white p-4 rounded-lg border border-slate-200 flex items-center justify-between hover:shadow-xs transition">
                            <div class="flex items-center space-x-3 pr-4">
                                <div class="w-8 h-8 rounded bg-pipra-50 text-pipra-800 flex items-center justify-center font-bold text-xs uppercase shrink-0">
                                    {{ $policy->file_extension }}
                                </div>
                                <div>
                                    <h4 class="text-xs font-bold text-slate-900 leading-snug">{{ $policy->title }}</h4>
                                    <span class="text-[10px] text-slate-500">Effective: {{ $policy->effective_date?->format('M Y') ?? 'N/A' }} • Version {{ $policy->version }}</span>
                                </div>
                            </div>
                            <a href="{{ route('resources.show', $policy->slug) }}" class="text-xs font-semibold text-pipra-800 hover:underline shrink-0">
                                View &rarr;
                            </a>
                        </div>
                    @endforeach
                </div>

                <a href="{{ route('resources.index') }}" class="inline-block text-xs font-bold text-pipra-700 hover:underline">
                    Access complete document library &rarr;
                </a>
            </div>

            <!-- Right: News & Announcements -->
            <div class="lg:col-span-6 space-y-6">
                <div>
                    <span class="text-xs font-bold text-pipra-gold-600 tracking-widest uppercase">Public Updates</span>
                    <h3 class="text-xl sm:text-2xl font-bold text-slate-900 mt-1">Latest News &amp; Executive Decisions</h3>
                    <p class="text-xs text-slate-600 mt-1">Official announcements regarding infrastructure approvals, reforms, and tenders.</p>
                </div>

                <div class="space-y-4">
                    @foreach($latestNews as $post)
                        <div class="bg-white p-5 rounded-lg border border-slate-200 hover:shadow-xs transition">
                            <div class="flex items-center space-x-2 text-[11px] text-slate-500 mb-1.5">
                                <span class="font-semibold text-pipra-800">{{ $post->category }}</span>
                                <span>•</span>
                                <span>{{ $post->published_at?->format('d M Y') }}</span>
                            </div>
                            <h4 class="text-sm font-bold text-slate-900 leading-snug mb-1">
                                <a href="{{ route('news.show', $post->slug) }}" class="hover:text-pipra-800 transition">
                                    {{ $post->title }}
                                </a>
                            </h4>
                            <p class="text-xs text-slate-600 line-clamp-2 leading-relaxed">{{ $post->excerpt }}</p>
                        </div>
                    @endforeach
                </div>

                <a href="{{ route('news.index') }}" class="inline-block text-xs font-bold text-pipra-700 hover:underline">
                    View all press releases &rarr;
                </a>
            </div>
        </div>
    </div>
</section>

<!-- 7. Investor Engagement Call to Action -->
<section class="bg-pipra-900 text-white py-14">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-5">
        <h2 class="text-2xl sm:text-3xl font-extrabold tracking-tight">Ready to Partner with Plateau State?</h2>
        <p class="text-sm sm:text-base text-gray-300 max-w-2xl mx-auto">
            Our One-Stop Investment Centre assists domestic and international proponents with project data intelligence, concession structuring, and regulatory clearances.
        </p>
        <div class="pt-2 flex justify-center space-x-4">
            <a href="{{ route('invest.enquiry') }}" class="bg-pipra-gold-400 hover:bg-pipra-gold-300 text-pipra-950 font-bold px-6 py-3 rounded-md text-xs shadow-md transition">
                Submit an Investor Enquiry / EOI
            </a>
            <a href="{{ route('contact') }}" class="border border-gray-400 hover:border-white text-white font-semibold px-6 py-3 rounded-md text-xs transition">
                Contact Directorate
            </a>
        </div>
    </div>
</section>
@endsection
