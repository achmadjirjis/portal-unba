<x-layouts.public :title="$news->title" :description="$news->summary">
    <x-page-header :title="$news->title" :crumbs="['Berita' => route('news.index'), 'Detail' => null]">
        <p class="mt-3 flex flex-wrap items-center gap-x-4 gap-y-1 text-sm text-brand-100">
            <span class="inline-flex items-center gap-1.5"><x-icon name="calendar" class="size-4" /> {{ $news->display_date }}</span>
            @if ($news->author)
                <span class="inline-flex items-center gap-1.5"><x-icon name="user" class="size-4" /> {{ $news->author->name }}</span>
            @endif
        </p>
    </x-page-header>

    <div class="container-page mt-8 grid grid-cols-1 gap-8 lg:grid-cols-3">
        <article class="card overflow-hidden lg:col-span-2">
            @if ($news->image_url)
                <img src="{{ $news->image_url }}" alt="{{ $news->title }}" class="aspect-[16/9] w-full object-cover">
            @endif
            <div class="prose-content p-6 text-[15px] sm:p-8 sm:text-base">
                @foreach (preg_split('/\R{2,}/', $news->body) as $paragraph)
                    <p>{{ $paragraph }}</p>
                @endforeach
            </div>
            <div class="border-t border-slate-100 px-6 py-4 sm:px-8">
                <a href="{{ route('news.index') }}" class="btn btn-outline"><x-icon name="arrow-left" class="size-4" /> Semua berita</a>
            </div>
        </article>

        <aside class="space-y-4">
            <h2 class="text-lg font-extrabold text-slate-900">Berita lainnya</h2>
            @foreach ($related as $item)
                <a href="{{ route('news.show', $item->slug) }}" class="card group flex gap-3 p-3">
                    @if ($item->image_url)
                        <img src="{{ $item->image_url }}" alt="" class="size-20 shrink-0 rounded-xl object-cover">
                    @else
                        <x-image-placeholder icon="newspaper" class="size-20 shrink-0 rounded-xl" />
                    @endif
                    <span class="min-w-0">
                        <span class="line-clamp-2 text-sm font-semibold text-slate-800 group-hover:text-brand-700">{{ $item->title }}</span>
                        <span class="mt-1 block text-xs text-slate-500">{{ $item->display_date }}</span>
                    </span>
                </a>
            @endforeach
        </aside>
    </div>
</x-layouts.public>
