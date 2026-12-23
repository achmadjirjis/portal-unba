<x-layouts.admin title="Dasbor">
    <x-admin.page-header title="Halo, {{ auth()->user()->name }} 👋"
        subtitle="Semester berjalan: {{ \App\Models\AcademicEvent::SEMESTERS[$period['semester']] }} {{ $period['year'] }} · Peran Anda: {{ auth()->user()->role_label }}" />

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3">
        @foreach ($stats as $stat)
            <a href="{{ route($stat['route']) }}" class="card group flex items-center gap-4 p-5 transition hover:shadow-md">
                <span class="inline-flex size-12 items-center justify-center rounded-xl bg-brand-50 text-brand-600 group-hover:bg-brand-600 group-hover:text-white">
                    <x-icon :name="$stat['icon']" class="size-6" />
                </span>
                <span>
                    <span class="block text-2xl font-extrabold text-slate-900">{{ $stat['value'] }}</span>
                    <span class="block text-sm text-slate-500">{{ $stat['label'] }}</span>
                </span>
                <x-icon name="chevron-right" class="ml-auto size-5 text-slate-300 group-hover:text-brand-600" />
            </a>
        @endforeach
    </div>

    <div class="mt-6 grid grid-cols-1 gap-6 xl:grid-cols-2">
        <section class="card p-5 sm:p-6">
            <div class="flex items-center justify-between gap-3">
                <h2 class="text-lg font-extrabold text-slate-900">Agenda terdekat</h2>
                <a href="{{ route('admin.academic-events.create') }}" class="btn btn-outline"><x-icon name="plus" class="size-4" /> Agenda</a>
            </div>
            <ul class="mt-4 divide-y divide-slate-100">
                @forelse ($upcomingEvents as $event)
                    <li class="flex items-center gap-3 py-3">
                        <span class="size-2.5 shrink-0 rounded-full {{ $event->styles['dot'] }}"></span>
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-sm font-semibold text-slate-800">{{ $event->title }}</p>
                            <p class="text-xs text-slate-500">{{ $event->date_range }} · {{ $event->category_label }}</p>
                        </div>
                        <span class="badge {{ \App\Models\AcademicEvent::STATUS_STYLES[$event->status] }}">{{ $event->status_label }}</span>
                    </li>
                @empty
                    <li class="py-6 text-sm text-slate-500">Belum ada agenda.</li>
                @endforelse
            </ul>
        </section>

        <section class="card p-5 sm:p-6">
            <div class="flex items-center justify-between gap-3">
                <h2 class="text-lg font-extrabold text-slate-900">Berita terbaru</h2>
                <a href="{{ route('admin.news.create') }}" class="btn btn-outline"><x-icon name="plus" class="size-4" /> Berita</a>
            </div>
            <ul class="mt-4 divide-y divide-slate-100">
                @forelse ($latestNews as $item)
                    <li class="flex items-center gap-3 py-3">
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-sm font-semibold text-slate-800">{{ $item->title }}</p>
                            <p class="text-xs text-slate-500">{{ $item->display_date }} · {{ $item->author?->name ?? '—' }}</p>
                        </div>
                        <span @class(['badge', 'bg-emerald-50 text-emerald-700 ring-emerald-200' => $item->is_published, 'bg-slate-100 text-slate-600 ring-slate-200' => ! $item->is_published])>
                            {{ $item->is_published ? 'Terbit' : 'Draf' }}
                        </span>
                    </li>
                @empty
                    <li class="py-6 text-sm text-slate-500">Belum ada berita.</li>
                @endforelse
            </ul>
        </section>
    </div>
</x-layouts.admin>
