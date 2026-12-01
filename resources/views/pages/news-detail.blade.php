@extends('layouts.app')

@section('title', $article->title . ' | DIARAX')
@section('meta_description', $article->summary ?? $article->title)

@section('content')
<!-- Breadcrumbs -->
<div class="bg-slate-50 border-b border-slate-200 text-xs py-2.5">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav class="flex items-center space-x-2 text-slate-500">
            <a href="{{ route('home') }}" class="hover:text-blue-700">Home</a>
            <span>/</span>
            <a href="{{ route('news.gallery') }}" class="hover:text-blue-700">News &amp; Gallery</a>
            <span>/</span>
            <span class="text-slate-800 font-semibold truncate">{{ $article->title }}</span>
        </nav>
    </div>
</div>

<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-8">
    <article class="bg-white rounded-3xl border border-slate-200 shadow-xs overflow-hidden">
        @if($article->image)
            <div class="w-full bg-slate-50 border-b border-slate-100 flex items-center justify-center p-4 sm:p-6" style="max-height: 460px;">
                <img src="{{ $article->image }}" alt="{{ $article->title }}" class="max-w-full max-h-96 object-contain rounded-xl">
            </div>
        @endif

        <div class="p-6 sm:p-10 space-y-5">
            <div class="flex flex-wrap items-center gap-3 text-xs">
                <span class="px-3 py-1 rounded-full font-bold uppercase tracking-wider bg-blue-50 text-blue-700 border border-blue-100">
                    {{ $article->category }}
                </span>
                @if($article->event_date)
                    <span class="text-slate-500 font-semibold">
                        {{ $article->event_date->format('F d, Y') }}
                    </span>
                @endif
                @if($article->location)
                    <span class="text-slate-500">
                        &bull; {{ $article->location }}
                    </span>
                @endif
            </div>

            <h1 class="font-heading text-2xl sm:text-3xl font-extrabold text-slate-900 leading-tight">
                {{ $article->title }}
            </h1>

            @if($article->summary)
                <p class="text-sm sm:text-base font-medium text-slate-600 leading-relaxed border-l-4 border-blue-600 pl-4 bg-slate-50/70 py-2 rounded-r-xl">
                    {{ $article->summary }}
                </p>
            @endif

            @if($article->content)
                <div class="prose max-w-none text-slate-700 text-sm leading-relaxed whitespace-pre-line pt-2">
                    {{ $article->content }}
                </div>
            @endif

            <div class="pt-6 border-t border-slate-100 flex items-center justify-between">
                <a href="{{ route('news.gallery') }}" class="text-xs font-bold text-slate-600 hover:text-blue-700 transition">
                    &larr; Back to News &amp; Gallery
                </a>
                <a href="{{ route('contact') }}" class="px-5 py-2.5 rounded-xl bg-blue-700 hover:bg-blue-800 text-white text-xs font-bold transition shadow-xs">
                    Contact DIARAX Team
                </a>
            </div>
        </div>
    </article>

    @if($relatedNews->isNotEmpty())
        <div>
            <h3 class="font-heading text-lg font-bold text-slate-900 mb-4">More from News &amp; Gallery</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                @foreach($relatedNews as $rel)
                    <a href="{{ route('news.show', $rel->slug) }}" class="bg-white rounded-2xl border border-slate-200 p-4 hover:shadow-md hover:border-blue-300 transition flex flex-col justify-between">
                        <div>
                            <div class="bg-slate-50 rounded-xl overflow-hidden mb-3 flex items-center justify-center p-2 border border-slate-100" style="height: 150px;">
                                @if($rel->image)
                                    <img src="{{ $rel->image }}" alt="{{ $rel->title }}" class="w-full h-full object-contain">
                                @endif
                            </div>
                            <span class="text-[10px] font-bold uppercase tracking-wider text-blue-700 block mb-1">{{ $rel->category }}</span>
                            <h4 class="font-heading font-bold text-xs text-slate-900 line-clamp-2">{{ $rel->title }}</h4>
                        </div>
                        <span class="text-[11px] font-semibold text-blue-700 mt-3 block">Read More &rarr;</span>
                    </a>
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection
