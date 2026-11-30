<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acknowledgement Slip — {{ $application->reference_number }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,600,700,800,900&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css'])
    <style>
        @media print {
            body { background: white; }
            .no-print { display: none !important; }
            .print-border { border: 2px solid #0b2e1e !important; }
        }
    </style>
</head>
<body class="bg-slate-100 font-sans text-slate-900 min-h-screen py-8 px-4 sm:px-6">

<div class="max-w-3xl mx-auto space-y-4">

    {{-- Top Action Bar (hidden on print) --}}
    <div class="no-print flex items-center justify-between bg-white p-4 rounded-xl border border-slate-200 shadow-xs">
        <a href="{{ route('portal.applications.show', $application) }}" class="text-xs font-semibold text-slate-600 hover:text-pipra-800">
            &larr; Return to Application
        </a>
        <button onclick="window.print()" class="bg-pipra-800 hover:bg-pipra-700 text-white text-xs font-bold px-4 py-2 rounded-lg transition flex items-center gap-2">
            <span>🖨</span> Print / Save as PDF
        </button>
    </div>

    {{-- Formal Document Slip --}}
    <div class="bg-white p-8 sm:p-10 rounded-2xl shadow-sm border border-slate-300 print-border relative">

        {{-- Watermark background --}}
        <div class="absolute inset-0 flex items-center justify-center opacity-[0.03] pointer-events-none select-none">
            <span class="text-8xl font-black text-pipra-900 uppercase">PIPRA</span>
        </div>

        {{-- Formal Letterhead --}}
        <div class="text-center pb-6 border-b-2 border-pipra-900">
            <div class="flex items-center justify-center gap-3 mb-2">
                <div class="w-12 h-12 bg-pipra-900 rounded-lg flex items-center justify-center">
                    <span class="text-white font-black text-xl">P</span>
                </div>
            </div>
            <h2 class="text-xs font-extrabold uppercase tracking-widest text-slate-600">
                Plateau State Government of Nigeria
            </h2>
            <h1 class="text-lg sm:text-xl font-black text-pipra-900 uppercase tracking-tight mt-0.5">
                Plateau State Infrastructure Promotion and Regulatory Agency
            </h1>
            <p class="text-[11px] text-slate-500 mt-1">
                Established under the PIPRA Law 2017 · Apex Infrastructure Coordination & Permitting Authority
            </p>
            <div class="mt-3 inline-block bg-pipra-900 text-white text-[11px] font-bold uppercase tracking-widest px-4 py-1 rounded-full">
                Statutory Application Lodgement Acknowledgement
            </div>
        </div>

        {{-- Reference Number & Barcode Strip --}}
        <div class="my-6 p-4 bg-slate-50 rounded-xl border border-slate-200 flex flex-col sm:flex-row items-center justify-between gap-4">
            <div>
                <span class="text-[10px] font-semibold text-slate-400 uppercase tracking-wider block">Official Application Reference</span>
                <span class="text-lg font-mono font-black text-pipra-900 tracking-tight">{{ $application->reference_number }}</span>
            </div>
            <div class="text-center sm:text-right">
                <span class="text-[10px] font-semibold text-slate-400 uppercase tracking-wider block">Public Verification Code</span>
                <span class="text-sm font-mono font-bold text-slate-700">{{ $application->tracking_code }}</span>
            </div>
        </div>

        {{-- Details Grid --}}
        <div class="space-y-6 text-xs">

            {{-- 1. Applicant Entity --}}
            <div>
                <h3 class="font-bold text-slate-800 uppercase tracking-wider text-[11px] pb-1 border-b border-slate-200 mb-3">
                    1. Applicant Corporate Entity
                </h3>
                <dl class="grid grid-cols-2 gap-3">
                    <div>
                        <dt class="text-slate-500 font-medium">Registered Entity Name</dt>
                        <dd class="font-bold text-slate-900">{{ $application->organisation->name }}</dd>
                    </div>
                    <div>
                        <dt class="text-slate-500 font-medium">Corporate Registration (CAC)</dt>
                        <dd class="font-bold text-slate-900">{{ $application->organisation->rc_number ?? '—' }}</dd>
                    </div>
                    <div>
                        <dt class="text-slate-500 font-medium">Lodging Authorised Officer</dt>
                        <dd class="font-bold text-slate-900">{{ $application->user->name }} ({{ $application->user->email }})</dd>
                    </div>
                    <div>
                        <dt class="text-slate-500 font-medium">Lodgement Date & Timestamp</dt>
                        <dd class="font-bold text-slate-900">
                            {{ $application->submitted_at ? $application->submitted_at->format('d M Y, h:i A') : $application->created_at->format('d M Y, h:i A') }}
                        </dd>
                    </div>
                </dl>
            </div>

            {{-- 2. Infrastructure Scope --}}
            <div>
                <h3 class="font-bold text-slate-800 uppercase tracking-wider text-[11px] pb-1 border-b border-slate-200 mb-3">
                    2. Infrastructure Permit Scope & Location
                </h3>
                <dl class="grid grid-cols-2 gap-3">
                    <div>
                        <dt class="text-slate-500 font-medium">Regulatory Service</dt>
                        <dd class="font-bold text-slate-900">{{ $application->service->name }} ({{ $application->service->code }})</dd>
                    </div>
                    <div>
                        <dt class="text-slate-500 font-medium">Statutory SLA Target</dt>
                        <dd class="font-bold text-emerald-700">{{ $application->service->target_sla_days }} Working Days Guarantee</dd>
                    </div>
                    <div class="col-span-2">
                        <dt class="text-slate-500 font-medium">Project Title</dt>
                        <dd class="font-bold text-slate-900">{{ $application->project_title }}</dd>
                    </div>
                    <div>
                        <dt class="text-slate-500 font-medium">Plateau State LGA</dt>
                        <dd class="font-bold text-slate-900">{{ $application->lga ?? 'Plateau State' }}</dd>
                    </div>
                    <div>
                        <dt class="text-slate-500 font-medium">Corridor / Site Address</dt>
                        <dd class="font-bold text-slate-900">{{ $application->location_address ?? '—' }}</dd>
                    </div>
                    @if($application->route_length_meters)
                    <div>
                        <dt class="text-slate-500 font-medium">Declared Linear Distance</dt>
                        <dd class="font-bold text-slate-900">{{ number_format($application->route_length_meters, 2) }} Metres</dd>
                    </div>
                    @endif
                    @if($application->coordinates_lat && $application->coordinates_lng)
                    <div>
                        <dt class="text-slate-500 font-medium">GPS Geolocation</dt>
                        <dd class="font-mono font-bold text-slate-900">{{ $application->coordinates_lat }}, {{ $application->coordinates_lng }}</dd>
                    </div>
                    @endif
                </dl>
            </div>

            {{-- 3. Financial Assessment --}}
            <div>
                <h3 class="font-bold text-slate-800 uppercase tracking-wider text-[11px] pb-1 border-b border-slate-200 mb-3">
                    3. Statutory Tariff Assessment
                </h3>
                <div class="flex items-center justify-between p-3 bg-slate-50 rounded-lg">
                    <div>
                        <p class="font-medium text-slate-600">Assessed Regulatory Tariff Total</p>
                        <p class="text-[11px] text-slate-400">Pursuant to approved Executive Council Gazette Schedule</p>
                    </div>
                    <div class="text-right">
                        <span class="text-base font-black text-pipra-900">₦{{ number_format($application->total_assessed_fee, 2) }}</span>
                        <span class="block text-[10px] font-bold uppercase {{ $application->payment_status === 'paid' ? 'text-green-700' : 'text-amber-700' }}">
                            {{ ucfirst($application->payment_status) }}
                        </span>
                    </div>
                </div>
            </div>

        </div>

        {{-- Statutory Notice & Footer --}}
        <div class="mt-8 pt-6 border-t border-slate-200 text-[10px] text-slate-500 space-y-2">
            <p class="leading-relaxed">
                <strong>Statutory Notice:</strong> This acknowledgement confirms official receipt and entry into the PIPRA Regulatory Intake Queue. In accordance with the Plateau State Infrastructure Regulatory Service Charter, completeness screening and technical routing commence immediately on the next official working day.
            </p>
            <div class="flex justify-between items-end pt-4">
                <div>
                    <p>Track Online: <a href="{{ route('track', ['ref' => $application->reference_number]) }}" class="text-pipra-700 font-semibold underline">{{ route('track') }}</a></p>
                    <p class="text-slate-400">Generated on {{ now()->format('d M Y, h:i:s A') }} · Official Electronic Record</p>
                </div>
                <div class="text-center">
                    <div class="w-32 border-b border-slate-400 pb-1 mb-1 font-serif italic text-slate-700">
                        PIPRA Intake Desk
                    </div>
                    <span class="text-[9px] uppercase tracking-wider text-slate-400">Authorized Electronic Stamp</span>
                </div>
            </div>
        </div>

    </div>

</div>

</body>
</html>
