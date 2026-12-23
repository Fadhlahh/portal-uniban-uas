@extends('layouts.app')

@section('title', $event->title)

@section('content')
    <section class="py-12 bg-surface">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            <a href="{{ route('portal.kalender') }}" class="inline-flex items-center gap-2 text-sm font-bold text-primary hover:text-accent">
                &larr; Kembali ke Kalender Akademik
            </a>

            <article class="bg-white p-6 sm:p-10 rounded-3xl border border-outline-variant shadow-xs space-y-6">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="px-3 py-1 rounded-lg text-xs font-bold bg-primary-container text-on-primary-container">Semester {{ $event->semester }}</span>
                    <span class="px-3 py-1 rounded-lg text-xs font-bold bg-accent-container text-on-accent-container">{{ $event->category }}</span>
                    <span class="text-xs font-semibold text-text-secondary tabular-nums">TA {{ $event->academic_year }}</span>
                </div>

                <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">{{ $event->title }}</h1>

                <div class="p-4 rounded-2xl bg-surface border border-outline-variant flex flex-wrap gap-6 text-sm tabular-nums">
                    <div>
                        <span class="block text-xs text-text-secondary">Tanggal Mulai</span>
                        <strong class="text-primary">{{ $event->start_date->format('d F Y') }}</strong>
                    </div>
                    <div>
                        <span class="block text-xs text-text-secondary">Tanggal Selesai</span>
                        <strong class="text-primary">{{ $event->end_date->format('d F Y') }}</strong>
                    </div>
                </div>

                <div class="prose max-w-none text-slate-700 leading-relaxed whitespace-pre-line">
                    {{ $event->description ?: 'Tidak ada deskripsi tambahan untuk agenda ini.' }}
                </div>
            </article>

            @if($relatedEvents->isNotEmpty())
                <div class="space-y-4">
                    <h2 class="text-xl font-extrabold text-primary">Agenda Lainnya di Semester {{ $event->semester }}</h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        @foreach($relatedEvents as $rel)
                            <a href="{{ route('portal.kalender.detail', $rel->slug) }}" class="bg-white p-4 rounded-2xl border border-outline-variant hover:border-primary transition-all">
                                <span class="text-xs font-bold text-accent">{{ $rel->category }}</span>
                                <h3 class="font-bold text-sm text-slate-900 mt-1">{{ $rel->title }}</h3>
                                <p class="text-xs text-text-secondary mt-2 tabular-nums">{{ $rel->start_date->format('d M Y') }}</p>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>
@endsection
