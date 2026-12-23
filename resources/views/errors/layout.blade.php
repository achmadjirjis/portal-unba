{{-- Tata letak halaman error sederhana (tanpa query database). --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('code') — @yield('title')</title>
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    @vite(['resources/css/app.css'])
</head>
<body class="flex min-h-screen items-center justify-center bg-slate-50 px-4">
    <div class="w-full max-w-lg text-center">
        <p class="text-7xl font-extrabold text-brand-900">@yield('code')</p>
        <h1 class="mt-4 text-2xl font-extrabold text-slate-900">@yield('title')</h1>
        <p class="mt-2 text-slate-600">@yield('message')</p>
        <div class="mt-8 flex flex-col justify-center gap-3 sm:flex-row">
            @yield('actions')
            <a href="{{ url('/') }}" class="btn btn-outline">Ke beranda</a>
        </div>
    </div>
</body>
</html>
