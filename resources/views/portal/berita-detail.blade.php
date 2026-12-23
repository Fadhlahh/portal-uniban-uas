@extends('layouts.app')

@section('title', $news->title)

@section('content')
    <section class="py-12 bg-surface">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            <a href="{{ route('portal.berita') }}" class="inline-flex items-center gap-2 text-sm font-bold text-primary hover:text-accent">&larr; Kembali ke Daftar Berita</a>

            <article class="bg-white rounded-3xl border border-outline-variant overflow-hidden shadow-xs">
                <img src="{{ asset($news->thumbnail ?? 'images/news_smartcity.jpg') }}" alt="{{ $news->title }}" class="w-full h-64 sm:h-96 object-cover">
                <div class="p-6 sm:p-10 space-y-6">
                    <div class="flex flex-wrap items-center gap-4 text-xs font-semibold text-text-secondary tabular-nums">
                        <span class="text-accent font-bold">{{ $news->published_at?->format('d F Y') }}</span>
                        <span>&bull;</span>
                        <span>Oleh: {{ $news->user?->name ?? 'Humas UNIBAN' }}</span>
                    </div>

                    <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 leading-tight">{{ $news->title }}</h1>

                    <div class="prose max-w-none text-slate-700 leading-relaxed whitespace-pre-line">
                        {{ $news->content }}
                    </div>
                </div>
            </article>

            @if($recentNews->isNotEmpty())
                <div class="space-y-4">
                    <h2 class="text-xl font-extrabold text-primary">Berita Terkait Lainnya</h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        @foreach($recentNews as $rel)
                            <a href="{{ route('portal.berita.detail', $rel->slug) }}" class="bg-white p-4 rounded-2xl border border-outline-variant hover:border-primary transition-all">
                                <span class="text-xs font-bold text-accent tabular-nums">{{ $rel->published_at?->format('d M Y') }}</span>
                                <h3 class="font-bold text-sm text-slate-900 mt-1 line-clamp-2">{{ $rel->title }}</h3>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>
@endsection
