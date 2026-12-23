@props(['title' => null, 'description' => null])
@php
    $menu = [
        ['label' => 'Beranda', 'route' => 'home', 'active' => 'home'],
        ['label' => 'Profil', 'route' => 'profile', 'active' => 'profile'],
        ['label' => 'Berita', 'route' => 'news.index', 'active' => 'news.*'],
        ['label' => 'Pengumuman', 'route' => 'announcements.index', 'active' => 'announcements.*'],
        ['label' => 'Kalender Akademik', 'route' => 'calendar.index', 'active' => 'calendar.*'],
        ['label' => 'Program Studi', 'route' => 'programs.index', 'active' => 'programs.*'],
        ['label' => 'Fasilitas', 'route' => 'facilities.index', 'active' => 'facilities.*'],
    ];
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ? $title.' — ' : '' }}{{ $site->site_name }}</title>
    <meta name="description" content="{{ $description ?? $site->tagline }}">
    <meta name="theme-color" content="#142C62">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="alternate icon" href="{{ asset('favicon.ico') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col">
    <a href="#konten" class="sr-only focus:not-sr-only focus:fixed focus:top-2 focus:left-2 focus:z-[60] focus:rounded-lg focus:bg-white focus:px-4 focus:py-2 focus:shadow">Lewati ke konten</a>

    {{-- Header + navigasi (menu hamburger memakai Alpine.js di layar < 1024 px) --}}
    <header x-data="{ open: false }" @keydown.escape.window="open = false"
            class="sticky top-0 z-50 border-b border-slate-200/70 bg-white/90 backdrop-blur supports-[backdrop-filter]:bg-white/80">
        <div class="container-page flex h-16 items-center justify-between gap-4 lg:h-[72px]">
            <a href="{{ route('home') }}" class="flex min-w-0 items-center gap-3">
                <x-logo class="size-10 shrink-0" />
                <span class="min-w-0 leading-tight">
                    <span class="block truncate text-[15px] font-extrabold text-brand-900 sm:text-base">{{ $site->site_name }}</span>
                    <span class="block truncate text-xs font-medium text-slate-500">{{ $site->tagline }}</span>
                </span>
            </a>

            <nav class="hidden items-center gap-1 lg:flex" aria-label="Menu utama">
                @foreach ($menu as $item)
                    @php $isActive = request()->routeIs($item['active']); @endphp
                    <a href="{{ route($item['route']) }}" @class([
                        'rounded-full px-3 py-2 text-sm font-semibold transition',
                        'bg-brand-50 text-brand-700' => $isActive,
                        'text-slate-600 hover:bg-slate-100 hover:text-slate-900' => ! $isActive,
                    ]) @if ($isActive) aria-current="page" @endif>{{ $item['label'] }}</a>
                @endforeach
            </nav>

            <div class="flex items-center gap-2">
                @auth
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-primary hidden sm:inline-flex">
                        <x-icon name="dashboard" class="size-4" /> Dasbor
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-primary hidden sm:inline-flex">
                        <x-icon name="log-in" class="size-4" /> Masuk
                    </a>
                @endauth
                <button type="button" @click="open = !open" class="inline-flex size-11 items-center justify-center rounded-full text-slate-700 hover:bg-slate-100 lg:hidden"
                        :aria-expanded="open.toString()" aria-controls="menu-mobile" aria-label="Buka menu">
                    <x-icon name="menu" class="size-6" x-show="!open" />
                    <x-icon name="x" class="size-6" x-show="open" x-cloak />
                </button>
            </div>
        </div>

        {{-- Panel menu mobile --}}
        <div id="menu-mobile" x-show="open" x-cloak x-transition.opacity.duration.150ms
             class="border-t border-slate-200 bg-white lg:hidden">
            <nav class="container-page flex flex-col gap-1 py-3" aria-label="Menu mobile">
                @foreach ($menu as $item)
                    @php $isActive = request()->routeIs($item['active']); @endphp
                    <a href="{{ route($item['route']) }}" @click="open = false" @class([
                        'flex min-h-11 items-center justify-between rounded-xl px-4 text-[15px] font-semibold',
                        'bg-brand-50 text-brand-700' => $isActive,
                        'text-slate-700 hover:bg-slate-50' => ! $isActive,
                    ])>
                        {{ $item['label'] }}
                        <x-icon name="chevron-right" class="size-4 opacity-60" />
                    </a>
                @endforeach
                @auth
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-primary mt-2 w-full sm:hidden"><x-icon name="dashboard" class="size-4" /> Dasbor</a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-primary mt-2 w-full sm:hidden"><x-icon name="log-in" class="size-4" /> Masuk</a>
                @endauth
            </nav>
        </div>
    </header>

    <main id="konten" class="flex-1">
        {{ $slot }}
    </main>

    {{-- Footer --}}
    <footer class="mt-16 bg-brand-950 text-slate-300">
        <div class="container-page grid grid-cols-1 gap-10 py-12 sm:grid-cols-2 lg:grid-cols-4">
            <div class="sm:col-span-2 lg:col-span-1">
                <div class="flex items-center gap-3">
                    <x-logo class="size-11" />
                    <div>
                        <p class="font-extrabold text-white">{{ $site->site_name }}</p>
                        <p class="text-xs text-slate-400">{{ $site->tagline }}</p>
                    </div>
                </div>
                <p class="mt-4 text-sm leading-relaxed text-slate-400">{{ $site->footer_note }}</p>
            </div>

            <div>
                <h2 class="text-sm font-bold tracking-wide text-white uppercase">Tautan Cepat</h2>
                <ul class="mt-4 space-y-2.5 text-sm">
                    <li><a href="{{ route('profile') }}" class="hover:text-gold-300">Profil &amp; Visi-Misi</a></li>
                    <li><a href="{{ route('news.index') }}" class="hover:text-gold-300">Berita Kampus</a></li>
                    <li><a href="{{ route('announcements.index') }}" class="hover:text-gold-300">Pengumuman</a></li>
                    <li><a href="{{ route('facilities.index') }}" class="hover:text-gold-300">Fasilitas</a></li>
                </ul>
            </div>

            <div>
                <h2 class="text-sm font-bold tracking-wide text-white uppercase">Akademik</h2>
                <ul class="mt-4 space-y-2.5 text-sm">
                    <li><a href="{{ route('calendar.index') }}" class="hover:text-gold-300">Kalender Akademik</a></li>
                    <li><a href="{{ route('calendar.index', ['semester' => 'semua']) }}" class="hover:text-gold-300">Agenda Satu Tahun</a></li>
                    <li><a href="{{ route('programs.index') }}" class="hover:text-gold-300">Program Studi</a></li>
                    <li><a href="{{ route('login') }}" class="hover:text-gold-300">Masuk Admin/Editor</a></li>
                </ul>
            </div>

            <div>
                <h2 class="text-sm font-bold tracking-wide text-white uppercase">Kontak</h2>
                <ul class="mt-4 space-y-3 text-sm">
                    <li class="flex gap-3"><x-icon name="map-pin" class="mt-0.5 size-4 shrink-0 text-gold-400" /><span>{{ $site->address }}</span></li>
                    @if ($site->phone)
                        <li class="flex gap-3"><x-icon name="phone" class="mt-0.5 size-4 shrink-0 text-gold-400" /><span>{{ $site->phone }}</span></li>
                    @endif
                    @if ($site->email)
                        <li class="flex gap-3"><x-icon name="mail" class="mt-0.5 size-4 shrink-0 text-gold-400" /><span class="break-all">{{ $site->email }}</span></li>
                    @endif
                </ul>
            </div>
        </div>
        <div class="border-t border-white/10">
            <div class="container-page flex flex-col gap-2 py-5 text-xs text-slate-400 sm:flex-row sm:items-center sm:justify-between">
                <p>&copy; {{ now()->year }} {{ $site->site_name }}. Proyek UAS Praktik Web — data fiktif.</p>
                <p>Dibangun dengan Laravel 13, Tailwind CSS, dan Alpine.js.</p>
            </div>
        </div>
    </footer>
</body>
</html>
