<x-layouts.admin title="Pengumuman">
    <x-admin.page-header title="Pengumuman" subtitle="Kelola pengumuman resmi; tandai yang penting." :action="route('admin.announcements.create')" action-label="Tambah Pengumuman" />

    <x-admin.search :value="$search" placeholder="Cari judul pengumuman…" />

    @if ($announcements->isEmpty())
        <x-empty-state icon="megaphone" title="Belum ada pengumuman" />
    @else
        <div class="card overflow-hidden">
            <ul class="divide-y divide-slate-100">
                @foreach ($announcements as $item)
                    <li class="flex items-center gap-4 p-4">
                        <span @class(['inline-flex size-10 shrink-0 items-center justify-center rounded-xl', 'bg-rose-50 text-rose-600' => $item->is_important, 'bg-brand-50 text-brand-600' => ! $item->is_important])>
                            <x-icon :name="$item->is_important ? 'bell' : 'megaphone'" class="size-5" />
                        </span>
                        <div class="min-w-0 flex-1">
                            <p class="font-semibold text-slate-900">{{ $item->title }}</p>
                            <p class="mt-0.5 text-xs text-slate-500">{{ $item->display_date }} · {{ $item->author?->name ?? '—' }}
                                @if ($item->is_important) · <span class="font-semibold text-rose-600">Penting</span>@endif
                                @unless ($item->is_published) · <span class="font-semibold">Draf</span>@endunless
                            </p>
                        </div>
                        <x-admin.actions :edit="route('admin.announcements.edit', $item)" :destroy="route('admin.announcements.destroy', $item)" :label="'pengumuman '.$item->title" />
                    </li>
                @endforeach
            </ul>
        </div>
        <div class="mt-6">{{ $announcements->links() }}</div>
    @endif
</x-layouts.admin>
