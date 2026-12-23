@extends('layouts.app')

@section('title', 'Fasilitas Kampus')

@section('content')
    <section class="bg-primary text-white py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-2">
            <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight">Fasilitas Kampus</h1>
            <p class="text-sm sm:text-base text-slate-200">Sarana dan prasarana penunjang akademik, riset, dan kemahasiswaan UNIBAN.</p>
        </div>
    </section>

    <section class="py-10 bg-surface">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            <form method="GET" action="{{ route('portal.fasilitas') }}" class="bg-white p-4 rounded-2xl border border-outline-variant flex flex-col sm:flex-row gap-3">
                <select name="category" class="rounded-xl border border-outline px-4 py-2.5 text-sm bg-white focus:border-primary focus:outline-none">
                    <option value="Semua">Semua Kategori</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat }}" {{ request('category') === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                    @endforeach
                </select>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari fasilitas..." class="flex-1 rounded-xl border border-outline px-4 py-2.5 text-sm focus:border-primary focus:outline-none">
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-primary text-white font-bold text-sm hover:bg-primary-hover">Cari</button>
            </form>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @forelse($facilities as $facility)
                    <div class="bg-white rounded-2xl border border-outline-variant overflow-hidden flex flex-col">
                        <img src="{{ asset($facility->image ?? 'images/facility_library.jpg') }}" alt="{{ $facility->name }}" class="w-full h-44 object-cover">
                        <div class="p-5 space-y-2 flex-1">
                            <span class="text-xs font-bold text-accent uppercase">{{ $facility->category }}</span>
                            <h2 class="font-bold text-base text-slate-900">{{ $facility->name }}</h2>
                            @if($facility->location)
                                <p class="text-xs font-semibold text-text-secondary">Lokasi: {{ $facility->location }}</p>
                            @endif
                            <p class="text-xs text-slate-600 leading-relaxed">{{ $facility->description }}</p>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full bg-white p-12 rounded-2xl border border-outline-variant text-center text-text-secondary">
                        Fasilitas tidak ditemukan.
                    </div>
                @endforelse
            </div>

            <div>{{ $facilities->links() }}</div>
        </div>
    </section>
@endsection
