<x-layouts.public title="Program Studi">
    <x-page-header title="Program Studi" icon="graduation-cap" subtitle="Pilihan program diploma, sarjana, dan pascasarjana di Universitas Negeri Banua."
        :crumbs="['Program Studi' => null]" />

    <div class="container-page mt-8">
        <div class="flex flex-wrap gap-2" aria-label="Filter jenjang">
            <a href="{{ route('programs.index') }}" @class(['btn', 'btn-primary' => ! $degree, 'btn-outline' => $degree])>Semua</a>
            @foreach ($degrees as $item)
                <a href="{{ route('programs.index', ['jenjang' => $item]) }}" @class(['btn', 'btn-primary' => $degree === $item, 'btn-outline' => $degree !== $item])>{{ $item }}</a>
            @endforeach
        </div>

        <div class="mt-6 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($programs as $program)
                <article class="card flex flex-col overflow-hidden">
                    @if ($program->image_url)
                        <img src="{{ $program->image_url }}" alt="{{ $program->name }}" loading="lazy" class="aspect-[16/9] w-full object-cover">
                    @else
                        <x-image-placeholder icon="graduation-cap" tone="violet" class="aspect-[16/9] w-full" />
                    @endif
                    <div class="flex flex-1 flex-col p-5">
                        <div class="flex flex-wrap gap-2">
                            <span class="badge bg-brand-50 text-brand-700 ring-brand-200">{{ $program->degree }}</span>
                            @if ($program->accreditation)
                                <span class="badge bg-gold-50 text-gold-700 ring-gold-200">Akreditasi {{ $program->accreditation }}</span>
                            @endif
                        </div>
                        <h2 class="mt-3 text-lg font-bold text-slate-900">{{ $program->name }}</h2>
                        <p class="text-sm text-slate-500">{{ $program->faculty }}</p>
                        <p class="mt-2 line-clamp-3 text-sm text-slate-600">{{ $program->description }}</p>
                        <a href="{{ route('programs.show', $program->slug) }}" class="mt-auto inline-flex items-center gap-1 pt-4 text-sm font-semibold text-brand-700 hover:text-brand-900">
                            Detail program studi <x-icon name="arrow-right" class="size-4" />
                        </a>
                    </div>
                </article>
            @empty
                <x-empty-state class="sm:col-span-2 lg:col-span-3" icon="graduation-cap" title="Tidak ada program studi untuk jenjang ini" />
            @endforelse
        </div>
    </div>
</x-layouts.public>
