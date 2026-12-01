@extends('layouts.app')

@section('title', 'News & Gallery | DIARAX')

@section('content')
<!-- Header (White Theme) -->
<div class="bg-gradient-to-b from-slate-50 to-white text-slate-900 py-10 border-b border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
            <div class="max-w-3xl">
                <span class="text-xs font-bold uppercase tracking-widest text-blue-700 bg-blue-100 px-3 py-1 rounded-full">Exhibitions, News &amp; Gallery</span>
                <h1 class="font-heading text-2xl sm:text-4xl font-extrabold mt-2 text-slate-900">
                    News &amp; Gallery
                </h1>
                <p class="text-slate-600 text-xs sm:text-sm mt-1.5 leading-relaxed">
                    Stay updated on medical congresses, product launches, gallery showcases, and corporate updates from DIARAX.
                </p>
            </div>

            @if(isset($categories) && $categories->count() > 0)
                <div class="flex flex-wrap items-center gap-2">
                    <a href="{{ route('news.gallery') }}" class="px-3.5 py-1.5 rounded-full text-xs font-bold transition {{ !request('category') ? 'bg-blue-700 text-white shadow-xs' : 'bg-white border border-slate-200 text-slate-700 hover:bg-slate-50' }}">
                        All
                    </a>
                    @foreach($categories as $cat)
                        <a href="{{ route('news.gallery', ['category' => $cat]) }}" class="px-3.5 py-1.5 rounded-full text-xs font-bold transition {{ request('category') === $cat ? 'bg-blue-700 text-white shadow-xs' : 'bg-white border border-slate-200 text-slate-700 hover:bg-slate-50' }}">
                            {{ $cat }}
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    @if($news->isEmpty())
        <div class="max-w-xl mx-auto bg-white rounded-3xl border border-slate-200 p-8 sm:p-12 text-center shadow-xs">
            <div class="w-14 h-14 rounded-2xl bg-blue-50 text-blue-700 flex items-center justify-center mx-auto mb-4">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
            </div>
            <h2 class="font-heading text-lg font-bold text-slate-900 mb-2">
                No Active News or Gallery Items Published
            </h2>
            <p class="text-xs text-slate-500 leading-relaxed mb-6">
                Official trade fair participation dates, medical congresses, and gallery highlights will appear here once published. For partnership or delegation inquiries, please connect directly with our team.
            </p>
            <a href="{{ route('contact') }}" class="inline-flex items-center px-6 py-2.5 rounded-xl bg-blue-700 hover:bg-blue-800 text-white font-bold text-xs tracking-wide transition shadow-xs">
                Contact DIARAX Team &rarr;
            </a>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($news as $item)
                <article class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs hover:shadow-lg hover:border-blue-300 transition duration-200 flex flex-col justify-between group">
                    <div>
                        <a href="{{ route('news.show', $item->slug) }}" class="relative w-full bg-slate-50 flex items-center justify-center p-3 overflow-hidden border-b border-slate-100" style="height: 220px;">
                            @if($item->image)
                                <img src="{{ $item->image }}" alt="{{ $item->title }}" class="w-full h-full object-contain">
                            @else
                                <svg class="w-10 h-10 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            @endif
                            <span class="absolute top-2.5 left-2.5 px-2.5 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider bg-white/95 text-blue-700 border border-blue-100 shadow-xs">
                                {{ $item->category }}
                            </span>
                        </a>

                        <div class="p-5 space-y-2.5">
                            <div class="flex flex-wrap items-center gap-x-3 gap-y-1 text-[11px] text-slate-500">
                                @if($item->event_date)
                                    <span class="inline-flex items-center font-semibold text-slate-600">
                                        <svg class="w-3.5 h-3.5 mr-1 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                        {{ $item->event_date->format('M d, Y') }}
                                    </span>
                                @endif
                                @if($item->location)
                                    <span class="inline-flex items-center truncate max-w-full">
                                        <svg class="w-3.5 h-3.5 mr-1 text-slate-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/></svg>
                                        <span class="truncate">{{ $item->location }}</span>
                                    </span>
                                @endif
                            </div>

                            <h2 class="font-heading text-base font-bold text-slate-900 group-hover:text-blue-700 transition leading-snug line-clamp-2">
                                <a href="{{ route('news.show', $item->slug) }}">
                                    {{ $item->title }}
                                </a>
                            </h2>

                            @if($item->summary)
                                <p class="text-xs text-slate-500 leading-relaxed line-clamp-3">
                                    {{ $item->summary }}
                                </p>
                            @endif
                        </div>
                    </div>

                    <div class="px-5 pb-4 pt-2 border-t border-slate-100 flex items-center justify-between">
                        <a href="{{ route('news.show', $item->slug) }}" class="text-xs font-bold text-blue-700 hover:underline inline-flex items-center">
                            View Details &rarr;
                        </a>
                    </div>
                </article>
            @endforeach
        </div>

        @if($news->hasPages())
            <div class="mt-8">
                {{ $news->links() }}
            </div>
        @endif
    @endif
</div>
@endsection
