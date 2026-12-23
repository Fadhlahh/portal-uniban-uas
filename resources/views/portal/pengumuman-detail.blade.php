@extends('layouts.app')

@section('title', $announcement->title)

@section('content')
    <section class="py-12 bg-surface">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            <a href="{{ route('portal.pengumuman') }}" class="inline-flex items-center gap-2 text-sm font-bold text-primary hover:text-accent">&larr; Kembali ke Pengumuman</a>

            <article class="bg-white p-6 sm:p-10 rounded-3xl border border-outline-variant shadow-xs space-y-6">
                <div class="flex flex-wrap items-center gap-2">
                    @if($announcement->is_pinned)
                        <span class="px-2.5 py-1 rounded-lg text-xs font-extrabold bg-accent text-on-accent uppercase">Penting</span>
                    @endif
                    <span class="px-3 py-1 rounded-lg text-xs font-bold bg-primary-container text-on-primary-container">{{ $announcement->category }}</span>
                    <span class="text-xs text-text-secondary ml-auto tabular-nums">{{ $announcement->published_at?->format('d F Y') }}</span>
                </div>

                <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900">{{ $announcement->title }}</h1>

                @if($announcement->image)
                    <img src="{{ asset($announcement->image) }}" alt="{{ $announcement->title }}" class="w-full max-h-96 object-cover rounded-2xl">
                @endif

                <div class="prose max-w-none text-slate-700 leading-relaxed whitespace-pre-line">
                    {{ $announcement->content }}
                </div>
            </article>

            @if($recentAnnouncements->isNotEmpty())
                <div class="space-y-4">
                    <h2 class="text-xl font-extrabold text-primary">Pengumuman Lainnya</h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        @foreach($recentAnnouncements as $rel)
                            <a href="{{ route('portal.pengumuman.detail', $rel->slug) }}" class="bg-white p-4 rounded-2xl border border-outline-variant hover:border-primary">
                                <span class="text-xs font-bold text-accent">{{ $rel->category }}</span>
                                <h3 class="font-bold text-sm text-slate-900 mt-1 line-clamp-2">{{ $rel->title }}</h3>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>
@endsection
