@extends('layouts.admin')

@section('title', 'Program Studi')
@section('page_title', 'Kelola Program Studi')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <form method="GET" action="{{ route('admin.program-studi.index') }}" class="flex gap-2 flex-1">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari program studi..." class="rounded-xl border border-outline bg-white px-3 py-2 text-sm flex-1">
                <button type="submit" class="px-4 py-2 rounded-xl bg-primary text-white font-bold text-sm">Cari</button>
            </form>
            <a href="{{ route('admin.program-studi.create') }}" class="px-5 py-2.5 rounded-xl bg-accent text-on-accent font-bold text-sm hover:bg-accent-bright text-center shrink-0">+ Tambah Prodi</a>
        </div>

        <div class="bg-white rounded-2xl border border-outline-variant overflow-x-auto shadow-xs">
            <table class="w-full text-left text-sm">
                <thead class="bg-surface border-b border-outline-variant text-xs uppercase text-text-secondary">
                    <tr>
                        <th class="px-5 py-3.5 font-bold">Program Studi</th>
                        <th class="px-5 py-3.5 font-bold">Jenjang</th>
                        <th class="px-5 py-3.5 font-bold">Akreditasi</th>
                        <th class="px-5 py-3.5 font-bold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($programs as $prodi)
                        <tr class="hover:bg-slate-50">
                            <td class="px-5 py-4">
                                <p class="font-bold text-slate-900">{{ $prodi->name }}</p>
                                <span class="text-xs text-text-secondary">{{ $prodi->faculty }}</span>
                            </td>
                            <td class="px-5 py-4 font-bold text-primary">{{ $prodi->degree_level }}</td>
                            <td class="px-5 py-4"><span class="px-2.5 py-1 rounded-lg text-xs font-bold bg-success-container text-success">{{ $prodi->accreditation }}</span></td>
                            <td class="px-5 py-4 text-right space-x-2 whitespace-nowrap">
                                <a href="{{ route('admin.program-studi.edit', $prodi) }}" class="text-xs font-bold text-primary hover:underline">Edit</a>
                                <form action="{{ route('admin.program-studi.destroy', $prodi) }}" method="POST" class="inline" onsubmit="return confirm('Hapus prodi ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-xs font-bold text-error hover:underline">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-5 py-8 text-center text-text-secondary">Belum ada program studi.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div>{{ $programs->links() }}</div>
    </div>
@endsection
