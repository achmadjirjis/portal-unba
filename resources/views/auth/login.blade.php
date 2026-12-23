<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk — {{ $site->site_name }}</title>
    <meta name="robots" content="noindex">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-brand-950">
    <div class="relative flex min-h-screen items-center justify-center overflow-hidden px-4 py-10">
        <div class="pointer-events-none absolute -top-32 -left-32 size-96 rounded-full bg-brand-600/40 blur-3xl" aria-hidden="true"></div>
        <div class="pointer-events-none absolute -right-24 -bottom-32 size-96 rounded-full bg-gold-500/25 blur-3xl" aria-hidden="true"></div>

        <div class="relative w-full max-w-md">
            <a href="{{ route('home') }}" class="mb-6 flex items-center justify-center gap-3 text-white">
                <x-logo class="size-12" />
                <span class="text-left leading-tight">
                    <span class="block font-extrabold">{{ $site->site_name }}</span>
                    <span class="block text-xs text-brand-200">Panel Admin &amp; Editor</span>
                </span>
            </a>

            <div class="rounded-3xl bg-white p-6 shadow-2xl sm:p-8" x-data="{ show: false }">
                <h1 class="text-2xl font-extrabold text-slate-900">Masuk</h1>
                <p class="mt-1 text-sm text-slate-500">Gunakan akun yang diberikan administrator.</p>

                <form method="POST" action="{{ route('login.store') }}" class="mt-6 space-y-4" novalidate>
                    @csrf
                    <div>
                        <label for="email" class="form-label">Email <span class="text-rose-600">*</span></label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                               class="form-input @error('email') ring-rose-400 @enderror" placeholder="nama@unba.test">
                        @error('email') <p class="form-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="password" class="form-label">Kata sandi <span class="text-rose-600">*</span></label>
                        <div class="relative">
                            <input id="password" name="password" :type="show ? 'text' : 'password'" type="password" required autocomplete="current-password"
                                   class="form-input pr-12 @error('password') ring-rose-400 @enderror">
                            <button type="button" @click="show = !show" class="absolute inset-y-0 right-0 inline-flex w-11 items-center justify-center text-slate-500 hover:text-slate-800"
                                    :aria-label="show ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'">
                                <x-icon name="eye" class="size-5" />
                            </button>
                        </div>
                        @error('password') <p class="form-error">{{ $message }}</p> @enderror
                    </div>
                    <label class="flex min-h-11 items-center gap-2 text-sm text-slate-600">
                        <input type="checkbox" name="remember" value="1" class="size-4 rounded border-slate-300 text-brand-600 focus:ring-brand-500">
                        Ingat saya
                    </label>
                    <button type="submit" class="btn btn-primary w-full"><x-icon name="log-in" class="size-4" /> Masuk</button>
                </form>
            </div>

            <p class="mt-6 text-center text-sm text-brand-200">
                <a href="{{ route('home') }}" class="inline-flex min-h-11 items-center gap-1.5 hover:text-white"><x-icon name="arrow-left" class="size-4" /> Kembali ke beranda</a>
            </p>
        </div>
    </div>
</body>
</html>
