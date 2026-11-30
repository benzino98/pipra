@extends('layouts.public')

@section('title', 'Priority Investment Sectors — PIPRA Plateau State')
@section('meta_description', 'Explore prime private investment opportunities across telecoms, renewable energy, agro-industrial processing, solid minerals, and transport.')

@section('main')
<div class="bg-pipra-950 text-white py-12 border-b border-pipra-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <span class="text-xs font-bold text-pipra-gold-400 tracking-widest uppercase">Economic Blueprint</span>
        <h1 class="text-3xl font-extrabold text-white mt-1">Priority Investment Sectors</h1>
        <p class="text-sm text-gray-300 mt-2 max-w-3xl leading-relaxed">
            Targeted sectors where Plateau State offers exceptional comparative advantages, regulatory support, and structured public-private partnership pipelines.
        </p>
    </div>
</div>

<div class="py-12 bg-pipra-sand">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($sectors as $sec)
                <div class="bg-white p-6 rounded-lg border border-slate-200 shadow-xs flex flex-col justify-between hover:border-pipra-700 transition">
                    <div>
                        <span class="text-[10px] font-mono font-bold px-2 py-0.5 rounded bg-pipra-100 text-pipra-900 border border-pipra-200">
                            {{ $sec['code'] }}
                        </span>
                        <h3 class="text-base font-bold text-slate-900 mt-2 mb-2">{{ $sec['name'] }}</h3>
                        <p class="text-xs text-slate-600 leading-relaxed mb-4">
                            High-impact opportunities structured through transparent concessions, direct concessions, or joint-venture development agreements with Plateau State Government.
                        </p>
                    </div>

                    <div class="pt-4 border-t border-slate-100 flex items-center justify-between text-xs">
                        <a href="{{ route('projects.index') }}?sector={{ urlencode($sec['name']) }}" class="text-pipra-800 font-bold hover:underline">
                            View Pipeline &rarr;
                        </a>
                        <a href="{{ route('invest.enquiry') }}?sector={{ urlencode($sec['name']) }}" class="text-slate-500 hover:text-slate-900 font-medium">
                            Enquire
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
