@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
    <!-- Hero Section -->
    <section class="relative bg-primary text-white overflow-hidden">
        <div class="absolute inset-0">
            <img src="{{ asset($setting->hero_image ?? 'images/campus_hero.jpg') }}" alt="Kampus UNIBAN" class="w-full h-full object-cover opacity-25">
            <div class="absolute inset-0 bg-gradient-to-r from-primary via-primary/90 to-primary/60"></div>
        </div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 sm:py-24 lg:py-28">
            <div class="max-w-3xl space-y-6">
                <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-bold bg-accent/20 text-accent-bright border border-accent/30 tracking-wide uppercase">
                    <span class="w-2 h-2 rounded-full bg-accent-bright"></span>
                    Portal Resmi {{ $setting->university_abbr ?? 'UNIBAN' }}
                </span>

                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight leading-tight">
                    {{ $setting->hero_title ?? 'Mengukir Prestasi, Membangun Banua Berkelanjutan' }}
                </h1>

                <p class="text-base sm:text-lg text-slate-200 leading-relaxed max-w-2xl">
                    {{ $setting->hero_subtitle ?? 'Pusat keunggulan pendidikan tinggi berbasis inovasi teknologi, kearifan lokal Kalimantan Selatan, dan keberlanjutan kota cerdas.' }}
                </p>

                <div class="flex flex-wrap gap-4 pt-2">
                    <a href="{{ route('portal.kalender') }}" class="inline-flex items-center gap-2 px-6 py-3.5 rounded-xl bg-accent text-on-accent font-bold text-sm shadow-lg hover:bg-accent-bright transition-all">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        Kalender Akademik
                    </a>
                    <a href="{{ route('portal.prodi') }}" class="inline-flex items-center gap-2 px-6 py-3.5 rounded-xl bg-white/10 text-white font-semibold text-sm border border-white/25 hover:bg-white/20 transition-all">
                        Jelajahi Program Studi
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Sambutan Rektor & Visi Misi -->
    <section id="visi-misi" class="py-16 bg-white border-b border-outline-variant">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
                <!-- Sambutan Rektor -->
                <div class="lg:col-span-7 flex flex-col sm:flex-row gap-6 items-start bg-surface p-6 sm:p-8 rounded-3xl border border-outline-variant">
                    <img src="{{ asset($setting->rector_photo ?? 'images/rector_portrait.jpg') }}" alt="{{ $setting->rector_name ?? 'Rektor UNIBAN' }}" class="w-28 h-28 sm:w-36 sm:h-36 rounded-2xl object-cover shadow-md shrink-0 border-2 border-white">
                    <div class="space-y-3">
                        <span class="text-xs font-extrabold uppercase tracking-wider text-accent">Sambutan Pimpinan</span>
                        <h2 class="text-xl sm:text-2xl font-extrabold text-primary">{{ $setting->rector_name ?? 'Prof. Dr. H. Ahmad Suriansyah, M.Pd.' }}</h2>
                        <p class="text-xs font-semibold text-text-secondary">{{ $setting->rector_position ?? 'Rektor Universitas Negeri Banjarmasin' }}</p>
                        <p class="text-sm text-slate-600 leading-relaxed">
                            {{ $setting->rector_greeting ?? 'Selamat datang di Portal Resmi Universitas Negeri Banjarmasin (UNIBAN).' }}
                        </p>
                    </div>
                </div>

                <!-- Visi & Misi -->
                <div class="lg:col-span-5 space-y-6">
                    <div class="p-6 rounded-2xl bg-primary text-white space-y-2 shadow-md">
                        <h3 class="text-sm font-extrabold uppercase tracking-wider text-accent-bright">Visi Universitas</h3>
                        <p class="text-sm text-slate-100 leading-relaxed">
                            {{ $setting->vision ?? 'Menjadi Perguruan Tinggi Negeri Unggul, Inovatif, dan Berdaya Saing.' }}
                        </p>
                    </div>

                    <div class="p-6 rounded-2xl bg-surface border border-outline-variant space-y-2">
                        <h3 class="text-sm font-extrabold uppercase tracking-wider text-primary">Misi Utama</h3>
                        <div class="text-sm text-slate-600 leading-relaxed whitespace-pre-line">
                            {{ $setting->mission ?? "1. Pendidikan tinggi inklusif.\n2. Riset kota cerdas." }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Cuplikan Kalender Akademik (Modul Khusus) -->
    <section class="py-16 bg-surface border-b border-outline-variant">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
                <div>
                    <span class="inline-block px-3 py-1 rounded-full text-xs font-bold bg-accent-container text-on-accent-container mb-2">
                        Modul Khusus &bull; academic_events
                    </span>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-primary tracking-tight">Kalender Akademik Terdekat</h2>
                    <p class="text-sm text-text-secondary mt-1">Pantau jadwal registrasi, perkuliahan, ujian, dan wisuda berdasarkan semester.</p>
                </div>
                <a href="{{ route('portal.kalender') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-primary text-white font-bold text-sm hover:bg-primary-hover transition-colors shrink-0">
                    Lihat Semua & Filter Semester &rarr;
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                @forelse($upcomingEvents as $event)
                    <a href="{{ route('portal.kalender.detail', $event->slug) }}" class="group bg-white p-5 rounded-2xl border border-outline-variant hover:border-accent hover:shadow-md transition-all flex flex-col justify-between gap-4">
                        <div class="space-y-2.5">
                            <div class="flex items-center justify-between gap-2">
                                <span class="px-2.5 py-1 rounded-lg text-xs font-bold bg-primary-container text-on-primary-container">
                                    Semester {{ $event->semester }}
                                </span>
                                <span class="text-xs font-semibold text-text-secondary tabular-nums">{{ $event->academic_year }}</span>
                            </div>
                            <h3 class="font-bold text-base text-slate-900 group-hover:text-primary line-clamp-2">{{ $event->title }}</h3>
                        </div>
                        <div class="pt-3 border-t border-slate-100 flex items-center justify-between text-xs text-text-secondary tabular-nums">
                            <span class="font-semibold text-accent">{{ $event->category }}</span>
                            <span>{{ $event->start_date->format('d M Y') }} - {{ $event->end_date->format('d M Y') }}</span>
                        </div>
                    </a>
                @empty
                    <div class="col-span-full p-8 text-center bg-white rounded-2xl border border-outline-variant text-text-secondary text-sm">
                        Belum ada agenda akademik terdekat.
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Program Studi Unggulan -->
    <section class="py-16 bg-white border-b border-outline-variant">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
                <div>
                    <span class="text-xs font-extrabold uppercase tracking-wider text-accent">Akademik</span>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-primary tracking-tight mt-1">Program Studi Unggulan</h2>
                </div>
                <a href="{{ route('portal.prodi') }}" class="text-sm font-bold text-primary hover:text-accent transition-colors">
                    Semua Program Studi &rarr;
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($studyPrograms as $prodi)
                    <a href="{{ route('portal.prodi.detail', $prodi->slug) }}" class="p-6 rounded-2xl bg-surface border border-outline-variant hover:border-primary hover:shadow-md transition-all space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="px-2.5 py-1 rounded-lg text-xs font-extrabold bg-primary text-white">{{ $prodi->degree_level }}</span>
                            <span class="px-2.5 py-1 rounded-lg text-xs font-bold bg-success-container text-success">Akreditasi {{ $prodi->accreditation }}</span>
                        </div>
                        <h3 class="font-bold text-lg text-slate-900">{{ $prodi->name }}</h3>
                        <p class="text-xs font-medium text-text-secondary">{{ $prodi->faculty }}</p>
                        <p class="text-sm text-slate-600 line-clamp-2">{{ $prodi->description }}</p>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Berita & Pengumuman Terbaru -->
    <section class="py-16 bg-surface border-b border-outline-variant">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
                <!-- Berita Terbaru -->
                <div class="lg:col-span-7 space-y-6">
                    <div class="flex items-center justify-between">
                        <h2 class="text-2xl font-extrabold text-primary tracking-tight">Berita Kampus Terbaru</h2>
                        <a href="{{ route('portal.berita') }}" class="text-sm font-bold text-accent hover:underline">Semua Berita &rarr;</a>
                    </div>

                    <div class="space-y-4">
                        @foreach($news as $item)
                            <a href="{{ route('portal.berita.detail', $item->slug) }}" class="group flex flex-col sm:flex-row gap-4 bg-white p-4 rounded-2xl border border-outline-variant hover:border-primary transition-all">
                                <img src="{{ asset($item->thumbnail ?? 'images/news_smartcity.jpg') }}" alt="{{ $item->title }}" class="w-full sm:w-40 h-44 sm:h-28 object-cover rounded-xl shrink-0">
                                <div class="space-y-1.5">
                                    <span class="text-xs font-semibold text-accent tabular-nums">{{ $item->published_at?->format('d M Y') }}</span>
                                    <h3 class="font-bold text-base text-slate-900 group-hover:text-primary line-clamp-2">{{ $item->title }}</h3>
                                    <p class="text-xs text-text-secondary line-clamp-2">{{ $item->excerpt }}</p>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>

                <!-- Pengumuman Terbaru -->
                <div class="lg:col-span-5 space-y-6">
                    <div class="flex items-center justify-between">
                        <h2 class="text-2xl font-extrabold text-primary tracking-tight">Pengumuman Resmi</h2>
                        <a href="{{ route('portal.pengumuman') }}" class="text-sm font-bold text-accent hover:underline">Semua &rarr;</a>
                    </div>

                    <div class="bg-white rounded-2xl border border-outline-variant divide-y divide-slate-100">
                        @foreach($announcements as $ann)
                            <a href="{{ route('portal.pengumuman.detail', $ann->slug) }}" class="block p-4 hover:bg-slate-50 transition-colors space-y-1.5">
                                <div class="flex items-center gap-2">
                                    @if($ann->is_pinned)
                                        <span class="px-2 py-0.5 rounded text-[10px] font-extrabold uppercase bg-accent text-on-accent">Penting</span>
                                    @endif
                                    <span class="text-xs font-semibold text-text-secondary">{{ $ann->category }}</span>
                                    <span class="text-xs text-slate-400 ml-auto tabular-nums">{{ $ann->published_at?->format('d M Y') }}</span>
                                </div>
                                <h3 class="font-bold text-sm text-slate-900 hover:text-primary line-clamp-2">{{ $ann->title }}</h3>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Fasilitas Kampus -->
    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between mb-8">
                <div>
                    <span class="text-xs font-extrabold uppercase tracking-wider text-accent">Infrastruktur</span>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-primary tracking-tight mt-1">Fasilitas Kampus</h2>
                </div>
                <a href="{{ route('portal.fasilitas') }}" class="text-sm font-bold text-primary hover:text-accent">Semua Fasilitas &rarr;</a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($facilities as $facility)
                    <div class="bg-surface rounded-2xl border border-outline-variant overflow-hidden flex flex-col">
                        <img src="{{ asset($facility->image ?? 'images/facility_library.jpg') }}" alt="{{ $facility->name }}" class="w-full h-44 object-cover">
                        <div class="p-4 space-y-1.5 flex-1">
                            <span class="text-[11px] font-bold text-accent uppercase tracking-wider">{{ $facility->category }}</span>
                            <h3 class="font-bold text-base text-slate-900">{{ $facility->name }}</h3>
                            <p class="text-xs text-text-secondary line-clamp-2">{{ $facility->description }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
