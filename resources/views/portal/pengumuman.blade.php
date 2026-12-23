@extends('layouts.app')

@section('title', 'Pengumuman Resmi')

@section('content')
    <section class="bg-primary text-white py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-2">
            <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight">Pengumuman Resmi</h1>
            <p class="text-sm sm:text-base text-slate-200">Informasi penting akademik, beasiswa, keuangan, dan wisuda UNIBAN.</p>
        </div>
    </section>

    <section class="py-10 bg-surface">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <form method="GET" action="{{ route('portal.pengumuman') }}" class="flex flex-col sm:flex-row gap-3">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari pengumuman..." class="flex-1 rounded-xl border border-outline bg-white px-4 py-2.5 text-sm focus:border-primary focus:outline-none">
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-primary text-white font-bold text-sm hover:bg-primary-hover">Cari</button>
            </form>

            <div class="space-y-4">
                @forelse($announcements as $ann)
                    <a href="{{ route('portal.pengumuman.detail', $ann->slug) }}" class="block bg-white p-5 sm:p-6 rounded-2xl border border-outline-variant hover:border-primary transition-all space-y-2">
                        <div class="flex flex-wrap items-center gap-2">
                            @if($ann->is_pinned)
                                <span class="px-2.5 py-0.5 rounded-lg text-xs font-extrabold bg-accent text-on-accent uppercase">Penting</span>
                            @endif
                            <span class="px-2.5 py-0.5 rounded-lg text-xs font-bold bg-primary-container text-on-primary-container">{{ $ann->category }}</span>
                            <span class="text-xs text-text-secondary ml-auto tabular-nums">{{ $ann->published_at?->format('d M Y') }}</span>
                        </div>
                        <h2 class="text-lg font-bold text-slate-900">{{ $ann->title }}</h2>
                        <p class="text-sm text-text-secondary line-clamp-2">{{ $ann->content }}</p>
                    </a>
                @empty
                    <div class="bg-white p-12 rounded-2xl border border-outline-variant text-center text-text-secondary">
                        Belum ada pengumuman ditemukan.
                    </div>
                @endforelse
            </div>

            <div>{{ $announcements->links() }}</div>
        </div>
    </section>
@endsection
