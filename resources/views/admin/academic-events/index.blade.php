@extends('layouts.admin')

@section('title', 'Kalender Akademik')
@section('page_title', 'Kelola Kalender Akademik')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <form method="GET" action="{{ route('admin.kalender-akademik.index') }}" class="flex flex-wrap gap-2 flex-1">
                <select name="semester" class="rounded-xl border border-outline bg-white px-3 py-2 text-sm">
                    <option value="Semua">Semua Semester</option>
                    @foreach(['Ganjil', 'Genap', 'Pendek'] as $sem)
                        <option value="{{ $sem }}" {{ request('semester') === $sem ? 'selected' : '' }}>{{ $sem }}</option>
                    @endforeach
                </select>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari agenda..." class="rounded-xl border border-outline bg-white px-3 py-2 text-sm flex-1 min-w-[180px]">
                <button type="submit" class="px-4 py-2 rounded-xl bg-primary text-white font-bold text-sm">Filter</button>
            </form>

            <a href="{{ route('admin.kalender-akademik.create') }}" class="px-5 py-2.5 rounded-xl bg-accent text-on-accent font-bold text-sm hover:bg-accent-bright transition-colors text-center shrink-0">
                + Tambah Agenda
            </a>
        </div>

        <div class="bg-white rounded-2xl border border-outline-variant overflow-x-auto shadow-xs">
            <table class="w-full text-left text-sm">
                <thead class="bg-surface border-b border-outline-variant text-xs uppercase text-text-secondary">
                    <tr>
                        <th class="px-5 py-3.5 font-bold">Kegiatan</th>
                        <th class="px-5 py-3.5 font-bold">Semester & TA</th>
                        <th class="px-5 py-3.5 font-bold">Tanggal</th>
                        <th class="px-5 py-3.5 font-bold">Status</th>
                        <th class="px-5 py-3.5 font-bold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($events as $event)
                        <tr class="hover:bg-slate-50">
                            <td class="px-5 py-4">
                                <p class="font-bold text-slate-900">{{ $event->title }}</p>
                                <span class="text-xs text-accent font-semibold">{{ $event->category }}</span>
                            </td>
                            <td class="px-5 py-4">
                                <span class="px-2.5 py-1 rounded-lg text-xs font-bold bg-primary-container text-on-primary-container">{{ $event->semester }}</span>
                                <span class="text-xs text-text-secondary ml-1 tabular-nums">{{ $event->academic_year }}</span>
                            </td>
                            <td class="px-5 py-4 text-xs tabular-nums text-slate-700">
                                {{ $event->start_date->format('d M Y') }} &ndash; {{ $event->end_date->format('d M Y') }}
                            </td>
                            <td class="px-5 py-4">
                                <span class="px-2.5 py-1 rounded-lg text-xs font-bold {{ $event->is_published ? 'bg-success-container text-success' : 'bg-slate-100 text-slate-600' }}">
                                    {{ $event->is_published ? 'Terbit' : 'Draft' }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-right space-x-2 whitespace-nowrap">
                                <a href="{{ route('admin.kalender-akademik.edit', $event) }}" class="text-xs font-bold text-primary hover:underline">Edit</a>
                                <form action="{{ route('admin.kalender-akademik.destroy', $event) }}" method="POST" class="inline" onsubmit="return confirm('Hapus agenda ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-xs font-bold text-error hover:underline">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-8 text-center text-text-secondary">Belum ada agenda akademik.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div>{{ $events->links() }}</div>
    </div>
@endsection
