<x-layouts.public :title="$event->title" :description="$event->description">
    <x-page-header :title="$event->title" icon="calendar-check"
        :subtitle="'Semester '.$event->semester_label.' · Tahun Akademik '.$event->academic_year"
        :crumbs="['Kalender Akademik' => route('calendar.index', ['tahun' => $event->academic_year, 'semester' => $event->semester]), $event->title => null]" />

    <div class="container-page mt-8 grid grid-cols-1 gap-6 lg:grid-cols-3">
        <article class="card p-6 sm:p-8 lg:col-span-2">
            <div class="flex flex-wrap gap-2"><x-event-badges :event="$event" /></div>

            <dl class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div class="rounded-2xl bg-slate-50 p-4">
                    <dt class="flex items-center gap-2 text-xs font-bold tracking-wide text-slate-500 uppercase"><x-icon name="calendar" class="size-4" /> Tanggal</dt>
                    <dd class="mt-1 font-bold text-slate-900">{{ $event->date_range }}</dd>
                    <dd class="text-sm text-slate-500">{{ $event->duration_days }} hari</dd>
                </div>
                <div class="rounded-2xl bg-slate-50 p-4">
                    <dt class="flex items-center gap-2 text-xs font-bold tracking-wide text-slate-500 uppercase"><x-icon name="map-pin" class="size-4" /> Lokasi</dt>
                    <dd class="mt-1 font-bold text-slate-900">{{ $event->location ?: 'Menyesuaikan' }}</dd>
                </div>
                <div class="rounded-2xl bg-slate-50 p-4">
                    <dt class="flex items-center gap-2 text-xs font-bold tracking-wide text-slate-500 uppercase"><x-icon name="layers" class="size-4" /> Semester</dt>
                    <dd class="mt-1 font-bold text-slate-900">{{ $event->semester_label }}</dd>
                </div>
                <div class="rounded-2xl bg-slate-50 p-4">
                    <dt class="flex items-center gap-2 text-xs font-bold tracking-wide text-slate-500 uppercase"><x-icon name="graduation-cap" class="size-4" /> Tahun Akademik</dt>
                    <dd class="mt-1 font-bold text-slate-900">{{ $event->academic_year }}</dd>
                </div>
            </dl>

            @if ($event->description)
                <h2 class="mt-8 text-lg font-extrabold text-slate-900">Keterangan</h2>
                <p class="mt-2 leading-relaxed text-slate-700">{{ $event->description }}</p>
            @endif

            <a href="{{ route('calendar.index', ['tahun' => $event->academic_year, 'semester' => $event->semester]) }}" class="btn btn-outline mt-8">
                <x-icon name="arrow-left" class="size-4" /> Kembali ke kalender
            </a>
        </article>

        <aside class="card p-6">
            <h2 class="font-extrabold text-slate-900">Agenda lain semester ini</h2>
            <ul class="mt-4 space-y-3">
                @forelse ($related as $item)
                    <li>
                        <a href="{{ route('calendar.show', $item->slug) }}" class="group flex gap-3 rounded-xl p-2 hover:bg-slate-50">
                            <span class="mt-1.5 size-2.5 shrink-0 rounded-full {{ $item->styles['dot'] }}"></span>
                            <span class="min-w-0">
                                <span class="block text-sm font-semibold text-slate-800 group-hover:text-brand-700">{{ $item->title }}</span>
                                <span class="block text-xs text-slate-500">{{ $item->date_range }}</span>
                            </span>
                        </a>
                    </li>
                @empty
                    <li class="text-sm text-slate-500">Tidak ada agenda lain.</li>
                @endforelse
            </ul>
        </aside>
    </div>
</x-layouts.public>
