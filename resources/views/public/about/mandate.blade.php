@extends('layouts.public')

@section('title', 'Mandate & Enabling Law — PIPRA Plateau State')
@section('meta_description', 'Statutory mandate, powers, functions, and legislative basis of the Plateau State Infrastructure Promotion and Regulatory Agency Law 2017.')

@section('main')
<div class="bg-pipra-950 text-white py-12 border-b border-pipra-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <span class="text-xs font-bold text-pipra-gold-400 tracking-widest uppercase">Institutional Profile</span>
        <h1 class="text-3xl font-extrabold text-white mt-1">Mandate, Vision &amp; Statutory Powers</h1>
        <p class="text-sm text-gray-300 mt-2 max-w-3xl leading-relaxed">
            Established under the Plateau State Infrastructure Promotion and Regulatory Agency Law of 2017 (Part III, No. 15).
        </p>
    </div>
</div>

<div class="py-12 bg-pipra-sand">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            <div class="lg:col-span-8 bg-white p-8 rounded-lg border border-slate-200 shadow-xs space-y-6">
                <h2 class="text-xl font-bold text-slate-900 pb-3 border-b border-slate-100">Statutory Responsibilities</h2>
                
                <p class="text-xs sm:text-sm text-slate-700 leading-relaxed">
                    The Plateau State Infrastructure Promotion and Regulatory Agency (PIPRA) serves as the apex government body vested with regulatory oversight, coordination, and investment facilitation for public and private infrastructure across the state.
                </p>

                <div class="space-y-4 pt-2 text-xs sm:text-sm text-slate-700">
                    <div class="flex items-start space-x-3 p-3 bg-slate-50 rounded border border-slate-200">
                        <span class="text-pipra-800 font-bold shrink-0">&bull;</span>
                        <span><strong>Right-of-Way Permitting:</strong> Issuing statutory wayleave permits for fiber-optic cables, utility pipelines, and electricity distribution lines across state road corridors.</span>
                    </div>

                    <div class="flex items-start space-x-3 p-3 bg-slate-50 rounded border border-slate-200">
                        <span class="text-pipra-800 font-bold shrink-0">&bull;</span>
                        <span><strong>Urban Furniture Regulation:</strong> Regulating telecommunications masts, guyed towers, monopoles, antennae, and urban street furniture.</span>
                    </div>

                    <div class="flex items-start space-x-3 p-3 bg-slate-50 rounded border border-slate-200">
                        <span class="text-pipra-800 font-bold shrink-0">&bull;</span>
                        <span><strong>Enforcement &amp; Dismantling:</strong> Dismantling, disconnecting, or penalising unpermitted infrastructure erected without statutory authorization.</span>
                    </div>

                    <div class="flex items-start space-x-3 p-3 bg-slate-50 rounded border border-slate-200">
                        <span class="text-pipra-800 font-bold shrink-0">&bull;</span>
                        <span><strong>PPP Transaction Facilitation:</strong> Structuring, procuring, and managing public-private partnerships under the Plateau State PPP Policy and SABER DLI 3.</span>
                    </div>

                    <div class="flex items-start space-x-3 p-3 bg-slate-50 rounded border border-slate-200">
                        <span class="text-pipra-800 font-bold shrink-0">&bull;</span>
                        <span><strong>Geospatial Infrastructure Mapping:</strong> Designing, maintaining, and updating the comprehensive spatial database of state infrastructure assets.</span>
                    </div>
                </div>

                <div class="pt-6 border-t border-slate-100">
                    <h3 class="text-base font-bold text-slate-900 mb-2">Our Vision</h3>
                    <p class="text-xs sm:text-sm text-slate-600 leading-relaxed italic bg-pipra-50 p-4 rounded border-l-4 border-pipra-800">
                        "To establish Plateau State as the most transparent, predictable, and de-risked infrastructure investment destination in Central Nigeria, balancing private investor returns with sustainable public welfare."
                    </p>
                </div>
            </div>

            <div class="lg:col-span-4 space-y-6">
                <div class="bg-white p-6 rounded-lg border border-slate-200 shadow-xs space-y-4 text-xs">
                    <h3 class="text-sm font-bold text-slate-900 uppercase tracking-wider pb-3 border-b border-slate-100">
                        Enabling Legislation
                    </h3>
                    <p class="text-slate-600 leading-relaxed">
                        Download the full legislative text of the PIPRA Law 2017 from our official resource library.
                    </p>
                    <a href="{{ route('resources.index') }}?category=laws_acts" class="block w-full text-center bg-pipra-800 hover:bg-pipra-900 text-white font-bold py-2.5 rounded transition">
                        Download Law (PDF) &rarr;
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
