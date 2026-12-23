<x-layouts.public :title="$announcement->title" :description="$announcement->summary">
    <x-page-header :title="$announcement->title" :crumbs="['Pengumuman' => route('announcements.index'), 'Detail' => null]">
        <p class="mt-3 flex flex-wrap items-center gap-3 text-sm text-brand-100">
            @if ($announcement->is_important)
                <span class="badge bg-rose-500 text-white ring-rose-400">Penting</span>
            @endif
            <span class="inline-flex items-center gap-1.5"><x-icon name="calendar" class="size-4" /> {{ $announcement->display_date }}</span>
        </p>
    </x-page-header>

    <div class="container-page mt-8 grid grid-cols-1 gap-8 lg:grid-cols-3">
        <article class="card p-6 sm:p-8 lg:col-span-2">
            <div class="prose-content text-[15px] sm:text-base">
                @foreach (preg_split('/\R{2,}/', $announcement->body) as $paragraph)
                    <p>{{ $paragraph }}</p>
                @endforeach
            </div>
            <a href="{{ route('announcements.index') }}" class="btn btn-outline mt-4"><x-icon name="arrow-left" class="size-4" /> Semua pengumuman</a>
        </article>
        <aside class="card p-6">
            <h2 class="font-extrabold text-slate-900">Pengumuman lainnya</h2>
            <ul class="mt-3 divide-y divide-slate-100">
                @foreach ($others as $item)
                    <li><a href="{{ route('announcements.show', $item->slug) }}" class="block py-3 text-sm font-semibold text-slate-700 hover:text-brand-700">{{ $item->title }}
                        <span class="mt-0.5 block text-xs font-normal text-slate-500">{{ $item->display_date }}</span></a></li>
                @endforeach
            </ul>
        </aside>
    </div>
</x-layouts.public>
