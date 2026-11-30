@extends('layouts.app')

@section('content')
<div class="flex min-h-screen flex-col">
    <!-- 1. Utility Bar -->
    <header class="bg-pipra-950 text-white text-xs border-b border-pipra-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-2 flex flex-col sm:flex-row justify-between items-center gap-2">
            <div class="flex items-center space-x-3">
                <img src="{{ asset('images/plsg.svg') }}" alt="Plateau State Government" class="h-5 w-auto">
                <span class="font-medium tracking-wide text-gray-200">Plateau State Government of Nigeria</span>
                <span class="text-pipra-gold-400">|</span>
                <span class="text-gray-300">Official Portal of PIPRA</span>
            </div>
            <div class="flex items-center space-x-6 text-gray-300">
                <div class="flex items-center space-x-1">
                    <svg class="w-3.5 h-3.5 text-pipra-gold-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span>Inspection &amp; Office Hours: <strong>8:00 AM – 4:00 PM (Mon–Fri)</strong></span>
                </div>
                <div class="hidden md:flex items-center space-x-1">
                    <svg class="w-3.5 h-3.5 text-pipra-gold-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                    <span>+234 803 123 4567</span>
                </div>
                <a href="{{ route('track') }}" class="text-pipra-gold-300 hover:text-white font-medium flex items-center space-x-1">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    <span>Track Application</span>
                </a>
            </div>
        </div>
    </header>

    <!-- 2. Main Navigation Bar -->
    <nav x-data="{ mobileMenuOpen: false }" class="bg-white border-b border-gray-200 sticky top-0 z-40 shadow-xs">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <!-- Agency Brand Logo -->
                <a href="{{ route('home') }}" class="flex items-center py-2" aria-label="PIPRA Home">
                    <img src="{{ asset('images/pipra-logo.svg') }}" alt="PIPRA Logo" class="h-12 w-auto">
                </a>

                <!-- Desktop Navigation Links -->
                <div class="hidden lg:flex items-center space-x-7 text-sm font-medium text-slate-700">
                    <!-- About Dropdown -->
                    <div x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false" class="relative">
                        <button class="flex items-center space-x-1 py-2 hover:text-pipra-800 transition">
                            <span>About PIPRA</span>
                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </button>
                        <div x-show="open" x-cloak class="absolute left-0 mt-0 w-64 bg-white border border-gray-100 shadow-xl rounded-b-lg py-2 z-50">
                            <a href="{{ route('about.mandate') }}" class="block px-4 py-2 hover:bg-pipra-50 hover:text-pipra-800 text-xs text-gray-700 font-medium">Mandate &amp; Enabling Law</a>
                            <a href="{{ route('about.leadership') }}" class="block px-4 py-2 hover:bg-pipra-50 hover:text-pipra-800 text-xs text-gray-700 font-medium">Leadership &amp; Governance</a>
                            <a href="{{ route('resources.index') }}?category=laws_acts" class="block px-4 py-2 hover:bg-pipra-50 hover:text-pipra-800 text-xs text-gray-700 font-medium">Laws &amp; Regulations</a>
                        </div>
                    </div>

                    <!-- Projects & PPP Dropdown -->
                    <div x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false" class="relative">
                        <button class="flex items-center space-x-1 py-2 hover:text-pipra-800 transition">
                            <span>Projects &amp; PPP</span>
                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </button>
                        <div x-show="open" x-cloak class="absolute left-0 mt-0 w-64 bg-white border border-gray-100 shadow-xl rounded-b-lg py-2 z-50">
                            <a href="{{ route('projects.index') }}" class="block px-4 py-2 hover:bg-pipra-50 hover:text-pipra-800 text-xs text-gray-700 font-medium">Project Pipeline Directory</a>
                            <a href="{{ route('ppp.framework') }}" class="block px-4 py-2 hover:bg-pipra-50 hover:text-pipra-800 text-xs text-gray-700 font-medium">PPP Policy &amp; 14-Stage Lifecycle</a>
                            <a href="{{ route('resources.index') }}?category=ppp_policies" class="block px-4 py-2 hover:bg-pipra-50 hover:text-pipra-800 text-xs text-gray-700 font-medium">PPP Disclosures &amp; Guidelines</a>
                            <a href="{{ route('resources.index') }}?category=pff_framework" class="block px-4 py-2 hover:bg-pipra-50 hover:text-pipra-800 text-xs text-gray-700 font-medium">Project Facilitation Fund (PFF)</a>
                        </div>
                    </div>

                    <!-- Invest in Plateau Dropdown -->
                    <div x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false" class="relative">
                        <button class="flex items-center space-x-1 py-2 hover:text-pipra-800 transition">
                            <span>Invest in Plateau</span>
                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </button>
                        <div x-show="open" x-cloak class="absolute left-0 mt-0 w-64 bg-white border border-gray-100 shadow-xl rounded-b-lg py-2 z-50">
                            <a href="{{ route('invest.why') }}" class="block px-4 py-2 hover:bg-pipra-50 hover:text-pipra-800 text-xs text-gray-700 font-medium">Why Plateau State</a>
                            <a href="{{ route('invest.sectors') }}" class="block px-4 py-2 hover:bg-pipra-50 hover:text-pipra-800 text-xs text-gray-700 font-medium">Priority Sectors</a>
                            <a href="{{ route('invest.enquiry') }}" class="block px-4 py-2 hover:bg-pipra-50 hover:text-pipra-800 text-xs text-gray-700 font-medium">Submit Investor Enquiry / EOI</a>
                        </div>
                    </div>

                    <!-- Regulatory Services Dropdown -->
                    <div x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false" class="relative">
                        <button class="flex items-center space-x-1 py-2 hover:text-pipra-800 transition">
                            <span>Regulatory Services</span>
                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </button>
                        <div x-show="open" x-cloak class="absolute left-0 mt-0 w-72 bg-white border border-gray-100 shadow-xl rounded-b-lg py-2 z-50">
                            <a href="{{ route('services.index') }}" class="block px-4 py-2 hover:bg-pipra-50 hover:text-pipra-800 text-xs text-gray-700 font-medium">Service Catalogue &amp; Standards</a>
                            <a href="{{ route('fees.index') }}" class="block px-4 py-2 hover:bg-pipra-50 hover:text-pipra-800 text-xs text-gray-700 font-medium">Approved Tariffs &amp; Fee Schedule</a>
                            <a href="{{ route('apply.start') }}" class="block px-4 py-2 hover:bg-pipra-50 hover:text-pipra-800 text-xs text-pipra-800 font-semibold">Apply for a Permit (Online)</a>
                            <a href="{{ route('track') }}" class="block px-4 py-2 hover:bg-pipra-50 hover:text-pipra-800 text-xs text-gray-700 font-medium">Track Application Status</a>
                            <a href="{{ route('verify.permit') }}" class="block px-4 py-2 hover:bg-pipra-50 hover:text-pipra-800 text-xs text-gray-700 font-medium">Verify Issued Permit (QR / Token)</a>
                        </div>
                    </div>

                    <!-- Resources -->
                    <a href="{{ route('resources.index') }}" class="hover:text-pipra-800 transition">Resources</a>

                    <!-- News -->
                    <a href="{{ route('news.index') }}" class="hover:text-pipra-800 transition">News</a>

                    <!-- Contact & Grievance -->
                    <a href="{{ route('contact') }}" class="hover:text-pipra-800 transition">Contact</a>
                </div>

                <!-- CTA Actions -->
                <div class="hidden lg:flex items-center space-x-3">
                    @auth
                        @if(auth()->user()->isStaff())
                            <a href="{{ route('staff.dashboard') }}" class="bg-pipra-900 hover:bg-pipra-800 text-white text-xs font-semibold px-4 py-2.5 rounded-md shadow-xs transition">
                                Staff Workspace
                            </a>
                        @else
                            <a href="{{ route('portal.dashboard') }}" class="bg-pipra-800 hover:bg-pipra-700 text-white text-xs font-semibold px-4 py-2.5 rounded-md shadow-xs transition">
                                Applicant Portal
                            </a>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="text-xs font-semibold text-pipra-900 hover:text-pipra-700 px-3 py-2">
                            Sign In
                        </a>
                        <a href="{{ route('apply.start') }}" class="bg-pipra-800 hover:bg-pipra-900 text-white text-xs font-semibold px-4 py-2.5 rounded-md shadow-xs border border-pipra-700 hover:border-pipra-900 transition flex items-center space-x-1.5">
                            <svg class="w-4 h-4 text-pipra-gold-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                            <span>Apply for a Permit</span>
                        </a>
                    @endauth
                </div>

                <!-- Mobile Menu Toggle Button -->
                <div class="lg:hidden flex items-center">
                    <button @click="mobileMenuOpen = !mobileMenuOpen" class="text-gray-700 hover:text-pipra-900 p-2 focus:outline-none">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Navigation Menu Dropdown -->
        <div x-show="mobileMenuOpen" x-cloak class="lg:hidden border-t border-gray-200 bg-white px-4 pt-2 pb-6 space-y-3">
            <a href="{{ route('home') }}" class="block py-2 text-sm font-semibold text-pipra-900">Home</a>
            <a href="{{ route('about.mandate') }}" class="block py-2 text-sm text-gray-700">About PIPRA &amp; Mandate</a>
            <a href="{{ route('projects.index') }}" class="block py-2 text-sm text-gray-700">PPP Project Pipeline</a>
            <a href="{{ route('ppp.framework') }}" class="block py-2 text-sm text-gray-700">PPP Policy &amp; Framework</a>
            <a href="{{ route('invest.why') }}" class="block py-2 text-sm text-gray-700">Invest in Plateau</a>
            <a href="{{ route('services.index') }}" class="block py-2 text-sm text-gray-700">Regulatory Services &amp; Tariffs</a>
            <a href="{{ route('resources.index') }}" class="block py-2 text-sm text-gray-700">Resource Library</a>
            <a href="{{ route('news.index') }}" class="block py-2 text-sm text-gray-700">News &amp; Updates</a>
            <a href="{{ route('contact') }}" class="block py-2 text-sm text-gray-700">Contact &amp; Grievance Redress</a>
            <div class="pt-4 border-t border-gray-100 flex flex-col space-y-2">
                <a href="{{ route('apply.start') }}" class="text-center bg-pipra-800 text-white py-2.5 rounded-md text-sm font-medium">Apply for a Permit</a>
                <a href="{{ route('track') }}" class="text-center border border-gray-300 py-2.5 rounded-md text-sm font-medium text-gray-700">Track Application</a>
                <a href="{{ route('login') }}" class="text-center text-sm font-medium text-pipra-800 py-2">Sign In to Portal</a>
            </div>
        </div>
    </nav>

    <!-- Main Content Slot -->
    <main class="flex-grow">
        @yield('main')
    </main>

    <!-- 3. Comprehensive Institutional Footer -->
    <footer class="bg-pipra-950 text-gray-300 border-t-4 border-pipra-gold-500 pt-14 pb-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-10 pb-12 border-b border-pipra-800">
                <!-- Col 1: Institutional Identity -->
                <div class="lg:col-span-2 space-y-4">
                    <div class="flex items-center space-x-3">
                        <img src="{{ asset('images/plsg.svg') }}" alt="Plateau State Coat of Arms" class="h-10 w-auto">
                        <div>
                            <span class="block text-white font-extrabold tracking-wider text-lg">PIPRA</span>
                            <span class="block text-pipra-gold-400 text-xs font-semibold tracking-wider">PLATEAU STATE INFRASTRUCTURE PROMOTION &amp; REGULATORY AGENCY</span>
                        </div>
                    </div>
                    <p class="text-sm text-gray-300 leading-relaxed pr-6">
                        Established under Part III, No. 15 of the Plateau State Infrastructure Promotion and Regulatory Agency Law 2017. Regulating utility infrastructure, standardizing right-of-way permissions, and structuring transparent public-private partnerships across Plateau State.
                    </p>
                    <div class="pt-2 text-xs space-y-1.5 text-gray-400">
                        <p class="flex items-start space-x-2">
                            <svg class="w-4 h-4 text-pipra-gold-400 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                            <span>PIPRA Headquarters, Governor's Office Complex, Little Rayfield, Jos, Plateau State, Nigeria.</span>
                        </p>
                        <p class="flex items-center space-x-2">
                            <svg class="w-4 h-4 text-pipra-gold-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                            <span>info@pipra.plateaustate.gov.ng</span>
                        </p>
                    </div>
                </div>

                <!-- Col 2: Regulatory Services -->
                <div>
                    <h3 class="text-white font-bold text-sm tracking-wider uppercase mb-4 text-pipra-gold-300">Regulatory Services</h3>
                    <ul class="space-y-2 text-sm">
                        <li><a href="{{ route('services.index') }}" class="hover:text-white transition">Fibre-Optic RoW Permits</a></li>
                        <li><a href="{{ route('services.index') }}" class="hover:text-white transition">Telecom Mast &amp; Tower Permits</a></li>
                        <li><a href="{{ route('services.index') }}" class="hover:text-white transition">Power Distribution RoW</a></li>
                        <li><a href="{{ route('services.index') }}" class="hover:text-white transition">Annual Audit &amp; Renewals</a></li>
                        <li><a href="{{ route('fees.index') }}" class="hover:text-white transition">Approved Fee Schedule</a></li>
                        <li><a href="{{ route('verify.permit') }}" class="hover:text-white transition">Permit Verification Portal</a></li>
                    </ul>
                </div>

                <!-- Col 3: PPP & Investment -->
                <div>
                    <h3 class="text-white font-bold text-sm tracking-wider uppercase mb-4 text-pipra-gold-300">PPP &amp; Investment</h3>
                    <ul class="space-y-2 text-sm">
                        <li><a href="{{ route('projects.index') }}" class="hover:text-white transition">PPP Project Pipeline</a></li>
                        <li><a href="{{ route('ppp.framework') }}" class="hover:text-white transition">14-Stage PPP Lifecycle</a></li>
                        <li><a href="{{ route('resources.index') }}?category=ppp_policies" class="hover:text-white transition">Public Project Disclosures</a></li>
                        <li><a href="{{ route('resources.index') }}?category=pff_framework" class="hover:text-white transition">Project Facilitation Fund</a></li>
                        <li><a href="{{ route('invest.why') }}" class="hover:text-white transition">Why Invest in Plateau</a></li>
                        <li><a href="{{ route('invest.enquiry') }}" class="hover:text-white transition">Submit Investor Enquiry</a></li>
                    </ul>
                </div>

                <!-- Col 4: Governance & Transparency -->
                <div>
                    <h3 class="text-white font-bold text-sm tracking-wider uppercase mb-4 text-pipra-gold-300">Transparency</h3>
                    <ul class="space-y-2 text-sm">
                        <li><a href="{{ route('about.mandate') }}" class="hover:text-white transition">Enabling Law (2017)</a></li>
                        <li><a href="{{ route('resources.index') }}" class="hover:text-white transition">Policy &amp; Guidelines Library</a></li>
                        <li><a href="{{ route('resources.index') }}?category=guidelines" class="hover:text-white transition">PIPRA SLA Citizen Charter</a></li>
                        <li><a href="{{ route('grievance') }}" class="hover:text-white transition">Grievance Redress (GRM)</a></li>
                        <li><a href="{{ route('news.index') }}" class="hover:text-white transition">Official Announcements</a></li>
                        <li><a href="{{ route('contact') }}" class="hover:text-white transition">Contact Directory</a></li>
                    </ul>
                </div>
            </div>

            <!-- Bottom Subfooter -->
            <div class="pt-8 flex flex-col sm:flex-row justify-between items-center text-xs text-gray-400 gap-4">
                <p>&copy; {{ date('Y') }} Plateau State Infrastructure Promotion and Regulatory Agency (PIPRA). All rights reserved.</p>
                <div class="flex items-center space-x-6">
                    <a href="{{ route('privacy') }}" class="hover:text-white">Privacy Notice</a>
                    <a href="{{ route('terms') }}" class="hover:text-white">Terms of Service</a>
                    <a href="{{ route('accessibility') }}" class="hover:text-white">Accessibility</a>
                    <a href="https://plateaustate.gov.ng" target="_blank" rel="noopener" class="text-pipra-gold-400 hover:text-pipra-gold-300 font-medium">Plateau State Official Portal &rarr;</a>
                </div>
            </div>
        </div>
    </footer>
</div>
@endsection
