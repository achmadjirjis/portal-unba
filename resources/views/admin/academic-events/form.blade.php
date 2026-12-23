@php
    use App\Models\AcademicEvent;
    $editing = $event->exists;
@endphp
<x-layouts.admin :title="$editing ? 'Ubah Agenda' : 'Tambah Agenda'">
    <x-admin.page-header :title="$editing ? 'Ubah Agenda Akademik' : 'Tambah Agenda Akademik'"
        subtitle="Field bertanda * wajib diisi. Slug dibuat otomatis dari judul." />

    <form method="POST" action="{{ $editing ? route('admin.academic-events.update', $event) : route('admin.academic-events.store') }}" class="card max-w-4xl p-5 sm:p-8" novalidate>
        @csrf
        @if ($editing) @method('PUT') @endif

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
            <x-admin.input class="sm:col-span-2" name="title" label="Judul agenda" :value="$event->title" required maxlength="150" placeholder="contoh: Ujian Akhir Semester (UAS) Ganjil" />
            <x-admin.select name="category" label="Kategori" :options="AcademicEvent::CATEGORIES" :value="$event->category" required />
            <x-admin.select name="semester" label="Semester" :options="AcademicEvent::SEMESTERS" :value="$event->semester" required />
            <x-admin.input name="academic_year" label="Tahun akademik" :value="$event->academic_year" required placeholder="2026/2027" help="Format YYYY/YYYY, tahun kedua = tahun pertama + 1." />
            <x-admin.input name="location" label="Lokasi" :value="$event->location" maxlength="150" placeholder="contoh: Gedung Kuliah Bersama" />
            <x-admin.input name="start_date" type="date" label="Tanggal mulai" :value="$event->start_date?->format('Y-m-d')" required />
            <x-admin.input name="end_date" type="date" label="Tanggal selesai" :value="$event->end_date?->format('Y-m-d')" help="Kosongkan bila agenda hanya satu hari." />
            <x-admin.textarea class="sm:col-span-2" name="description" label="Deskripsi" :value="$event->description" rows="4" />
            <div class="sm:col-span-2">
                <x-admin.toggle name="is_published" label="Terbitkan di halaman publik" :checked="$event->is_published ?? true" help="Agenda draf hanya terlihat di panel admin." />
            </div>
        </div>

        <div class="mt-8 flex flex-col-reverse gap-3 border-t border-slate-100 pt-6 sm:flex-row sm:justify-end">
            <a href="{{ route('admin.academic-events.index') }}" class="btn btn-outline">Batal</a>
            <button type="submit" class="btn btn-primary"><x-icon name="check-circle" class="size-4" /> Simpan</button>
        </div>
    </form>
</x-layouts.admin>
