@php use App\Models\AcademicEvent; @endphp
<x-layouts.admin title="Kalender Akademik">
    <x-admin.page-header title="Kalender Akademik" subtitle="Modul khusus: kelola agenda per tahun akademik dan semester."
        :action="route('admin.academic-events.create')" action-label="Tambah Agenda" />

    <x-admin.search :value="$search" placeholder="Cari judul agenda…">
        <select name="tahun" class="form-input sm:w-44" aria-label="Tahun akademik">
            <option value="">Semua tahun</option>
            @foreach ($years as $option)
                <option value="{{ $option }}" @selected($year === $option)>{{ $option }}</option>
            @endforeach
        </select>
        <select name="semester" class="form-input sm:w-40" aria-label="Semester">
            <option value="">Semua semester</option>
            @foreach (AcademicEvent::SEMESTERS as $key => $label)
                <option value="{{ $key }}" @selected($semester === $key)>{{ $label }}</option>
            @endforeach
        </select>
    </x-admin.search>

    @if ($events->isEmpty())
        <x-empty-state icon="calendar" title="Belum ada agenda" message="Tidak ada agenda yang cocok dengan pencarian atau filter." />
    @else
        <div class="card overflow-hidden">
            {{-- Tabel (tablet & desktop) --}}
            <table class="hidden w-full text-left text-sm md:table">
                <thead class="bg-slate-50 text-xs font-bold tracking-wide text-slate-500 uppercase">
                    <tr>
                        <th class="px-5 py-3">Agenda</th>
                        <th class="px-5 py-3">Kategori</th>
                        <th class="px-5 py-3">Semester</th>
                        <th class="px-5 py-3">Tanggal</th>
                        <th class="px-5 py-3">Status</th>
                        <th class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($events as $event)
                        <tr class="hover:bg-slate-50/60">
                            <td class="max-w-xs px-5 py-3">
                                <p class="font-semibold text-slate-900">{{ $event->title }}</p>
                                <p class="text-xs text-slate-500">{{ $event->location ?: '—' }}</p>
                            </td>
                            <td class="px-5 py-3"><span class="badge {{ $event->styles['badge'] }}">{{ $event->category_label }}</span></td>
                            <td class="px-5 py-3 whitespace-nowrap">{{ $event->semester_label }} {{ $event->academic_year }}</td>
                            <td class="px-5 py-3 whitespace-nowrap">{{ $event->date_range }}</td>
                            <td class="px-5 py-3">
                                <span @class(['badge', 'bg-emerald-50 text-emerald-700 ring-emerald-200' => $event->is_published, 'bg-slate-100 text-slate-600 ring-slate-200' => ! $event->is_published])>
                                    {{ $event->is_published ? 'Terbit' : 'Draf' }}
                                </span>
                            </td>
                            <td class="px-5 py-3">
                                <x-admin.actions :edit="route('admin.academic-events.edit', $event)" :destroy="route('admin.academic-events.destroy', $event)" :label="'agenda '.$event->title" />
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            {{-- Kartu (mobile) --}}
            <ul class="divide-y divide-slate-100 md:hidden">
                @foreach ($events as $event)
                    <li class="flex gap-3 p-4">
                        <span class="mt-1.5 size-2.5 shrink-0 rounded-full {{ $event->styles['dot'] }}"></span>
                        <div class="min-w-0 flex-1">
                            <p class="font-semibold text-slate-900">{{ $event->title }}</p>
                            <p class="mt-0.5 text-xs text-slate-500">{{ $event->date_range }}</p>
                            <div class="mt-2 flex flex-wrap gap-1.5">
                                <span class="badge {{ $event->styles['badge'] }}">{{ $event->category_label }}</span>
                                <span class="badge bg-slate-100 text-slate-600 ring-slate-200">{{ $event->semester_label }} {{ $event->academic_year }}</span>
                                @unless ($event->is_published)<span class="badge bg-slate-100 text-slate-600 ring-slate-200">Draf</span>@endunless
                            </div>
                        </div>
                        <x-admin.actions :edit="route('admin.academic-events.edit', $event)" :destroy="route('admin.academic-events.destroy', $event)" :label="'agenda '.$event->title" />
                    </li>
                @endforeach
            </ul>
        </div>
        <div class="mt-6">{{ $events->links() }}</div>
    @endif
</x-layouts.admin>
