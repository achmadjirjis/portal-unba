<x-layouts.public :title="$program->degree.' '.$program->name" :description="$program->description">
    <x-page-header :title="$program->degree.' '.$program->name" :subtitle="$program->faculty" icon="graduation-cap"
        :crumbs="['Program Studi' => route('programs.index'), $program->name => null]" />

    <div class="container-page mt-8 grid grid-cols-1 gap-8 lg:grid-cols-3">
        <article class="card overflow-hidden lg:col-span-2">
            @if ($program->image_url)
                <img src="{{ $program->image_url }}" alt="{{ $program->name }}" class="aspect-[16/9] w-full object-cover">
            @endif
            <div class="p-6 sm:p-8">
                <h2 class="text-lg font-extrabold text-slate-900">Tentang program studi</h2>
                <p class="mt-2 leading-relaxed text-slate-700">{{ $program->description ?: 'Deskripsi program studi belum tersedia.' }}</p>
                <a href="{{ route('programs.index') }}" class="btn btn-outline mt-6"><x-icon name="arrow-left" class="size-4" /> Semua program studi</a>
            </div>
        </article>

        <aside class="space-y-4">
            <dl class="card divide-y divide-slate-100">
                <div class="flex items-center justify-between gap-4 p-4"><dt class="text-sm text-slate-500">Jenjang</dt><dd class="font-bold text-slate-900">{{ $program->degree }}</dd></div>
                <div class="flex items-center justify-between gap-4 p-4"><dt class="text-sm text-slate-500">Akreditasi</dt><dd class="font-bold text-slate-900">{{ $program->accreditation ?: '-' }}</dd></div>
                <div class="flex items-center justify-between gap-4 p-4"><dt class="text-sm text-slate-500">Ketua Prodi</dt><dd class="text-right font-bold text-slate-900">{{ $program->head_name ?: '-' }}</dd></div>
                <div class="flex items-center justify-between gap-4 p-4"><dt class="text-sm text-slate-500">Fakultas</dt><dd class="text-right font-bold text-slate-900">{{ $program->faculty }}</dd></div>
            </dl>
            @if ($sameFaculty->isNotEmpty())
                <div class="card p-5">
                    <h2 class="font-extrabold text-slate-900">Satu fakultas</h2>
                    <ul class="mt-3 space-y-2">
                        @foreach ($sameFaculty as $item)
                            <li><a href="{{ route('programs.show', $item->slug) }}" class="text-sm font-semibold text-brand-700 hover:underline">{{ $item->degree }} {{ $item->name }}</a></li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </aside>
    </div>
</x-layouts.public>
