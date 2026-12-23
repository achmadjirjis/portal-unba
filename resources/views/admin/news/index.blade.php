<x-layouts.admin title="Berita">
    <x-admin.page-header title="Berita" subtitle="Kelola berita kampus beserta gambarnya." :action="route('admin.news.create')" action-label="Tambah Berita" />

    <x-admin.search :value="$search" placeholder="Cari judul berita…" />

    @if ($news->isEmpty())
        <x-empty-state icon="newspaper" title="Belum ada berita" />
    @else
        <div class="card overflow-hidden">
            <ul class="divide-y divide-slate-100">
                @foreach ($news as $item)
                    <li class="flex items-center gap-4 p-4">
                        @if ($item->image_url)
                            <img src="{{ $item->image_url }}" alt="" class="hidden size-16 shrink-0 rounded-xl object-cover sm:block">
                        @else
                            <x-image-placeholder icon="newspaper" class="hidden size-16 shrink-0 rounded-xl sm:flex" />
                        @endif
                        <div class="min-w-0 flex-1">
                            <p class="font-semibold text-slate-900">{{ $item->title }}</p>
                            <p class="mt-0.5 text-xs text-slate-500">{{ $item->display_date }} · {{ $item->author?->name ?? '—' }} · <span class="font-mono">/berita/{{ $item->slug }}</span></p>
                        </div>
                        <span @class(['badge hidden sm:inline-flex', 'bg-emerald-50 text-emerald-700 ring-emerald-200' => $item->is_published, 'bg-slate-100 text-slate-600 ring-slate-200' => ! $item->is_published])>
                            {{ $item->is_published ? 'Terbit' : 'Draf' }}
                        </span>
                        <x-admin.actions :edit="route('admin.news.edit', $item)" :destroy="route('admin.news.destroy', $item)" :label="'berita '.$item->title" />
                    </li>
                @endforeach
            </ul>
        </div>
        <div class="mt-6">{{ $news->links() }}</div>
    @endif
</x-layouts.admin>
