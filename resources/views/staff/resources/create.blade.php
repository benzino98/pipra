@extends('layouts.staff')

@section('title', 'Upload New Resource')
@section('page_title', 'Upload Public Resource Document')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">

    <div class="flex items-center justify-between">
        <a href="{{ route('staff.resources.index') }}" class="text-xs text-slate-500 hover:text-slate-800 flex items-center gap-1 font-medium">
            ← Back to Resource Library Manager
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="p-6 bg-slate-900 text-white">
            <h1 class="text-lg font-bold">Upload Downloadable Public Resource</h1>
            <p class="text-xs text-slate-300 mt-1">
                Publish enabling legislation, PPP guidelines, PFF manuals, SLA charters, or official application templates.
            </p>
        </div>

        <form method="POST" action="{{ route('staff.resources.store') }}" enctype="multipart/form-data" class="p-6 sm:p-8 space-y-5">
            @csrf

            @if($errors->any())
                <div class="p-4 bg-red-50 border-l-4 border-red-500 rounded-r-lg text-xs text-red-700 space-y-1">
                    <p class="font-bold">Please correct the highlighted fields:</p>
                    <ul class="list-disc pl-4 space-y-0.5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Document Title *</label>
                <input type="text" name="title" value="{{ old('title') }}" required
                       placeholder="e.g. Plateau State Right-of-Way Technical Guidelines 2026"
                       class="w-full text-xs border-slate-300 rounded-lg shadow-xs focus:ring-pipra-500 focus:border-pipra-500">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="sm:col-span-1">
                    <label class="block text-xs font-bold text-slate-700 mb-1">Category *</label>
                    <select name="category" required class="w-full text-xs border-slate-300 rounded-lg shadow-xs focus:ring-pipra-500 focus:border-pipra-500">
                        <option value="">Select Category</option>
                        @foreach($categories as $key => $label)
                            <option value="{{ $key }}" {{ old('category') === $key ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Version *</label>
                    <input type="text" name="version" value="{{ old('version', '1.0') }}" required
                           placeholder="e.g. 2026.1"
                           class="w-full text-xs border-slate-300 rounded-lg shadow-xs focus:ring-pipra-500 focus:border-pipra-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Effective Date</label>
                    <input type="date" name="effective_date" value="{{ old('effective_date', now()->toDateString()) }}"
                           class="w-full text-xs border-slate-300 rounded-lg shadow-xs focus:ring-pipra-500 focus:border-pipra-500">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Summary / Scope Description</label>
                <textarea name="description" rows="4"
                          placeholder="Brief explanation of the document scope, statutory basis, and intended audience..."
                          class="w-full text-xs border-slate-300 rounded-lg shadow-xs focus:ring-pipra-500 focus:border-pipra-500">{{ old('description') }}</textarea>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1">Document File (PDF, DOC/DOCX, XLS/XLSX, CSV, ZIP — max 25MB) *</label>
                <input type="file" name="document_file" required
                       accept=".pdf,.doc,.docx,.xls,.xlsx,.csv,.zip"
                       class="w-full text-xs border border-slate-300 rounded-lg file:mr-3 file:py-2 file:px-3 file:rounded-l-lg file:border-0 file:text-xs file:font-bold file:bg-slate-100 file:text-slate-700 hover:file:bg-slate-200">
            </div>

            <div class="flex items-center gap-3 pt-2">
                <input type="checkbox" name="is_active" id="is_active" value="1"
                       {{ old('is_active', true) ? 'checked' : '' }}
                       class="rounded text-pipra-800 focus:ring-pipra-500 h-4 w-4">
                <label for="is_active" class="text-xs font-semibold text-slate-700">
                    Publish immediately to the public Resource &amp; Documentation Library (/resources)
                </label>
            </div>

            <div class="flex items-center justify-end gap-3 pt-6 border-t">
                <a href="{{ route('staff.resources.index') }}" class="px-4 py-2 border border-slate-300 text-xs font-bold rounded-lg text-slate-600 hover:bg-slate-50">
                    Cancel
                </a>
                <button type="submit" class="px-6 py-2 bg-pipra-800 hover:bg-pipra-700 text-white text-xs font-bold rounded-lg shadow-sm">
                    Upload &amp; Save Resource
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
