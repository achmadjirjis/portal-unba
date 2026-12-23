<x-layouts.admin title="Fasilitas">
    <x-admin.page-header title="Fasilitas" subtitle="Khusus admin. Urutan menentukan posisi tampil di situs." :action="route('admin.facilities.create')" action-label="Tambah Fasilitas" />

    <x-admin.search :value="$search" placeholder="Cari nama fasilitas…" />

    @if ($facilities->isEmpty())
        <x-empty-state icon="building" title="Belum ada fasilitas" />
    @else
        <div class="card overflow-hidden">
            <ul class="divide-y divide-slate-100">
                @foreach ($facilities as $facility)
                    <li class="flex items-center gap-4 p-4">
                        <span class="w-8 shrink-0 text-center text-sm font-bold text-slate-400">#{{ $facility->sort_order }}</span>
                        @if ($facility->image_url)
                            <img src="{{ $facility->image_url }}" alt="" class="hidden size-14 shrink-0 rounded-xl object-cover sm:block">
                        @else
                            <x-image-placeholder icon="building" tone="teal" class="hidden size-14 shrink-0 rounded-xl sm:flex" />
                        @endif
                        <div class="min-w-0 flex-1">
                            <p class="font-semibold text-slate-900">{{ $facility->name }}</p>
                            <p class="mt-0.5 line-clamp-1 text-xs text-slate-500">{{ $facility->description }}</p>
                        </div>
                        <x-admin.actions :edit="route('admin.facilities.edit', $facility)" :destroy="route('admin.facilities.destroy', $facility)" :label="'fasilitas '.$facility->name" />
                    </li>
                @endforeach
            </ul>
        </div>
        <div class="mt-6">{{ $facilities->links() }}</div>
    @endif
</x-layouts.admin>
