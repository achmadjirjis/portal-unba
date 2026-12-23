@props(['eyebrow' => null, 'title', 'href' => null, 'linkLabel' => 'Lihat semua', 'light' => false])
<div class="mb-6 flex flex-wrap items-end justify-between gap-3 sm:mb-8">
    <div>
        @if ($eyebrow)
            <p @class(['text-xs font-bold tracking-[0.18em] uppercase', 'text-gold-600' => ! $light, 'text-gold-400' => $light])>{{ $eyebrow }}</p>
        @endif
        <h2 @class(['mt-1 text-2xl font-extrabold tracking-tight text-balance sm:text-3xl', 'text-brand-950' => ! $light, 'text-white' => $light])>{{ $title }}</h2>
    </div>
    @if ($href)
        <a href="{{ $href }}" @class(['group inline-flex min-h-11 items-center gap-1.5 text-sm font-semibold', 'text-brand-700 hover:text-brand-900' => ! $light, 'text-gold-300 hover:text-gold-200' => $light])>
            {{ $linkLabel }}
            <x-icon name="arrow-right" class="size-4 transition group-hover:translate-x-0.5" />
        </a>
    @endif
</div>
