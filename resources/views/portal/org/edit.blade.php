@extends('layouts.portal')

@section('title', 'Edit Organisation — ' . $organisation->name)
@section('page_title', 'Edit Organisation Profile')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="bg-white rounded-xl border border-slate-200 shadow-xs p-8">
        <form method="POST" action="{{ route('portal.org.update', $organisation) }}" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Legal Name <span class="text-red-500">*</span></label>
                    <input name="name" type="text" required value="{{ old('name', $organisation->name) }}"
                        class="block w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm shadow-xs focus:outline-none focus:ring-2 focus:ring-pipra-600 @error('name') border-red-400 @enderror">
                    @error('name')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Tax ID (TIN)</label>
                    <input name="tin" type="text" value="{{ old('tin', $organisation->tin) }}"
                        class="block w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm shadow-xs focus:outline-none focus:ring-2 focus:ring-pipra-600">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Organisation Type <span class="text-red-500">*</span></label>
                <select name="org_type" required
                    class="block w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm shadow-xs focus:outline-none focus:ring-2 focus:ring-pipra-600">
                    @foreach(['telecom' => 'Telecommunications', 'power' => 'Power / Energy', 'construction' => 'Construction / Civil Works', 'logistics' => 'Logistics / Transport', 'general' => 'General / Other'] as $val => $lbl)
                        <option value="{{ $val }}" {{ old('org_type', $organisation->org_type) === $val ? 'selected' : '' }}>{{ $lbl }}</option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Phone <span class="text-red-500">*</span></label>
                    <input name="phone" type="tel" required value="{{ old('phone', $organisation->phone) }}"
                        class="block w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm shadow-xs focus:outline-none focus:ring-2 focus:ring-pipra-600">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Email <span class="text-red-500">*</span></label>
                    <input name="email" type="email" required value="{{ old('email', $organisation->email) }}"
                        class="block w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm shadow-xs focus:outline-none focus:ring-2 focus:ring-pipra-600">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Registered Address <span class="text-red-500">*</span></label>
                <textarea name="registered_address" required rows="2"
                    class="block w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm shadow-xs focus:outline-none focus:ring-2 focus:ring-pipra-600">{{ old('registered_address', $organisation->registered_address) }}</textarea>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">State <span class="text-red-500">*</span></label>
                <input name="state" type="text" required value="{{ old('state', $organisation->state) }}"
                    class="block w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm shadow-xs focus:outline-none focus:ring-2 focus:ring-pipra-600">
            </div>

            <div class="flex items-center gap-3 pt-2">
                <button type="submit"
                    class="bg-pipra-800 hover:bg-pipra-700 text-white font-semibold py-2.5 px-6 rounded-lg text-sm transition">
                    Save Changes
                </button>
                <a href="{{ route('portal.org.show', $organisation) }}"
                   class="text-sm text-slate-600 hover:text-slate-800">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
