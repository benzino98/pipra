@extends('layouts.public')

@section('title', 'Accessibility Statement — PIPRA Plateau State')

@section('main')
<div class="bg-pipra-950 text-white py-12 border-b border-pipra-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl font-extrabold text-white">Accessibility Commitment</h1>
    </div>
</div>

<div class="py-12 bg-pipra-sand">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white p-8 rounded-lg border border-slate-200 shadow-xs prose max-w-none text-xs sm:text-sm text-slate-700 space-y-4">
            <h2 class="text-base font-bold text-slate-900">WCAG 2.2 AA Compliance Target</h2>
            <p>PIPRA is committed to ensuring our digital services are accessible to all citizens, developers, and investors regardless of disability, assistive technologies, or bandwidth limitations.</p>
            <p>Our templates utilize semantic HTML5 landmarks, responsive high-contrast typography, accessible color ratios, and keyboard navigation.</p>
        </div>
    </div>
</div>
@endsection
