<x-layouts.public title="Fasilitas">
    <x-page-header title="Fasilitas Kampus" icon="building" subtitle="Sarana pendukung pembelajaran, riset, dan kegiatan mahasiswa."
        :crumbs="['Fasilitas' => null]" />

    {{-- Modal detail fasilitas memakai Alpine.js --}}
    <div class="container-page mt-8" x-data="{ selected: null }" @keydown.escape.window="selected = null">
        @if ($facilities->isEmpty())
            <x-empty-state icon="building" title="Belum ada data fasilitas" />
        @else
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($facilities as $facility)
                    <article class="card group flex flex-col overflow-hidden">
                        <button type="button" class="block text-left" @click="selected = {{ Js::from(['name' => $facility->name, 'description' => $facility->description, 'image' => $facility->image_url]) }}">
                            @if ($facility->image_url)
                                <img src="{{ $facility->image_url }}" alt="{{ $facility->name }}" loading="lazy" class="aspect-[4/3] w-full object-cover transition duration-300 group-hover:scale-[1.02]">
                            @else
                                <x-image-placeholder icon="building" tone="teal" class="aspect-[4/3] w-full" />
                            @endif
                            <span class="block p-5">
                                <span class="block text-lg font-bold text-slate-900">{{ $facility->name }}</span>
                                <span class="mt-1 line-clamp-2 block text-sm text-slate-600">{{ $facility->description }}</span>
                                <span class="mt-3 inline-flex items-center gap-1 text-sm font-semibold text-brand-700">Lihat detail <x-icon name="arrow-right" class="size-4" /></span>
                            </span>
                        </button>
                    </article>
                @endforeach
            </div>
        @endif

        <div x-show="selected" x-cloak x-transition.opacity class="fixed inset-0 z-[70] flex items-end justify-center bg-slate-950/60 p-0 sm:items-center sm:p-6" @click.self="selected = null" role="dialog" aria-modal="true">
            <div class="max-h-[90vh] w-full max-w-lg overflow-y-auto rounded-t-3xl bg-white shadow-xl sm:rounded-3xl" x-show="selected" x-transition>
                <template x-if="selected && selected.image">
                    <img :src="selected.image" :alt="selected.name" class="aspect-[16/9] w-full object-cover">
                </template>
                <div class="p-6">
                    <h2 class="text-xl font-extrabold text-slate-900" x-text="selected?.name"></h2>
                    <p class="mt-2 leading-relaxed text-slate-600" x-text="selected?.description"></p>
                    <button type="button" class="btn btn-primary mt-6 w-full sm:w-auto" @click="selected = null">Tutup</button>
                </div>
            </div>
        </div>
    </div>
</x-layouts.public>
