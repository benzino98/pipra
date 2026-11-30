@extends('layouts.portal')

@section('title', 'Create Organisation Profile')
@section('page_title', 'Organisation Profile Setup')

@section('content')
<div class="max-w-3xl mx-auto">

    <div class="bg-blue-50 border border-blue-200 rounded-lg px-5 py-4 mb-6">
        <p class="text-sm font-semibold text-blue-900">Step 1: Organisation Details</p>
        <p class="text-xs text-blue-700 mt-1">
            All infrastructure permit applications must be submitted by a registered corporate entity.
            Please provide your company details as they appear on your CAC certificate.
        </p>
    </div>

    @if($hasOrg)
    <div class="bg-amber-50 border border-amber-200 rounded-lg px-5 py-4 mb-6">
        <p class="text-sm text-amber-800">
            Your account is already linked to an organisation.
            <a href="{{ route('portal.dashboard') }}" class="font-semibold underline">Return to dashboard</a>
        </p>
    </div>
    @endif

    <div class="bg-white rounded-xl border border-slate-200 shadow-xs p-8">
        <form method="POST" action="{{ route('portal.org.store') }}" class="space-y-6">
            @csrf

            {{-- Legal Name & CAC Number --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Legal/Registered Name <span class="text-red-500">*</span></label>
                    <input name="name" type="text" required value="{{ old('name') }}"
                        class="block w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm shadow-xs focus:outline-none focus:ring-2 focus:ring-pipra-600 @error('name') border-red-400 @enderror"
                        placeholder="Plateau Broadband Services Ltd">
                    @error('name')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">CAC Registration Number <span class="text-red-500">*</span></label>
                    <input name="rc_number" type="text" required value="{{ old('rc_number') }}"
                        class="block w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm shadow-xs focus:outline-none focus:ring-2 focus:ring-pipra-600 @error('rc_number') border-red-400 @enderror"
                        placeholder="RC-11223344">
                    @error('rc_number')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
            </div>

            {{-- TIN & Org Type --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Tax Identification Number (TIN)</label>
                    <input name="tin" type="text" value="{{ old('tin') }}"
                        class="block w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm shadow-xs focus:outline-none focus:ring-2 focus:ring-pipra-600"
                        placeholder="FIRS TIN (optional)">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Organisation Type <span class="text-red-500">*</span></label>
                    <select name="org_type" required
                        class="block w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm shadow-xs focus:outline-none focus:ring-2 focus:ring-pipra-600 @error('org_type') border-red-400 @enderror">
                        <option value="">Select type…</option>
                        <option value="telecom" {{ old('org_type') === 'telecom' ? 'selected' : '' }}>Telecommunications</option>
                        <option value="power" {{ old('org_type') === 'power' ? 'selected' : '' }}>Power / Energy</option>
                        <option value="construction" {{ old('org_type') === 'construction' ? 'selected' : '' }}>Construction / Civil Works</option>
                        <option value="logistics" {{ old('org_type') === 'logistics' ? 'selected' : '' }}>Logistics / Transport</option>
                        <option value="general" {{ old('org_type') === 'general' ? 'selected' : '' }}>General / Other</option>
                    </select>
                    @error('org_type')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
            </div>

            <hr class="border-slate-100">

            {{-- Contact Details --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Company Phone <span class="text-red-500">*</span></label>
                    <input name="phone" type="tel" required value="{{ old('phone') }}"
                        class="block w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm shadow-xs focus:outline-none focus:ring-2 focus:ring-pipra-600 @error('phone') border-red-400 @enderror"
                        placeholder="+234 800 000 0000">
                    @error('phone')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Company Email <span class="text-red-500">*</span></label>
                    <input name="email" type="email" required value="{{ old('email') }}"
                        class="block w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm shadow-xs focus:outline-none focus:ring-2 focus:ring-pipra-600 @error('email') border-red-400 @enderror"
                        placeholder="info@company.com">
                    @error('email')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
            </div>

            {{-- Address --}}
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Registered Address <span class="text-red-500">*</span></label>
                <textarea name="registered_address" required rows="2"
                    class="block w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm shadow-xs focus:outline-none focus:ring-2 focus:ring-pipra-600 @error('registered_address') border-red-400 @enderror"
                    placeholder="12 Zaria Road, Jos, Plateau State">{{ old('registered_address') }}</textarea>
                @error('registered_address')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">State <span class="text-red-500">*</span></label>
                <input name="state" type="text" required value="{{ old('state', 'Plateau State') }}"
                    class="block w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm shadow-xs focus:outline-none focus:ring-2 focus:ring-pipra-600 @error('state') border-red-400 @enderror"
                    placeholder="Plateau State">
                @error('state')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>

            <div class="pt-2">
                <button type="submit"
                    class="w-full bg-pipra-800 hover:bg-pipra-700 text-white font-semibold py-3 px-4 rounded-lg text-sm transition focus:outline-none focus:ring-2 focus:ring-pipra-600 focus:ring-offset-2">
                    Save Organisation Profile & Continue →
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
