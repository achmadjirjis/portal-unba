@props(['title', 'subtitle' => null, 'crumbs' => [], 'icon' => null])
{{-- Header halaman dalam (pita navy dengan breadcrumb). --}}
<section class="relative overflow-hidden bg-brand-900 text-white">
    <div class="pointer-events-none absolute inset-0 opacity-40" aria-hidden="true">
        <div class="absolute -top-24 -right-24 size-72 rounded-full bg-brand-600 blur-3xl"></div>
        <div class="absolute -bottom-32 left-1/3 size-72 rounded-full bg-gold-500/40 blur-3xl"></div>
    </div>
    <div class="container-page relative py-10 sm:py-14">
        <nav aria-label="Breadcrumb" class="mb-4 flex flex-wrap items-center gap-1.5 text-xs font-medium text-brand-200 sm:text-sm">
            <a href="{{ route('home') }}" class="hover:text-white">Beranda</a>
            @foreach ($crumbs as $label => $url)
                <x-icon name="chevron-right" class="size-3.5 opacity-70" />
                @if ($url)
                    <a href="{{ $url }}" class="hover:text-white">{{ $label }}</a>
                @else
                    <span class="text-white">{{ $label }}</span>
                @endif
            @endforeach
        </nav>
        <div class="flex items-start gap-4">
            @if ($icon)
                <span class="hidden size-14 shrink-0 items-center justify-center rounded-2xl bg-white/10 ring-1 ring-white/20 sm:inline-flex">
                    <x-icon :name="$icon" class="size-7 text-gold-400" />
                </span>
            @endif
            <div class="min-w-0">
                <h1 class="text-2xl font-extrabold tracking-tight text-balance sm:text-4xl">{{ $title }}</h1>
                @if ($subtitle)
                    <p class="mt-2 max-w-3xl text-sm text-brand-100 sm:text-base">{{ $subtitle }}</p>
                @endif
                {{ $slot }}
            </div>
        </div>
    </div>
</section>
