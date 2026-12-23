<!DOCTYPE html>
<html lang="id" class="h-full bg-surface">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk Portal Admin — UNIBAN</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full flex items-center justify-center p-4 font-sans text-on-surface">
    <div class="max-w-md w-full bg-white p-8 rounded-3xl shadow-xl border border-outline-variant space-y-6">
        <div class="text-center space-y-2">
            <div class="w-14 h-14 mx-auto rounded-2xl bg-primary text-accent-bright flex items-center justify-center font-extrabold text-2xl shadow-md">
                U
            </div>
            <h1 class="text-2xl font-extrabold text-primary tracking-tight">Masuk Portal UNIBAN</h1>
            <p class="text-xs text-text-secondary">Akses panel pengelolaan konten & kalender akademik</p>
        </div>

        @if (session('success'))
            <div class="p-3.5 rounded-xl bg-success-container text-success text-xs font-semibold">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="p-3.5 rounded-xl bg-error-container text-error text-xs font-semibold">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ url('/login') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Alamat Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus placeholder="admin@uniban.ac.id" class="w-full rounded-xl border border-outline px-4 py-2.5 text-sm focus:border-primary focus:outline-none">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Kata Sandi</label>
                <input type="password" name="password" required placeholder="••••••••" class="w-full rounded-xl border border-outline px-4 py-2.5 text-sm focus:border-primary focus:outline-none">
            </div>

            <div class="flex items-center justify-between text-xs">
                <label class="inline-flex items-center gap-2 text-slate-600">
                    <input type="checkbox" name="remember" class="rounded border-outline text-primary focus:ring-primary">
                    Ingat saya
                </label>
                <a href="{{ route('portal.index') }}" class="font-semibold text-primary hover:text-accent">&larr; Portal Publik</a>
            </div>

            <button type="submit" class="w-full py-3 rounded-xl bg-primary text-white font-bold text-sm hover:bg-primary-hover transition-colors shadow-md">
                Masuk ke Dashboard
            </button>
        </form>
    </div>
</body>
</html>
