<x-layouts.public title="Pengumuman">
    <x-page-header title="Pengumuman" icon="megaphone" subtitle="Informasi resmi untuk mahasiswa, dosen, dan tenaga kependidikan."
        :crumbs="['Pengumuman' => null]" />

    <div class="container-page mt-8 max-w-4xl">
        @if ($announcements->isEmpty())
            <x-empty-state icon="megaphone" title="Belum ada pengumuman" />
        @else
            <ul class="space-y-3">
                @foreach ($announcements as $announcement)
                    <li>
                        <a href="{{ route('announcements.show', $announcement->slug) }}" class="card group flex gap-4 p-5 transition hover:shadow-md">
                            <span @class([
                                'inline-flex size-11 shrink-0 items-center justify-center rounded-xl',
                                'bg-rose-50 text-rose-600' => $announcement->is_important,
                                'bg-brand-50 text-brand-600' => ! $announcement->is_important,
                            ])>
                                <x-icon :name="$announcement->is_important ? 'bell' : 'megaphone'" class="size-5" />
                            </span>
                            <span class="min-w-0 flex-1">
                                <span class="flex flex-wrap items-center gap-2 text-xs text-slate-500">
                                    @if ($announcement->is_important)
                                        <span class="badge bg-rose-50 text-rose-700 ring-rose-200">Penting</span>
                                    @endif
                                    {{ $announcement->display_date }}
                                </span>
                                <span class="mt-1 block font-bold leading-snug text-slate-900 group-hover:text-brand-700">{{ $announcement->title }}</span>
                                <span class="mt-1 line-clamp-2 block text-sm text-slate-600">{{ $announcement->summary }}</span>
                            </span>
                            <x-icon name="chevron-right" class="mt-3 hidden size-5 shrink-0 text-slate-400 sm:block" />
                        </a>
                    </li>
                @endforeach
            </ul>
            <div class="mt-8">{{ $announcements->links() }}</div>
        @endif
    </div>
</x-layouts.public>
