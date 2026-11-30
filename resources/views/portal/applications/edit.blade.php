@extends('layouts.portal')

@section('title', 'Edit Draft ' . $application->reference_number)
@section('page_title', 'Edit Application Draft')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    <div class="flex items-center justify-between">
        <a href="{{ route('portal.applications.index') }}" class="text-xs text-slate-500 hover:text-pipra-700 flex items-center gap-1 font-medium">
            &larr; Back to My Applications
        </a>
        <span class="text-xs font-mono px-2.5 py-1 bg-amber-100 text-amber-800 rounded font-bold">
            Status: Draft
        </span>
    </div>

    {{-- Application Header --}}
    <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-xs flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2">
                <span class="text-xs font-mono font-bold px-2.5 py-0.5 bg-pipra-100 text-pipra-800 rounded">
                    {{ $application->reference_number }}
                </span>
                <span class="text-xs text-slate-500">
                    {{ $application->service->name }}
                </span>
            </div>
            <h1 class="text-xl font-bold text-slate-900 mt-1">
                {{ $application->project_title }}
            </h1>
            <p class="text-xs text-slate-500 mt-0.5">
                Created: {{ $application->created_at->format('d M Y, h:i A') }} · Tracking Code: <strong class="font-mono text-slate-700">{{ $application->tracking_code }}</strong>
            </p>
        </div>
        <div class="text-right">
            <span class="text-[11px] uppercase tracking-wider text-slate-400 block">Estimated Fee</span>
            <span class="text-base font-black text-pipra-800">
                ₦{{ number_format($application->total_assessed_fee, 2) }}
            </span>
        </div>
    </div>

    {{-- Edit Form --}}
    <form method="POST" action="{{ route('portal.applications.update', $application) }}" class="space-y-6">
        @csrf
        @method('PUT')

        {{-- Basic Information & Location --}}
        <div class="bg-white rounded-xl border border-slate-200 p-6 sm:p-8 shadow-xs space-y-6">
            <h2 class="text-base font-bold text-slate-900 pb-2 border-b border-slate-100">
                1. Project & Location Details
            </h2>

            <div>
                <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">
                    Project Title <span class="text-red-500">*</span>
                </label>
                <input type="text" name="project_title" value="{{ old('project_title', $application->project_title) }}" required
                       class="w-full text-sm border-slate-300 rounded-lg shadow-xs focus:ring-pipra-500 focus:border-pipra-500">
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">
                        Plateau LGA <span class="text-red-500">*</span>
                    </label>
                    <select name="lga" required class="w-full text-sm border-slate-300 rounded-lg shadow-xs focus:ring-pipra-500 focus:border-pipra-500">
                        @foreach($lgas as $lga)
                            <option value="{{ $lga }}" {{ old('lga', $application->lga) === $lga ? 'selected' : '' }}>{{ $lga }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">
                        Corridor / Site Address <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="location_address" value="{{ old('location_address', $application->location_address) }}" required
                           class="w-full text-sm border-slate-300 rounded-lg shadow-xs focus:ring-pipra-500 focus:border-pipra-500">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">
                        GPS Latitude
                    </label>
                    <input type="number" step="any" name="coordinates_lat" value="{{ old('coordinates_lat', $application->coordinates_lat) }}"
                           class="w-full text-sm border-slate-300 rounded-lg shadow-xs focus:ring-pipra-500 focus:border-pipra-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">
                        GPS Longitude
                    </label>
                    <input type="number" step="any" name="coordinates_lng" value="{{ old('coordinates_lng', $application->coordinates_lng) }}"
                           class="w-full text-sm border-slate-300 rounded-lg shadow-xs focus:ring-pipra-500 focus:border-pipra-500">
                </div>
            </div>

            <div class="pt-4 border-t border-slate-100 grid grid-cols-1 sm:grid-cols-3 gap-4">
                @if(str_contains($application->service->code, 'FIB') || str_contains($application->service->code, 'ROW'))
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">
                        Linear Distance (Metres)
                    </label>
                    <input type="number" step="0.01" name="route_length_meters" value="{{ old('route_length_meters', $application->route_length_meters) }}"
                           class="w-full text-sm border-slate-300 rounded-lg shadow-xs focus:ring-pipra-500 focus:border-pipra-500">
                </div>
                @endif

                @if(str_contains($application->service->code, 'MAST'))
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">
                        Mast / Tower Count
                    </label>
                    <input type="number" name="mast_count" value="{{ old('mast_count', $application->mast_count ?? 1) }}" min="1"
                           class="w-full text-sm border-slate-300 rounded-lg shadow-xs focus:ring-pipra-500 focus:border-pipra-500">
                </div>
                @endif

                @if(str_contains($application->service->code, 'PWR') || str_contains($application->service->code, 'POLE'))
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">
                        Utility Pole Count
                    </label>
                    <input type="number" name="pole_count" value="{{ old('pole_count', $application->pole_count) }}" min="0"
                           class="w-full text-sm border-slate-300 rounded-lg shadow-xs focus:ring-pipra-500 focus:border-pipra-500">
                </div>
                @endif
            </div>
        </div>

        {{-- Technical Specifications --}}
        <div class="bg-white rounded-xl border border-slate-200 p-6 sm:p-8 shadow-xs space-y-6">
            <h2 class="text-base font-bold text-slate-900 pb-2 border-b border-slate-100">
                2. Technical Specifications
            </h2>

            @if(!empty($schema['steps']))
                @foreach($schema['steps'] as $schemaStep)
                    <div class="p-4 bg-slate-50 rounded-xl border border-slate-200 space-y-4">
                        <h3 class="text-xs font-bold text-slate-800 uppercase tracking-wider pb-2 border-b border-slate-200">
                            {{ $schemaStep['title'] }}
                        </h3>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            @foreach($schemaStep['fields'] ?? [] as $field)
                                @php
                                    $val = old("form_data.{$field['name']}", $application->form_data[$field['name']] ?? $field['default'] ?? '');
                                @endphp
                                <div class="{{ in_array($field['type'] ?? '', ['textarea', 'checkbox']) ? 'md:col-span-2' : '' }}">
                                    <label class="block text-xs font-semibold text-slate-700 mb-1">
                                        {{ $field['label'] }}
                                    </label>

                                    @if($field['type'] === 'textarea')
                                        <textarea name="form_data[{{ $field['name'] }}]" rows="3"
                                                  class="w-full text-sm border-slate-300 rounded-lg shadow-xs focus:ring-pipra-500 focus:border-pipra-500">{{ $val }}</textarea>
                                    @elseif($field['type'] === 'select')
                                        <select name="form_data[{{ $field['name'] }}]"
                                                class="w-full text-sm border-slate-300 rounded-lg shadow-xs focus:ring-pipra-500 focus:border-pipra-500">
                                            <option value="">-- Select option --</option>
                                            @foreach($field['options'] ?? [] as $opt)
                                                <option value="{{ $opt }}" {{ $val == $opt ? 'selected' : '' }}>{{ $opt }}</option>
                                            @endforeach
                                        </select>
                                    @elseif($field['type'] === 'checkbox')
                                        <label class="flex items-start gap-2.5 cursor-pointer mt-1">
                                            <input type="checkbox" name="form_data[{{ $field['name'] }}]" value="1"
                                                   {{ $val ? 'checked' : '' }}
                                                   class="rounded border-slate-300 text-pipra-600 focus:ring-pipra-500 mt-0.5">
                                            <span class="text-xs text-slate-700">{{ $field['text'] ?? $field['label'] }}</span>
                                        </label>
                                    @else
                                        <input type="{{ $field['type'] ?? 'text' }}" name="form_data[{{ $field['name'] }}]"
                                               value="{{ $val }}"
                                               class="w-full text-sm border-slate-300 rounded-lg shadow-xs focus:ring-pipra-500 focus:border-pipra-500">
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            @endif

            <div class="flex items-center justify-between pt-4 border-t border-slate-100">
                <button type="submit" name="action" value="save"
                        class="bg-slate-100 hover:bg-slate-200 text-slate-800 text-xs font-semibold px-5 py-2.5 rounded-lg border border-slate-300 transition">
                    💾 Save Draft Changes
                </button>
                <button type="submit" name="action" value="submit"
                        class="bg-pipra-800 hover:bg-pipra-700 text-white text-xs font-semibold px-6 py-2.5 rounded-lg transition shadow-xs">
                    🚀 Submit Application Now
                </button>
            </div>
        </div>
    </form>

    {{-- Document Vault for this Application --}}
    <div class="bg-white rounded-xl border border-slate-200 p-6 sm:p-8 shadow-xs space-y-6">
        <div class="flex items-center justify-between pb-2 border-b border-slate-100">
            <div>
                <h2 class="text-base font-bold text-slate-900">3. Supporting Documents Vault</h2>
                <p class="text-xs text-slate-500 mt-0.5">Attach technical drawings, environmental clearances, and certificates (Max 20MB per file).</p>
            </div>
            <span class="text-xs font-medium text-slate-600 bg-slate-100 px-3 py-1 rounded-full">
                {{ $application->documents->count() }} Attached
            </span>
        </div>

        {{-- Upload Form --}}
        <form method="POST" action="{{ route('portal.applications.documents.upload', $application) }}" enctype="multipart/form-data"
              class="p-4 bg-slate-50 rounded-xl border border-slate-200 grid grid-cols-1 sm:grid-cols-3 gap-3 items-end">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Document Category</label>
                <select name="document_type" required class="w-full text-xs border-slate-300 rounded-lg shadow-xs focus:ring-pipra-500 focus:border-pipra-500">
                    <option value="">-- Select Type --</option>
                    @foreach($application->service->requirements as $req)
                        <option value="{{ $req->document_type }}">{{ $req->name }}</option>
                    @endforeach
                    <option value="other">Other Technical Document</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Document Title / Label</label>
                <input type="text" name="title" required placeholder="e.g., As-Built Drawing Sheet 1"
                       class="w-full text-xs border-slate-300 rounded-lg shadow-xs focus:ring-pipra-500 focus:border-pipra-500">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">File (PDF, PNG, JPG, DWG, ZIP)</label>
                <input type="file" name="document_file" required
                       class="w-full text-xs file:mr-2 file:py-1.5 file:px-3 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-pipra-100 file:text-pipra-800 hover:file:bg-pipra-200">
            </div>
            <div class="sm:col-span-3 text-right">
                <button type="submit" class="bg-slate-800 hover:bg-slate-700 text-white text-xs font-semibold px-4 py-2 rounded-lg transition">
                    + Upload to Vault
                </button>
            </div>
        </form>

        {{-- Uploaded Documents List --}}
        <div class="divide-y divide-slate-100">
            @forelse($application->documents as $doc)
                <div class="py-3 flex items-center justify-between text-xs">
                    <div class="flex items-center gap-3">
                        <span class="text-base">📎</span>
                        <div>
                            <p class="font-bold text-slate-900">{{ $doc->title }}</p>
                            <p class="text-[11px] text-slate-400">
                                {{ $doc->original_name }} · {{ number_format($doc->file_size / 1024, 1) }} KB · {{ $doc->created_at->format('d M Y') }}
                            </p>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <a href="{{ route('portal.applications.documents.download', [$application, $doc]) }}"
                           class="text-pipra-700 hover:text-pipra-900 font-semibold">
                            Download
                        </a>
                        <form method="POST" action="{{ route('portal.applications.documents.delete', [$application, $doc]) }}"
                              onsubmit="return confirm('Remove this document?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-500 hover:text-red-700 font-semibold">
                                Delete
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <p class="text-xs text-slate-400 text-center py-4">No documents uploaded yet. Please attach the mandatory items listed above.</p>
            @endforelse
        </div>
    </div>

</div>
@endsection
