@extends('layouts.public')

@section('title', 'Sign In — PIPRA Applicant Portal')

@section('main')
<div class="min-h-screen flex items-center justify-center bg-pipra-sand py-16 px-4">
    <div class="w-full max-w-md">

        {{-- Logo / Branding --}}
        <div class="text-center mb-8">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-3 mb-4">
                <div class="w-10 h-10 bg-pipra-800 rounded-lg flex items-center justify-center">
                    <span class="text-white font-black text-sm">P</span>
                </div>
                <span class="text-pipra-900 font-black text-xl tracking-tight">PIPRA</span>
            </a>
            <h1 class="text-2xl font-bold text-pipra-charcoal">Sign in to your account</h1>
            <p class="text-sm text-pipra-muted mt-1">Access the applicant portal or staff back office</p>
        </div>

        {{-- Flash messages --}}
        @if(session('info'))
            <div class="mb-4 bg-blue-50 border border-blue-200 text-blue-800 rounded-lg px-4 py-3 text-sm">
                {{ session('info') }}
            </div>
        @endif
        @if(session('success'))
            <div class="mb-4 bg-green-50 border border-green-200 text-green-800 rounded-lg px-4 py-3 text-sm">
                {{ session('success') }}
            </div>
        @endif

        {{-- Card --}}
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-8">
            <form method="POST" action="{{ route('login.post') }}" class="space-y-5">
                @csrf

                <div>
                    <label for="email" class="block text-sm font-medium text-slate-700 mb-1">Email address</label>
                    <input
                        id="email" name="email" type="email" autocomplete="email" required
                        value="{{ old('email') }}"
                        class="block w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 shadow-xs placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-pipra-600 focus:border-pipra-600 @error('email') border-red-400 @enderror"
                        placeholder="you@company.com"
                    >
                    @error('email')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-slate-700 mb-1">Password</label>
                    <input
                        id="password" name="password" type="password" autocomplete="current-password" required
                        class="block w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 shadow-xs placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-pipra-600 focus:border-pipra-600 @error('password') border-red-400 @enderror"
                        placeholder="••••••••"
                    >
                    @error('password')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center justify-between">
                    <label class="flex items-center gap-2 text-sm text-slate-600">
                        <input type="checkbox" name="remember" class="rounded border-slate-300 text-pipra-600 focus:ring-pipra-500">
                        Remember me
                    </label>
                </div>

                <button type="submit"
                    class="w-full bg-pipra-800 hover:bg-pipra-700 text-white font-semibold py-2.5 px-4 rounded-lg text-sm transition focus:outline-none focus:ring-2 focus:ring-pipra-600 focus:ring-offset-2">
                    Sign in to Portal
                </button>
            </form>

            <div class="mt-6 pt-6 border-t border-slate-100 text-center">
                <p class="text-sm text-slate-600">
                    New to PIPRA?
                    <a href="{{ route('register') }}" class="text-pipra-600 font-semibold hover:text-pipra-700">Create an account</a>
                </p>
            </div>
        </div>

        {{-- Demo Credentials Box --}}
        <div class="mt-6 bg-amber-50 border border-amber-200 rounded-lg p-4 text-xs text-amber-900 space-y-1">
            <p class="font-bold text-amber-800 mb-2">🔑 Evaluation / Demo Credentials</p>
            <p><span class="font-semibold">Applicant:</span> lead.regulatory@plateaubroadband.ng / Operator@Demo2026</p>
            <p><span class="font-semibold">Staff Admin:</span> admin@pipra.plateaustate.gov.ng / Pipra@Secure2026</p>
            <p><span class="font-semibold">Director:</span> director.regulatory@pipra.plateaustate.gov.ng / Pipra@Secure2026</p>
        </div>

        <p class="mt-6 text-center text-xs text-slate-500">
            <a href="{{ route('home') }}" class="hover:text-pipra-700">← Back to PIPRA public site</a>
        </p>
    </div>
</div>
@endsection
