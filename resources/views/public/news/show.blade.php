@extends('layouts.public')

@section('title', $post->title . ' — Press Release | PIPRA')
@section('meta_description', $post->excerpt)

@section('main')
<div class="bg-pipra-950 text-white py-12 border-b border-pipra-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav class="flex items-center space-x-2 text-xs text-slate-400 mb-4">
            <a href="{{ route('home') }}" class="hover:text-white">Home</a>
            <span>&rsaquo;</span>
            <a href="{{ route('news.index') }}" class="hover:text-white">News</a>
            <span>&rsaquo;</span>
            <span class="text-pipra-gold-400 font-medium truncate max-w-sm">{{ $post->title }}</span>
        </nav>

        <span class="text-xs uppercase font-bold tracking-wider px-2.5 py-0.5 rounded bg-pipra-900 text-pipra-gold-300 border border-pipra-700">
            {{ $post->category }}
        </span>
        <h1 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-white mt-2 max-w-4xl leading-tight">{{ $post->title }}</h1>
        <p class="text-xs text-gray-400 mt-2">
            Published on {{ $post->published_at?->format('F d, Y') }} • Office of the Director-General
        </p>
    </div>
</div>

<div class="py-12 bg-pipra-sand">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            <div class="lg:col-span-8 bg-white p-8 rounded-lg border border-slate-200 shadow-xs space-y-6">
                @if($post->excerpt)
                    <div class="text-sm font-semibold text-slate-800 pb-4 border-b border-slate-100 leading-relaxed">
                        {{ $post->excerpt }}
                    </div>
                @endif

                <div class="prose max-w-none text-xs sm:text-sm text-slate-700 space-y-4 leading-relaxed whitespace-pre-line">
                    {{ $post->body }}
                </div>
            </div>

            <div class="lg:col-span-4 space-y-6">
                <div class="bg-white p-6 rounded-lg border border-slate-200 shadow-xs space-y-4">
                    <h3 class="text-sm font-bold text-slate-900 uppercase tracking-wider pb-3 border-b border-slate-100">
                        Recent Releases
                    </h3>
                    <div class="space-y-4">
                        @foreach($related as $rel)
                            <div>
                                <span class="text-[10px] text-slate-400 block">{{ $rel->published_at?->format('d M Y') }}</span>
                                <a href="{{ route('news.show', $rel->slug) }}" class="text-xs font-bold text-slate-800 hover:text-pipra-800 transition line-clamp-2">
                                    {{ $rel->title }}
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
