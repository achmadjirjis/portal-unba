@php
    use App\Models\AcademicEvent;

    $semesterTabs = AcademicEvent::SEMESTERS + ['semua' => 'Semua'];
    $semesterText = $semester === 'semua' ? 'Semua Semester' : 'Semester '.AcademicEvent::SEMESTERS[$semester];
    $isCurrent = $year === $period['year'] && $semester === $period['semester'];
@endphp
<x-layouts.public title="Kalender Akademik" description="Kalender akademik {{ $site->site_name }} dengan filter tahun akademik dan semester.">
    <x-page-header title="Kalender Akademik" icon="calendar-days"
        subtitle="Jadwal registrasi, perkuliahan, ujian, libur, dan wisuda. Pilih tahun akademik dan semester untuk menyaring agenda."
        :crumbs="['Kalender Akademik' => null]" />

    <div class="container-page -mt-8 relative">
        {{-- ============ FILTER (form GET, Alpine.js auto-submit) ============ --}}
        <form method="GET" action="{{ route('calendar.index') }}" x-data class="card p-4 sm:p-6" aria-label="Filter kalender akademik">
            <input type="hidden" name="semester" value="{{ $semester }}">

            <div class="grid grid-cols-1 gap-4 lg:grid-cols-12 lg:items-end">
                <div class="lg:col-span-3">
                    <label for="tahun" class="form-label">Tahun Akademik</label>
                    <select id="tahun" name="tahun" class="form-input" @change="$el.form.requestSubmit()">
                        @foreach ($years as $option)
                            <option value="{{ $option }}" @selected($option === $year)>{{ $option }}{{ $option === $period['year'] ? ' (berjalan)' : '' }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="lg:col-span-6">
                    <span class="form-label">Semester</span>
                    <div class="grid grid-cols-2 gap-1 rounded-2xl bg-slate-100 p-1 sm:grid-cols-4" role="tablist" aria-label="Pilih semester">
                        @foreach ($semesterTabs as $key => $label)
                            @php $active = $semester === $key; @endphp
                            <a href="{{ route('calendar.index', array_filter(['tahun' => $year, 'semester' => $key, 'kategori' => $category])) }}"
                               role="tab" aria-selected="{{ $active ? 'true' : 'false' }}"
                               @class([
                                   'flex min-h-11 items-center justify-center gap-1.5 rounded-xl px-3 text-sm font-bold transition lg:min-h-9',
                                   'bg-brand-600 text-white shadow-sm' => $active,
                                   'text-slate-600 hover:bg-white hover:text-slate-900' => ! $active,
                               ])>
                                {{ $label }}
                                @if ($key === $period['semester'] && $year === $period['year'])
                                    <span @class(['size-1.5 rounded-full', 'bg-gold-300' => $active, 'bg-gold-500' => ! $active]) title="Semester berjalan"></span>
                                @endif
                            </a>
                        @endforeach
                    </div>
                </div>

                <div class="lg:col-span-3">
                    <label for="kategori" class="form-label">Kategori</label>
                    <select id="kategori" name="kategori" class="form-input" @change="$el.form.requestSubmit()">
                        <option value="">Semua kategori</option>
                        @foreach (AcademicEvent::CATEGORIES as $key => $label)
                            <option value="{{ $key }}" @selected($category === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="mt-4 flex flex-col gap-3 border-t border-slate-100 pt-4 sm:flex-row sm:items-center sm:justify-between">
                {{-- Ringkasan jumlah per kategori (klik untuk menyaring) --}}
                <div class="flex flex-wrap gap-2">
                    @foreach (AcademicEvent::CATEGORIES as $key => $label)
                        @php $count = $categoryCounts[$key] ?? 0; $styles = AcademicEvent::CATEGORY_STYLES[$key]; @endphp
                        <a href="{{ route('calendar.index', array_filter(['tahun' => $year, 'semester' => $semester, 'kategori' => $category === $key ? null : $key])) }}"
                           @class(['badge min-h-8 px-3 transition', $styles['badge'], 'ring-2 ring-offset-1 ring-brand-500' => $category === $key, 'opacity-50' => $count === 0])>
                            <span class="size-1.5 rounded-full {{ $styles['dot'] }}"></span> {{ $label }} <span class="font-extrabold">{{ $count }}</span>
                        </a>
                    @endforeach
                </div>
                <noscript><button type="submit" class="btn btn-primary">Terapkan filter</button></noscript>
                @if ($category || ! $isCurrent)
                    <a href="{{ route('calendar.index') }}" class="btn btn-outline shrink-0"><x-icon name="x" class="size-4" /> Atur ulang</a>
                @endif
            </div>
        </form>

        {{-- ============ HASIL ============ --}}
        <div class="mt-8 flex flex-col gap-1 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h2 class="text-xl font-extrabold text-brand-950 sm:text-2xl">{{ $semesterText }} {{ $year }}</h2>
                <p class="text-sm text-slate-500">
                    {{ $events->total() }} agenda{{ $category ? ' kategori '.AcademicEvent::CATEGORIES[$category] : '' }}
                    @if ($isCurrent) · <span class="font-semibold text-gold-600">semester berjalan</span>@endif
                </p>
            </div>
            <div class="flex flex-wrap gap-3 text-xs text-slate-500">
                <span class="inline-flex items-center gap-1.5"><span class="size-2 rounded-full bg-blue-500"></span> Akan datang</span>
                <span class="inline-flex items-center gap-1.5"><span class="size-2 rounded-full bg-green-500"></span> Berlangsung</span>
                <span class="inline-flex items-center gap-1.5"><span class="size-2 rounded-full bg-slate-400"></span> Selesai</span>
            </div>
        </div>

        @if ($events->isEmpty())
            <x-empty-state class="mt-6" icon="calendar" title="Belum ada agenda untuk filter ini"
                message="Coba pilih semester atau kategori lain, atau tampilkan semua semester.">
                <a href="{{ route('calendar.index', ['tahun' => $year, 'semester' => 'semua']) }}" class="btn btn-primary mt-5">Tampilkan semua semester</a>
            </x-empty-state>
        @else
            <div class="mt-6 space-y-8">
                @foreach ($groupedEvents as $month => $monthEvents)
                    <section aria-label="{{ $month }}">
                        <h3 class="sticky top-16 z-10 -mx-4 mb-3 flex items-center gap-2 bg-slate-50/95 px-4 py-2 text-sm font-extrabold tracking-wide text-brand-800 uppercase backdrop-blur sm:mx-0 sm:rounded-xl sm:px-3 lg:top-[72px]">
                            <x-icon name="calendar" class="size-4 text-gold-600" /> {{ $month }}
                            <span class="font-semibold text-slate-400 normal-case">· {{ $monthEvents->count() }} agenda</span>
                        </h3>
                        <ul class="space-y-3">
                            @foreach ($monthEvents as $event)
                                <x-event-item :event="$event" />
                            @endforeach
                        </ul>
                    </section>
                @endforeach
            </div>

            <div class="mt-8">
                {{ $events->links() }}
            </div>
        @endif
    </div>
</x-layouts.public>
