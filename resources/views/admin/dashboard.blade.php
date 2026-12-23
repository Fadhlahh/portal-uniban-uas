@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard Panel')

@section('content')
    <div class="space-y-8">
        <!-- Welcome Banner -->
        <div class="bg-primary text-white p-6 sm:p-8 rounded-3xl shadow-md flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-accent-bright">Selamat Datang</span>
                <h2 class="text-2xl font-extrabold mt-1">{{ auth()->user()->name }}</h2>
                <p class="text-sm text-slate-200 mt-1">
                    Anda masuk dengan peran <strong class="uppercase text-accent-bright">{{ auth()->user()->role }}</strong>.
                </p>
            </div>
            <a href="{{ route('admin.kalender-akademik.create') }}" class="inline-flex items-center gap-2 px-5 py-3 rounded-xl bg-accent text-on-accent font-bold text-sm hover:bg-accent-bright transition-colors shrink-0">
                + Tambah Agenda Akademik
            </a>
        </div>

        <!-- Stats Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
            <div class="bg-white p-5 rounded-2xl border border-outline-variant shadow-xs">
                <span class="text-xs font-bold text-text-secondary uppercase">Kalender Akademik</span>
                <p class="text-3xl font-extrabold text-primary mt-2 tabular-nums">{{ $stats['academic_events'] }}</p>
                <a href="{{ route('admin.kalender-akademik.index') }}" class="text-xs font-bold text-accent hover:underline mt-2 inline-block">Kelola Agenda &rarr;</a>
            </div>

            <div class="bg-white p-5 rounded-2xl border border-outline-variant shadow-xs">
                <span class="text-xs font-bold text-text-secondary uppercase">Berita Kampus</span>
                <p class="text-3xl font-extrabold text-primary mt-2 tabular-nums">{{ $stats['news'] }}</p>
                <a href="{{ route('admin.berita.index') }}" class="text-xs font-bold text-accent hover:underline mt-2 inline-block">Kelola Berita &rarr;</a>
            </div>

            <div class="bg-white p-5 rounded-2xl border border-outline-variant shadow-xs">
                <span class="text-xs font-bold text-text-secondary uppercase">Pengumuman</span>
                <p class="text-3xl font-extrabold text-primary mt-2 tabular-nums">{{ $stats['announcements'] }}</p>
                <a href="{{ route('admin.pengumuman.index') }}" class="text-xs font-bold text-accent hover:underline mt-2 inline-block">Kelola Pengumuman &rarr;</a>
            </div>

            @if(auth()->user()->isAdmin())
                <div class="bg-white p-5 rounded-2xl border border-outline-variant shadow-xs">
                    <span class="text-xs font-bold text-text-secondary uppercase">Program Studi</span>
                    <p class="text-3xl font-extrabold text-primary mt-2 tabular-nums">{{ $stats['study_programs'] }}</p>
                    <a href="{{ route('admin.program-studi.index') }}" class="text-xs font-bold text-accent hover:underline mt-2 inline-block">Kelola Prodi &rarr;</a>
                </div>

                <div class="bg-white p-5 rounded-2xl border border-outline-variant shadow-xs">
                    <span class="text-xs font-bold text-text-secondary uppercase">Fasilitas Kampus</span>
                    <p class="text-3xl font-extrabold text-primary mt-2 tabular-nums">{{ $stats['facilities'] }}</p>
                    <a href="{{ route('admin.fasilitas.index') }}" class="text-xs font-bold text-accent hover:underline mt-2 inline-block">Kelola Fasilitas &rarr;</a>
                </div>

                <div class="bg-white p-5 rounded-2xl border border-outline-variant shadow-xs">
                    <span class="text-xs font-bold text-text-secondary uppercase">Total Pengguna</span>
                    <p class="text-3xl font-extrabold text-primary mt-2 tabular-nums">{{ $stats['users'] }}</p>
                    <a href="{{ route('admin.users.index') }}" class="text-xs font-bold text-accent hover:underline mt-2 inline-block">Kelola Pengguna &rarr;</a>
                </div>
            @endif
        </div>

        <!-- Recent Tables -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="bg-white p-6 rounded-2xl border border-outline-variant space-y-4">
                <h3 class="font-bold text-base text-primary">Agenda Akademik Terdekat</h3>
                <div class="divide-y divide-slate-100">
                    @foreach($latestEvents as $ev)
                        <div class="py-3 flex items-center justify-between gap-4">
                            <div>
                                <p class="font-semibold text-sm text-slate-900">{{ $ev->title }}</p>
                                <span class="text-xs text-text-secondary">Semester {{ $ev->semester }} &bull; {{ $ev->academic_year }}</span>
                            </div>
                            <span class="text-xs font-bold text-primary tabular-nums shrink-0">{{ $ev->start_date->format('d M Y') }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="bg-white p-6 rounded-2xl border border-outline-variant space-y-4">
                <h3 class="font-bold text-base text-primary">Berita Terbaru</h3>
                <div class="divide-y divide-slate-100">
                    @foreach($latestNews as $nw)
                        <div class="py-3 flex items-center justify-between gap-4">
                            <p class="font-semibold text-sm text-slate-900 line-clamp-1">{{ $nw->title }}</p>
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold {{ $nw->is_published ? 'bg-success-container text-success' : 'bg-slate-100 text-slate-600' }}">
                                {{ $nw->is_published ? 'Terbit' : 'Draft' }}
                            </span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
@endsection
