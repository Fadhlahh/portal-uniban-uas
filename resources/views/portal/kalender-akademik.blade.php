@extends('layouts.app')

@section('title', 'Kalender Akademik')

@section('content')
    <section class="bg-primary text-white py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-3">
            <span class="inline-block px-3 py-1 rounded-full text-xs font-bold bg-accent/20 text-accent-bright border border-accent/30">
                Modul Khusus &bull; academic_events
            </span>
            <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight">Kalender Akademik UNIBAN</h1>
            <p class="text-sm sm:text-base text-slate-200 max-w-2xl">
                Jadwal resmi kegiatan akademik Universitas Negeri Banjarmasin. Gunakan filter semester untuk menyaring agenda Ganjil, Genap, atau Pendek.
            </p>
        </div>
    </section>

    <section class="py-10 bg-surface">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            <!-- Filter Bar -->
            <form method="GET" action="{{ route('portal.kalender') }}" class="bg-white p-5 rounded-2xl border border-outline-variant shadow-xs space-y-4">
                <!-- Quick Semester Pills -->
                <div class="flex flex-wrap items-center gap-2">
                    <span class="text-xs font-bold text-text-secondary uppercase tracking-wider mr-2">Filter Semester:</span>
                    @foreach(['Semua', 'Ganjil', 'Genap', 'Pendek'] as $sem)
                        @php $active = request('semester', 'Semua') === $sem; @endphp
                        <button type="submit" name="semester" value="{{ $sem }}"
                            class="px-4 py-2 rounded-xl text-xs font-bold transition-all {{ $active ? 'bg-primary text-white shadow-sm' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                            {{ $sem === 'Semua' ? 'Semua Semester' : 'Semester ' . $sem }}
                        </button>
                    @endforeach
                </div>

                <!-- Advanced Filters -->
                <div class="grid grid-cols-1 sm:grid-cols-4 gap-3 pt-3 border-t border-slate-100">
                    <div>
                        <label class="block text-xs font-semibold text-text-secondary mb-1">Tahun Akademik</label>
                        <select name="academic_year" class="w-full rounded-xl border border-outline px-3 py-2 text-sm bg-white focus:border-primary focus:outline-none">
                            <option value="Semua">Semua Tahun</option>
                            @foreach($academicYears as $year)
                                <option value="{{ $year }}" {{ request('academic_year') === $year ? 'selected' : '' }}>{{ $year }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-text-secondary mb-1">Kategori</label>
                        <select name="category" class="w-full rounded-xl border border-outline px-3 py-2 text-sm bg-white focus:border-primary focus:outline-none">
                            <option value="Semua">Semua Kategori</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat }}" {{ request('category') === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-text-secondary mb-1">Cari Kegiatan</label>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Contoh: KRS, UTS, Wisuda..." class="w-full rounded-xl border border-outline px-3 py-2 text-sm focus:border-primary focus:outline-none">
                    </div>

                    <div class="flex items-end gap-2">
                        <button type="submit" class="flex-1 px-4 py-2 rounded-xl bg-accent text-on-accent font-bold text-sm hover:bg-accent-bright transition-colors">
                            Terapkan
                        </button>
                        <a href="{{ route('portal.kalender') }}" class="px-4 py-2 rounded-xl bg-slate-100 text-slate-700 font-semibold text-sm hover:bg-slate-200 transition-colors">
                            Reset
                        </a>
                    </div>
                </div>
            </form>

            <!-- Events List -->
            <div class="space-y-4">
                @forelse($events as $event)
                    <div class="bg-white p-5 sm:p-6 rounded-2xl border border-outline-variant hover:border-primary transition-all flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div class="space-y-2">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="px-2.5 py-1 rounded-lg text-xs font-bold bg-primary-container text-on-primary-container">
                                    Semester {{ $event->semester }}
                                </span>
                                <span class="px-2.5 py-1 rounded-lg text-xs font-bold bg-accent-container text-on-accent-container">
                                    {{ $event->category }}
                                </span>
                                <span class="text-xs font-semibold text-text-secondary tabular-nums">TA {{ $event->academic_year }}</span>
                            </div>
                            <h2 class="text-lg font-bold text-slate-900">
                                <a href="{{ route('portal.kalender.detail', $event->slug) }}" class="hover:text-primary">{{ $event->title }}</a>
                            </h2>
                            @if($event->description)
                                <p class="text-sm text-text-secondary line-clamp-2">{{ $event->description }}</p>
                            @endif
                        </div>

                        <div class="sm:text-right shrink-0 space-y-2">
                            <div class="inline-block px-3.5 py-2 rounded-xl bg-surface border border-outline-variant text-xs font-bold text-primary tabular-nums">
                                {{ $event->start_date->format('d M Y') }} &ndash; {{ $event->end_date->format('d M Y') }}
                            </div>
                            <div>
                                <a href="{{ route('portal.kalender.detail', $event->slug) }}" class="text-xs font-bold text-accent hover:underline">
                                    Detail Agenda &rarr;
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="bg-white p-12 rounded-2xl border border-outline-variant text-center space-y-2">
                        <p class="text-base font-bold text-slate-800">Tidak ada agenda ditemukan</p>
                        <p class="text-sm text-text-secondary">Coba ubah filter semester atau kata kunci pencarian Anda.</p>
                    </div>
                @endforelse
            </div>

            <!-- Pagination -->
            <div>
                {{ $events->links() }}
            </div>
        </div>
    </section>
@endsection
