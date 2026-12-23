@extends('layouts.app')

@section('title', 'Program Studi')

@section('content')
    <section class="bg-primary text-white py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-2">
            <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight">Program Studi UNIBAN</h1>
            <p class="text-sm sm:text-base text-slate-200">Pilihan jenjang Diploma, Sarjana, hingga Magister dengan akreditasi unggul.</p>
        </div>
    </section>

    <section class="py-10 bg-surface">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            <form method="GET" action="{{ route('portal.prodi') }}" class="bg-white p-4 rounded-2xl border border-outline-variant flex flex-col sm:flex-row gap-3">
                <select name="degree" class="rounded-xl border border-outline px-4 py-2.5 text-sm bg-white focus:border-primary focus:outline-none">
                    <option value="Semua">Semua Jenjang</option>
                    @foreach(['D3', 'D4', 'S1', 'S2'] as $deg)
                        <option value="{{ $deg }}" {{ request('degree') === $deg ? 'selected' : '' }}>Jenjang {{ $deg }}</option>
                    @endforeach
                </select>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama program studi..." class="flex-1 rounded-xl border border-outline px-4 py-2.5 text-sm focus:border-primary focus:outline-none">
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-primary text-white font-bold text-sm hover:bg-primary-hover">Filter</button>
            </form>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($studyPrograms as $prodi)
                    <a href="{{ route('portal.prodi.detail', $prodi->slug) }}" class="bg-white p-6 rounded-2xl border border-outline-variant hover:border-primary hover:shadow-md transition-all space-y-3 flex flex-col justify-between">
                        <div class="space-y-3">
                            <div class="flex items-center justify-between">
                                <span class="px-2.5 py-1 rounded-lg text-xs font-extrabold bg-primary text-white">{{ $prodi->degree_level }}</span>
                                <span class="px-2.5 py-1 rounded-lg text-xs font-bold bg-success-container text-success">Akreditasi {{ $prodi->accreditation }}</span>
                            </div>
                            <h2 class="font-bold text-lg text-slate-900">{{ $prodi->name }}</h2>
                            <p class="text-xs font-semibold text-text-secondary">{{ $prodi->faculty }}</p>
                            <p class="text-sm text-slate-600 line-clamp-3">{{ $prodi->description }}</p>
                        </div>
                        <span class="text-xs font-bold text-accent pt-2">Detail Program Studi &rarr;</span>
                    </a>
                @empty
                    <div class="col-span-full bg-white p-12 rounded-2xl border border-outline-variant text-center text-text-secondary">
                        Program studi tidak ditemukan.
                    </div>
                @endforelse
            </div>

            <div>{{ $studyPrograms->links() }}</div>
        </div>
    </section>
@endsection
