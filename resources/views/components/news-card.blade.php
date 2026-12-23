@props(['news', 'icons' => ['newspaper', 'award', 'graduation-cap', 'handshake', 'flask', 'globe']])
<article class="card group flex h-full flex-col overflow-hidden transition hover:-translate-y-0.5 hover:shadow-md">
    <a href="{{ route('news.show', $news->slug) }}" class="block aspect-[16/9] overflow-hidden bg-slate-100">
        @if ($news->image_url)
            <img src="{{ $news->image_url }}" alt="{{ $news->title }}" loading="lazy" class="size-full object-cover transition duration-300 group-hover:scale-105">
        @else
            <x-image-placeholder :icon="$icons[$news->id % count($icons)]" class="size-full" />
        @endif
    </a>
    <div class="flex flex-1 flex-col p-5">
        <p class="flex items-center gap-1.5 text-xs font-semibold text-slate-500">
            <x-icon name="calendar" class="size-3.5" /> {{ $news->display_date }}
        </p>
        <h3 class="mt-2 line-clamp-2 text-lg font-bold leading-snug text-slate-900">
            <a href="{{ route('news.show', $news->slug) }}" class="hover:text-brand-700">{{ $news->title }}</a>
        </h3>
        <p class="mt-2 line-clamp-3 text-sm text-slate-600">{{ $news->summary }}</p>
        <a href="{{ route('news.show', $news->slug) }}" class="mt-auto inline-flex items-center gap-1 pt-4 text-sm font-semibold text-brand-700 hover:text-brand-900">
            Baca selengkapnya <x-icon name="arrow-right" class="size-4" />
        </a>
    </div>
</article>
