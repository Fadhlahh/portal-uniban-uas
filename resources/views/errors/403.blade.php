<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 Akses Ditolak — UNIBAN Portal</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full flex items-center justify-center p-4 font-sans text-on-surface">

    <div class="max-w-md w-full text-center bg-white p-8 rounded-3xl shadow-xl border border-slate-200 space-y-6">
        <div class="w-20 h-20 mx-auto rounded-3xl bg-rose-100 text-rose-600 flex items-center justify-center shadow-inner">
            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
        </div>

        <div>
            <span class="inline-block px-3 py-1 rounded-full text-xs font-extrabold uppercase bg-rose-100 text-rose-700 tracking-wider mb-2">
                HTTP Status 403
            </span>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Akses Ditolak (Forbidden)</h1>
            <p class="text-sm text-slate-600 mt-2 leading-relaxed">
                {{ $exception->getMessage() ?: 'Peran (role) akun Anda tidak memiliki hak akses untuk mengelola modul atau halaman ini.' }}
            </p>
        </div>

        <div class="pt-4 border-t border-slate-100 flex flex-col sm:flex-row gap-3">
            <a href="{{ route('admin.dashboard') }}" class="flex-1 px-4 py-2.5 rounded-xl bg-primary text-white font-bold text-sm hover:bg-primary-hover transition-colors shadow-md">
                Kembali ke Dashboard
            </a>
            <a href="{{ route('portal.index') }}" class="flex-1 px-4 py-2.5 rounded-xl bg-slate-100 text-slate-700 font-semibold text-sm hover:bg-slate-200 transition-colors">
                Portal Publik
            </a>
        </div>
    </div>

</body>
</html>
