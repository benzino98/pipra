@extends('layouts.public')

@section('title', 'Privacy Notice — PIPRA Plateau State')

@section('main')
<div class="bg-pipra-950 text-white py-12 border-b border-pipra-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl font-extrabold text-white">Privacy Notice &amp; Data Protection</h1>
        <p class="text-xs text-gray-400 mt-1">Pursuant to the Nigeria Data Protection Act (NDPA) 2023</p>
    </div>
</div>

<div class="py-12 bg-pipra-sand">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white p-8 rounded-lg border border-slate-200 shadow-xs prose max-w-none text-xs sm:text-sm text-slate-700 space-y-4">
            <h2 class="text-base font-bold text-slate-900">1. Data Controller</h2>
            <p>The Plateau State Infrastructure Promotion and Regulatory Agency (PIPRA) processes personal and corporate information for the purpose of statutory permit evaluation, right-of-way compliance, and public-private partnership coordination.</p>

            <h2 class="text-base font-bold text-slate-900">2. Collection &amp; Use of KYC Information</h2>
            <p>We collect representative names, business email addresses, telephone numbers, and corporate registration documents solely for regulatory validation, fee assessments, and inspection communications.</p>

            <h2 class="text-base font-bold text-slate-900">3. Data Security &amp; Access Controls</h2>
            <p>Sensitive KYC documents, technical CAD drawings, and inspection photographs are stored in private, encrypted object vaults accessible only to authorized state technical reviewers.</p>
        </div>
    </div>
</div>
@endsection
