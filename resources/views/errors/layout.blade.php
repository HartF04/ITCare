<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('judul') | ITCare</title>
    @vite(['resources/css/app.css'])
</head>
<body class="flex min-h-screen items-center justify-center bg-slate-50 px-6 text-slate-800 antialiased">
    <div class="w-full max-w-md text-center">
        <div class="text-7xl font-bold tracking-tight text-indigo-600">@yield('kode')</div>
        <h1 class="mt-4 text-2xl font-semibold text-slate-900">@yield('judul')</h1>
        <p class="mt-2 text-slate-500">@yield('pesan')</p>
        <a href="{{ url('/') }}" class="mt-7 inline-flex items-center rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white shadow-lg shadow-indigo-600/25 hover:bg-indigo-700">
            Kembali ke Beranda
        </a>
        <p class="mt-10 text-xs text-slate-400">ITCare &middot; PT Thredio Engineering</p>
    </div>
</body>
</html>
