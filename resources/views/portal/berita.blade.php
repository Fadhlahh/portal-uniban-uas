@extends('layouts.app')

@section('title', 'Berita Kampus')

@section('content')
    <section class="bg-primary text-white py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-2">
            <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight">Berita Kampus UNIBAN</h1>
            <p class="text-sm sm:text-base text-slate-200">Informasi terkini seputar prestasi, riset, dan kegiatan sivitas akademika.</p>
        </div>
    </section>

    <section class="py-10 bg-surface">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            <form method="GET" action="{{ route('portal.berita') }}" class="flex flex-col sm:flex-row gap-3">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari judul atau topik berita..." class="flex-1 rounded-xl border border-outline bg-white px-4 py-2.5 text-sm focus:border-primary focus:outline-none">
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-primary text-white font-bold text-sm hover:bg-primary-hover transition-colors">Cari Berita</button>
                @if(request('search'))
                    <a href="{{ route('portal.berita') }}" class="px-4 py-2.5 rounded-xl bg-slate-200 text-slate-700 font-semibold text-sm text-center">Reset</a>
                @endif
            </form>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($newsList as $item)
                    <a href="{{ route('portal.berita.detail', $item->slug) }}" class="group bg-white rounded-2xl border border-outline-variant overflow-hidden hover:border-primary hover:shadow-md transition-all flex flex-col">
                        <img src="{{ asset($item->thumbnail ?? 'images/news_smartcity.jpg') }}" alt="{{ $item->title }}" class="w-full h-48 object-cover">
                        <div class="p-5 flex-1 flex flex-col justify-between space-y-3">
                            <div class="space-y-2">
                                <span class="text-xs font-bold text-accent tabular-nums">{{ $item->published_at?->format('d M Y') }}</span>
                                <h2 class="font-bold text-lg text-slate-900 group-hover:text-primary line-clamp-2">{{ $item->title }}</h2>
                                <p class="text-sm text-text-secondary line-clamp-3">{{ $item->excerpt }}</p>
                            </div>
                            <span class="text-xs font-bold text-primary pt-2">Baca Selengkapnya &rarr;</span>
                        </div>
                    </a>
                @empty
                    <div class="col-span-full bg-white p-12 rounded-2xl border border-outline-variant text-center text-text-secondary">
                        Belum ada berita yang ditemukan.
                    </div>
                @endforelse
            </div>

            <div>{{ $newsList->links() }}</div>
        </div>
    </section>
@endsection
