@extends('layouts.public')

@section('title', 'Create Account — PIPRA Applicant Portal')

@section('main')
<div class="min-h-screen flex items-center justify-center bg-pipra-sand py-16 px-4">
    <div class="w-full max-w-lg">

        {{-- Logo / Branding --}}
        <div class="text-center mb-8">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-3 mb-4">
                <div class="w-10 h-10 bg-pipra-800 rounded-lg flex items-center justify-center">
                    <span class="text-white font-black text-sm">P</span>
                </div>
                <span class="text-pipra-900 font-black text-xl tracking-tight">PIPRA</span>
            </a>
            <h1 class="text-2xl font-bold text-pipra-charcoal">Create a corporate account</h1>
            <p class="text-sm text-pipra-muted mt-1">Register to submit right-of-way, mast, and infrastructure permit applications</p>
        </div>

        {{-- Card --}}
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-8">
            <form method="POST" action="{{ route('register.post') }}" class="space-y-5">
                @csrf

                {{-- Name & Phone side by side --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="name" class="block text-sm font-medium text-slate-700 mb-1">Full name <span class="text-red-500">*</span></label>
                        <input id="name" name="name" type="text" required value="{{ old('name') }}"
                            class="block w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm shadow-xs focus:outline-none focus:ring-2 focus:ring-pipra-600 @error('name') border-red-400 @enderror"
                            placeholder="Amina Ibrahim">
                        @error('name')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="phone" class="block text-sm font-medium text-slate-700 mb-1">Phone number <span class="text-red-500">*</span></label>
                        <input id="phone" name="phone" type="tel" required value="{{ old('phone') }}"
                            class="block w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm shadow-xs focus:outline-none focus:ring-2 focus:ring-pipra-600 @error('phone') border-red-400 @enderror"
                            placeholder="+234 800 000 0000">
                        @error('phone')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>
                </div>

                {{-- Email --}}
                <div>
                    <label for="email" class="block text-sm font-medium text-slate-700 mb-1">Work email address <span class="text-red-500">*</span></label>
                    <input id="email" name="email" type="email" required value="{{ old('email') }}"
                        class="block w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm shadow-xs focus:outline-none focus:ring-2 focus:ring-pipra-600 @error('email') border-red-400 @enderror"
                        placeholder="you@company.com">
                    @error('email')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>

                {{-- Password --}}
                <div>
                    <label for="password" class="block text-sm font-medium text-slate-700 mb-1">Password <span class="text-red-500">*</span></label>
                    <input id="password" name="password" type="password" required
                        class="block w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm shadow-xs focus:outline-none focus:ring-2 focus:ring-pipra-600 @error('password') border-red-400 @enderror"
                        placeholder="Minimum 8 chars, upper + lower + number">
                    @error('password')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>

                {{-- Confirm Password --}}
                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-slate-700 mb-1">Confirm password <span class="text-red-500">*</span></label>
                    <input id="password_confirmation" name="password_confirmation" type="password" required
                        class="block w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm shadow-xs focus:outline-none focus:ring-2 focus:ring-pipra-600"
                        placeholder="Re-enter password">
                </div>

                {{-- Terms --}}
                <div class="flex items-start gap-2">
                    <input id="terms" name="terms" type="checkbox" value="1" required
                        class="mt-0.5 rounded border-slate-300 text-pipra-600 focus:ring-pipra-500 @error('terms') border-red-400 @enderror">
                    <label for="terms" class="text-xs text-slate-600 leading-relaxed">
                        I accept the <a href="{{ route('terms') }}" class="text-pipra-600 hover:underline" target="_blank">Terms of Portal Use</a>
                        and <a href="{{ route('privacy') }}" class="text-pipra-600 hover:underline" target="_blank">Privacy Notice</a>.
                        I confirm I am an authorised representative of the company I will register.
                    </label>
                </div>
                @error('terms')<p class="text-xs text-red-600">{{ $message }}</p>@enderror

                <button type="submit"
                    class="w-full bg-pipra-800 hover:bg-pipra-700 text-white font-semibold py-2.5 px-4 rounded-lg text-sm transition focus:outline-none focus:ring-2 focus:ring-pipra-600 focus:ring-offset-2">
                    Create Account & Continue
                </button>
            </form>

            <div class="mt-6 pt-6 border-t border-slate-100 text-center">
                <p class="text-sm text-slate-600">
                    Already have an account?
                    <a href="{{ route('login') }}" class="text-pipra-600 font-semibold hover:text-pipra-700">Sign in</a>
                </p>
            </div>
        </div>

        <p class="mt-6 text-center text-xs text-slate-500">
            <a href="{{ route('home') }}" class="hover:text-pipra-700">← Back to PIPRA public site</a>
        </p>
    </div>
</div>
@endsection
