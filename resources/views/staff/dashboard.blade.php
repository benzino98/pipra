@extends('layouts.portal')

@section('title', 'Staff Dashboard')
@section('page_title', 'Staff Back Office')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="bg-white rounded-xl border border-slate-200 shadow-xs p-8 text-center">
        <div class="text-6xl mb-4">🏛</div>
        <h1 class="text-2xl font-bold text-pipra-900">Staff Back Office</h1>
        <p class="text-slate-500 mt-2">Application queues, reviews, inspections and approvals — built in Stage 5.</p>
        <div class="mt-6 flex justify-center gap-4">
            <a href="{{ route('home') }}" class="text-sm text-pipra-600 hover:underline">Public Website</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="text-sm text-red-500 hover:underline">Sign out</button>
            </form>
        </div>
    </div>
</div>
@endsection
