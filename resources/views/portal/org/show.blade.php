@extends('layouts.portal')

@section('title', $organisation->name . ' — Organisation Profile')
@section('page_title', 'Organisation Profile')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">

    {{-- Header Card --}}
    <div class="bg-white rounded-xl border border-slate-200 shadow-xs p-6 flex flex-col sm:flex-row sm:items-start gap-4 justify-between">
        <div>
            <h1 class="text-xl font-bold text-slate-900">{{ $organisation->name }}</h1>
            <div class="flex flex-wrap gap-2 mt-3">
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-slate-100 text-slate-700">
                    CAC: {{ $organisation->rc_number ?? '—' }}
                </span>
                @php $kycStatus = $organisation->kyc_status; @endphp
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                    {{ $kycStatus === 'approved' ? 'bg-green-100 text-green-800' : ($kycStatus === 'rejected' ? 'bg-red-100 text-red-800' : 'bg-amber-100 text-amber-800') }}">
                    KYC: {{ ucwords(str_replace('_', ' ', $kycStatus)) }}
                </span>
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                    {{ ucfirst($organisation->org_type) }}
                </span>
            </div>
        </div>
        <a href="{{ route('portal.org.edit', $organisation) }}"
            class="inline-flex items-center gap-2 bg-pipra-800 text-white text-sm font-semibold px-4 py-2 rounded-lg hover:bg-pipra-700 transition whitespace-nowrap">
            ✏ Edit Profile
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Details --}}
        <div class="lg:col-span-2 space-y-4">
            <div class="bg-white rounded-xl border border-slate-200 shadow-xs p-6">
                <h2 class="text-sm font-bold text-slate-800 mb-4 pb-2 border-b border-slate-100">Company Information</h2>
                <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                    <div><dt class="text-slate-500 text-xs font-medium uppercase tracking-wide">Legal Name</dt><dd class="mt-1 text-slate-900">{{ $organisation->name }}</dd></div>
                    <div><dt class="text-slate-500 text-xs font-medium uppercase tracking-wide">CAC Number</dt><dd class="mt-1 text-slate-900">{{ $organisation->rc_number ?? '—' }}</dd></div>
                    <div><dt class="text-slate-500 text-xs font-medium uppercase tracking-wide">Tax ID (TIN)</dt><dd class="mt-1 text-slate-900">{{ $organisation->tin ?: '—' }}</dd></div>
                    <div><dt class="text-slate-500 text-xs font-medium uppercase tracking-wide">Type</dt><dd class="mt-1 text-slate-900">{{ ucfirst($organisation->org_type) }}</dd></div>
                    <div><dt class="text-slate-500 text-xs font-medium uppercase tracking-wide">Phone</dt><dd class="mt-1 text-slate-900">{{ $organisation->phone }}</dd></div>
                    <div><dt class="text-slate-500 text-xs font-medium uppercase tracking-wide">Email</dt><dd class="mt-1 text-slate-900">{{ $organisation->email }}</dd></div>
                    <div class="sm:col-span-2"><dt class="text-slate-500 text-xs font-medium uppercase tracking-wide">Registered Address</dt><dd class="mt-1 text-slate-900">{{ $organisation->registered_address }}</dd></div>
                    <div><dt class="text-slate-500 text-xs font-medium uppercase tracking-wide">State</dt><dd class="mt-1 text-slate-900">{{ $organisation->state }}</dd></div>
                    <div><dt class="text-slate-500 text-xs font-medium uppercase tracking-wide">Status</dt><dd class="mt-1 text-slate-900">{{ ucfirst($organisation->status) }}</dd></div>
                </dl>
            </div>

            {{-- KYC Documents --}}
            <div class="bg-white rounded-xl border border-slate-200 shadow-xs">
                <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                    <h2 class="text-sm font-bold text-slate-800">KYC Documents</h2>
                    <span class="text-xs text-slate-500">{{ $kycDocuments->count() }} uploaded</span>
                </div>

                {{-- Upload form --}}
                <div class="px-6 py-4 bg-slate-50 border-b border-slate-100">
                    <form method="POST" action="{{ route('portal.org.kyc.upload', $organisation) }}" enctype="multipart/form-data"
                          class="flex flex-wrap gap-3 items-end">
                        @csrf
                        <div class="flex-1 min-w-40">
                            <label class="block text-xs font-medium text-slate-600 mb-1">Document type</label>
                            <select name="document_type" required
                                class="block w-full rounded-lg border border-slate-300 px-3 py-2 text-xs focus:outline-none focus:ring-2 focus:ring-pipra-600">
                                <option value="">Select…</option>
                                <option value="cac_certificate">CAC Certificate of Incorporation</option>
                                <option value="memorandum">Memorandum & Articles</option>
                                <option value="tax_clearance">Tax Clearance Certificate</option>
                                <option value="utility_bill">Utility Bill / Proof of Address</option>
                                <option value="director_id">Director's ID</option>
                                <option value="company_profile">Company Profile</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                        <div class="flex-1 min-w-40">
                            <label class="block text-xs font-medium text-slate-600 mb-1">File (PDF/JPG/PNG, max 10MB)</label>
                            <input name="document_file" type="file" required accept=".pdf,.jpg,.jpeg,.png"
                                class="block w-full text-xs text-slate-600">
                        </div>
                        <button type="submit"
                            class="bg-pipra-800 text-white text-xs font-semibold px-4 py-2 rounded-lg hover:bg-pipra-700 transition whitespace-nowrap">
                            Upload Document
                        </button>
                    </form>
                    @error('document_file')<p class="mt-2 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>

                {{-- Document list --}}
                @if($kycDocuments->isEmpty())
                <div class="px-6 py-8 text-center">
                    <p class="text-sm text-slate-500">No KYC documents uploaded yet. Please upload your CAC Certificate to begin the verification process.</p>
                </div>
                @else
                <div class="divide-y divide-slate-100">
                    @foreach($kycDocuments as $doc)
                    <div class="px-6 py-4 flex items-center justify-between gap-4">
                        <div class="min-w-0">
                            <p class="text-sm font-medium text-slate-800">{{ $doc->title }}</p>
                            <p class="text-xs text-slate-500 truncate">{{ $doc->original_name }} · {{ number_format($doc->file_size / 1024, 0) }} KB</p>
                            <p class="text-xs text-slate-400">Uploaded {{ $doc->created_at->format('d M Y') }}</p>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium
                                {{ $doc->status === 'verified' ? 'bg-green-100 text-green-700' : ($doc->status === 'rejected' ? 'bg-red-100 text-red-700' : 'bg-amber-100 text-amber-700') }}">
                                {{ ucfirst($doc->status) }}
                            </span>
                            <a href="{{ route('portal.org.kyc.download', [$organisation, $doc]) }}"
                               class="text-xs text-pipra-600 hover:text-pipra-700 font-medium">Download</a>
                        </div>
                    </div>
                    @endforeach
                </div>
                @endif
            </div>
        </div>

        {{-- Sidebar --}}
        <div class="space-y-4">
            {{-- Team Members --}}
            <div class="bg-white rounded-xl border border-slate-200 shadow-xs p-5">
                <h2 class="text-sm font-bold text-slate-800 mb-3">Team Members</h2>
                <div class="space-y-3">
                    @forelse($organisation->users as $member)
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 bg-pipra-100 rounded-full flex items-center justify-center text-xs font-bold text-pipra-700">
                            {{ strtoupper(substr($member->name, 0, 1)) }}
                        </div>
                        <div class="min-w-0">
                            <p class="text-xs font-medium text-slate-800 truncate">{{ $member->name }}</p>
                            <p class="text-xs text-slate-400">{{ ucfirst($member->pivot->role ?? 'member') }}</p>
                        </div>
                    </div>
                    @empty
                    <p class="text-xs text-slate-500">No members.</p>
                    @endforelse
                </div>
            </div>

            {{-- KYC checklist --}}
            <div class="bg-white rounded-xl border border-slate-200 shadow-xs p-5">
                <h2 class="text-sm font-bold text-slate-800 mb-3">KYC Checklist</h2>
                @php
                    $uploadedTypes = $kycDocuments->pluck('document_type')->toArray();
                    $required = ['cac_certificate' => 'CAC Certificate', 'tax_clearance' => 'Tax Clearance', 'director_id' => "Director's ID"];
                @endphp
                <div class="space-y-2">
                    @foreach($required as $type => $label)
                    <div class="flex items-center gap-2 text-xs">
                        @if(in_array($type, $uploadedTypes))
                            <span class="text-green-500">✓</span>
                            <span class="text-green-700 font-medium">{{ $label }}</span>
                        @else
                            <span class="text-slate-300">○</span>
                            <span class="text-slate-500">{{ $label }}</span>
                        @endif
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- Quick links --}}
            <div class="bg-white rounded-xl border border-slate-200 shadow-xs p-5">
                <h2 class="text-sm font-bold text-slate-800 mb-3">Quick Links</h2>
                <div class="space-y-2">
                    <a href="{{ route('portal.dashboard') }}" class="flex items-center gap-2 text-sm text-pipra-600 hover:text-pipra-700">⊞ Dashboard</a>
                    <a href="{{ route('apply.start') }}" class="flex items-center gap-2 text-sm text-pipra-600 hover:text-pipra-700">＋ New Application</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
