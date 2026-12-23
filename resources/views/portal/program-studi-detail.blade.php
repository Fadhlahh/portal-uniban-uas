@extends('layouts.app')

@section('title', $program->name)

@section('content')
    <section class="py-12 bg-surface">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <a href="{{ route('portal.prodi') }}" class="inline-flex items-center gap-2 text-sm font-bold text-primary hover:text-accent">&larr; Kembali ke Program Studi</a>

            <div class="bg-white p-6 sm:p-10 rounded-3xl border border-outline-variant shadow-xs space-y-6">
                <div class="flex flex-wrap items-center gap-3">
                    <span class="px-3 py-1 rounded-lg text-xs font-extrabold bg-primary text-white">Jenjang {{ $program->degree_level }}</span>
                    <span class="px-3 py-1 rounded-lg text-xs font-bold bg-success-container text-success">Akreditasi {{ $program->accreditation }}</span>
                </div>

                <div>
                    <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900">{{ $program->name }}</h1>
                    <p class="text-sm font-semibold text-text-secondary mt-1">{{ $program->faculty }}</p>
                </div>

                <div class="prose max-w-none text-slate-700 leading-relaxed whitespace-pre-line pt-4 border-t border-slate-100">
                    {{ $program->description }}
                </div>
            </div>
        </div>
    </section>
@endsection
