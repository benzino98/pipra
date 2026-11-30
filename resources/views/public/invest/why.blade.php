@extends('layouts.public')

@section('title', 'Why Invest in Plateau State — The Apex Infrastructure Hub | PIPRA')
@section('meta_description', 'Discover why leading infrastructure developers and institutional funds choose Plateau State: climate, mineral wealth, agricultural output, and strategic connectivity.')

@section('main')
<div class="bg-pipra-950 text-white py-12 border-b border-pipra-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <span class="text-xs font-bold text-pipra-gold-400 tracking-widest uppercase">The Plateau Advantage</span>
        <h1 class="text-3xl font-extrabold text-white mt-1">Why Invest in Plateau State</h1>
        <p class="text-sm text-gray-300 mt-2 max-w-3xl leading-relaxed">
            Nicknamed the "Home of Peace and Tourism", Plateau State combines a unique temperate climate, fertile agricultural soils, vast solid mineral reserves, and proactive government reforms.
        </p>
    </div>
</div>

<div class="py-12 bg-pipra-sand">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="bg-white p-6 rounded-lg border border-slate-200 shadow-xs">
                <div class="w-10 h-10 rounded-full bg-pipra-100 text-pipra-800 flex items-center justify-center font-bold text-sm mb-4">01</div>
                <h3 class="font-bold text-slate-900 text-sm mb-2">Temperate Highland Climate</h3>
                <p class="text-xs text-slate-600 leading-relaxed">
                    Year-round cool temperatures (18°C–22°C) make Jos uniquely suitable for European-variety horticulture, high-density data centers with low cooling costs, and wellness eco-tourism.
                </p>
            </div>

            <div class="bg-white p-6 rounded-lg border border-slate-200 shadow-xs">
                <div class="w-10 h-10 rounded-full bg-pipra-100 text-pipra-800 flex items-center justify-center font-bold text-sm mb-4">02</div>
                <h3 class="font-bold text-slate-900 text-sm mb-2">Agricultural Breadbasket</h3>
                <p class="text-xs text-slate-600 leading-relaxed">
                    Produces 45%+ of Nigeria's Irish potatoes, fresh vegetables, maize, and grain crops. Urgent demand for modern cold storage, packing houses, and agro-cargo logistics.
                </p>
            </div>

            <div class="bg-white p-6 rounded-lg border border-slate-200 shadow-xs">
                <div class="w-10 h-10 rounded-full bg-pipra-100 text-pipra-800 flex items-center justify-center font-bold text-sm mb-4">03</div>
                <h3 class="font-bold text-slate-900 text-sm mb-2">Abundant Mineral Reserves</h3>
                <p class="text-xs text-slate-600 leading-relaxed">
                    Centuries-old deposits of high-grade cassiterite (tin), columbite, lithium, barite, and dimension stones waiting for modern beneficiation and smelting facilities.
                </p>
            </div>

            <div class="bg-white p-6 rounded-lg border border-slate-200 shadow-xs">
                <div class="w-10 h-10 rounded-full bg-pipra-100 text-pipra-800 flex items-center justify-center font-bold text-sm mb-4">04</div>
                <h3 class="font-bold text-slate-900 text-sm mb-2">Gateway Connectivity</h3>
                <p class="text-xs text-slate-600 leading-relaxed">
                    Central geographical location linking Northern agricultural states to Southern coastal markets. Direct access via dual carriageways, rail siding, and Yakubu Gowon Airport.
                </p>
            </div>
        </div>

        <!-- Institutional Reforms Card -->
        <div class="bg-white rounded-lg border border-slate-200 p-8 shadow-xs">
            <h2 class="text-xl font-bold text-slate-900 mb-4">Institutional Enablers &amp; SABER Reforms</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-xs text-slate-700">
                <div class="p-4 bg-slate-50 rounded border border-slate-200">
                    <h4 class="font-bold text-slate-900 text-sm mb-1 text-pipra-800">5-Day Statutory SLA</h4>
                    <p class="leading-relaxed">Right-of-way permissions and tower building consents processed within 5 working days for complete submissions.</p>
                </div>
                <div class="p-4 bg-slate-50 rounded border border-slate-200">
                    <h4 class="font-bold text-slate-900 text-sm mb-1 text-pipra-800">Project Facilitation Fund (PFF)</h4>
                    <p class="leading-relaxed">Funded through SABER DLI 3 to underwrite bankable feasibility studies, de-risking investments before market engagement.</p>
                </div>
                <div class="p-4 bg-slate-50 rounded border border-slate-200">
                    <h4 class="font-bold text-slate-900 text-sm mb-1 text-pipra-800">One-Stop Investment Centre</h4>
                    <p class="leading-relaxed">Single dedicated facilitation agency connecting investors to land titles, tax clearances, environmental permits, and security liaisons.</p>
                </div>
            </div>
        </div>

        <div class="text-center pt-4">
            <a href="{{ route('invest.enquiry') }}" class="inline-block bg-pipra-800 hover:bg-pipra-900 text-white font-bold py-3 px-8 rounded-md text-xs shadow-md transition">
                Submit an Investor Enquiry / EOI &rarr;
            </a>
        </div>
    </div>
</div>
@endsection
