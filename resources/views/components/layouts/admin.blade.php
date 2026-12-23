@props(['title' => 'Dasbor'])
@php
    $user = auth()->user();
    $menu = [
        ['label' => 'Dasbor', 'icon' => 'dashboard', 'route' => 'admin.dashboard', 'active' => 'admin.dashboard', 'roles' => ['admin', 'editor']],
        ['label' => 'Kalender Akademik', 'icon' => 'calendar-days', 'route' => 'admin.academic-events.index', 'active' => 'admin.academic-events.*', 'roles' => ['admin', 'editor']],
        ['label' => 'Berita', 'icon' => 'newspaper', 'route' => 'admin.news.index', 'active' => 'admin.news.*', 'roles' => ['admin', 'editor']],
        ['label' => 'Pengumuman', 'icon' => 'megaphone', 'route' => 'admin.announcements.index', 'active' => 'admin.announcements.*', 'roles' => ['admin', 'editor']],
        ['label' => 'Program Studi', 'icon' => 'graduation-cap', 'route' => 'admin.study-programs.index', 'active' => 'admin.study-programs.*', 'roles' => ['admin']],
        ['label' => 'Fasilitas', 'icon' => 'building', 'route' => 'admin.facilities.index', 'active' => 'admin.facilities.*', 'roles' => ['admin']],
        ['label' => 'Pengaturan Situs', 'icon' => 'settings', 'route' => 'admin.settings.edit', 'active' => 'admin.settings.*', 'roles' => ['admin']],
        ['label' => 'Pengguna', 'icon' => 'users', 'route' => 'admin.users.index', 'active' => 'admin.users.*', 'roles' => ['admin']],
    ];
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} — Admin {{ $site->site_short_name }}</title>
    <meta name="robots" content="noindex">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-100" x-data="{ sidebar: false }" @keydown.escape.window="sidebar = false">
    {{-- Latar gelap saat drawer terbuka (mobile) --}}
    <div x-show="sidebar" x-cloak x-transition.opacity class="fixed inset-0 z-40 bg-slate-950/50 lg:hidden" @click="sidebar = false"></div>

    {{-- Sidebar: tetap di desktop, drawer di mobile --}}
    <aside class="fixed inset-y-0 left-0 z-50 flex w-72 -translate-x-full flex-col bg-brand-950 text-slate-300 transition-transform duration-200 data-[open=true]:translate-x-0 lg:translate-x-0"
           :data-open="sidebar.toString()" aria-label="Menu admin">
        <div class="flex h-16 items-center justify-between gap-3 border-b border-white/10 px-5">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
                <x-logo class="size-9" />
                <span class="leading-tight">
                    <span class="block text-sm font-extrabold text-white">Admin {{ $site->site_short_name }}</span>
                    <span class="block text-xs text-slate-400">Panel pengelola konten</span>
                </span>
            </a>
            <button type="button" class="inline-flex size-11 items-center justify-center rounded-full hover:bg-white/10 lg:hidden" @click="sidebar = false" aria-label="Tutup menu">
                <x-icon name="x" class="size-5" />
            </button>
        </div>

        <nav class="flex-1 space-y-1 overflow-y-auto p-3">
            @foreach ($menu as $item)
                @continue(! $user->hasRole(...$item['roles']))
                @php $active = request()->routeIs($item['active']); @endphp
                <a href="{{ route($item['route']) }}" @class([
                    'flex min-h-11 items-center gap-3 rounded-xl px-3 text-sm font-semibold transition',
                    'bg-white/10 text-white' => $active,
                    'hover:bg-white/5 hover:text-white' => ! $active,
                ])>
                    <x-icon :name="$item['icon']" :class="$active ? 'size-5 text-gold-400' : 'size-5'" />
                    {{ $item['label'] }}
                </a>
            @endforeach
        </nav>

        <div class="border-t border-white/10 p-3">
            <a href="{{ route('home') }}" target="_blank" class="flex min-h-11 items-center gap-3 rounded-xl px-3 text-sm font-semibold hover:bg-white/5 hover:text-white">
                <x-icon name="external-link" class="size-5" /> Lihat situs publik
            </a>
        </div>
    </aside>

    <div class="lg:pl-72">
        {{-- Topbar --}}
        <header class="sticky top-0 z-30 flex h-16 items-center gap-3 border-b border-slate-200 bg-white/90 px-4 backdrop-blur sm:px-6">
            <button type="button" class="inline-flex size-11 items-center justify-center rounded-full text-slate-700 hover:bg-slate-100 lg:hidden" @click="sidebar = true" aria-label="Buka menu">
                <x-icon name="menu" class="size-6" />
            </button>
            <nav aria-label="Breadcrumb" class="hidden min-w-0 items-center gap-1.5 text-sm text-slate-500 sm:flex">
                <a href="{{ route('admin.dashboard') }}" class="hover:text-slate-800">Admin</a>
                <x-icon name="chevron-right" class="size-4" />
                <span class="truncate font-semibold text-slate-800">{{ $title }}</span>
            </nav>

            <div class="ml-auto flex items-center gap-2" x-data="{ menu: false }">
                <div class="relative">
                    <button type="button" @click="menu = !menu" @click.outside="menu = false" class="flex min-h-11 items-center gap-2 rounded-full py-1 pr-3 pl-1 hover:bg-slate-100">
                        <span class="inline-flex size-9 items-center justify-center rounded-full bg-brand-900 text-sm font-bold text-gold-400">{{ $user->initials }}</span>
                        <span class="hidden text-left leading-tight sm:block">
                            <span class="block text-sm font-semibold text-slate-800">{{ $user->name }}</span>
                            <span class="block text-xs text-slate-500">{{ $user->role_label }}</span>
                        </span>
                        <x-icon name="chevron-down" class="size-4 text-slate-500" />
                    </button>
                    <div x-show="menu" x-cloak x-transition class="absolute right-0 mt-2 w-56 rounded-2xl bg-white p-2 shadow-lg ring-1 ring-slate-200">
                        <p class="px-3 py-2 text-xs text-slate-500">Masuk sebagai <span class="font-semibold text-slate-700">{{ $user->email }}</span></p>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="flex min-h-11 w-full items-center gap-2 rounded-xl px-3 text-sm font-semibold text-rose-600 hover:bg-rose-50">
                                <x-icon name="log-out" class="size-4" /> Keluar
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        <main class="p-4 sm:p-6 lg:p-8">
            <x-admin.flash />
            {{ $slot }}
        </main>
    </div>
</body>
</html>
