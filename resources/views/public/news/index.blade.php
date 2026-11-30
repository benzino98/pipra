@extends('layouts.public')

@section('title', 'News & Official Announcements — PIPRA Plateau State')
@section('meta_description', 'Latest official updates, press releases, tender announcements, and Executive Council infrastructure decisions from PIPRA Plateau State.')

@section('main')
<div class="bg-pipra-950 text-white py-12 border-b border-pipra-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <span class="text-xs font-bold text-pipra-gold-400 tracking-widest uppercase">Communications &amp; Media</span>
        <h1 class="text-3xl font-extrabold text-white mt-1">News &amp; Official Press Releases</h1>
        <p class="text-sm text-gray-300 mt-2 max-w-3xl leading-relaxed">
            Stay informed with verified institutional announcements, regulatory circulars, and infrastructure milestone reports.
        </p>
    </div>
</div>

<div class="py-12 bg-pipra-sand">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($posts as $post)
                <div class="bg-white rounded-lg border border-slate-200 p-6 flex flex-col justify-between hover:shadow-md transition">
                    <div>
                        <div class="flex items-center space-x-2 text-xs text-slate-500 mb-2">
                            <span class="font-bold text-pipra-800">{{ $post->category }}</span>
                            <span>•</span>
                            <span>{{ $post->published_at?->format('d M Y') }}</span>
                        </div>
                        <h2 class="text-base font-bold text-slate-900 mb-2 leading-snug">
                            <a href="{{ route('news.show', $post->slug) }}" class="hover:text-pipra-800 transition">
                                {{ $post->title }}
                            </a>
                        </h2>
                        <p class="text-xs text-slate-600 line-clamp-3 mb-4 leading-relaxed">{{ $post->excerpt }}</p>
                    </div>

                    <div class="pt-4 border-t border-slate-100 flex items-center justify-between text-xs">
                        <span class="text-slate-400">By PIPRA Media Desk</span>
                        <a href="{{ route('news.show', $post->slug) }}" class="font-bold text-pipra-800 hover:text-pipra-900">
                            Read Full Release &rarr;
                        </a>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-8">
            {{ $posts->links() }}
        </div>
    </div>
</div>
@endsection
