@php $editing = $announcement->exists; @endphp
<x-layouts.admin :title="$editing ? 'Ubah Pengumuman' : 'Tambah Pengumuman'">
    <x-admin.page-header :title="$editing ? 'Ubah Pengumuman' : 'Tambah Pengumuman'" subtitle="Field bertanda * wajib diisi." />

    <form method="POST" action="{{ $editing ? route('admin.announcements.update', $announcement) : route('admin.announcements.store') }}" class="card max-w-4xl space-y-5 p-5 sm:p-8" novalidate>
        @csrf
        @if ($editing) @method('PUT') @endif

        <x-admin.input name="title" label="Judul pengumuman" :value="$announcement->title" required maxlength="200" />
        <x-admin.textarea name="body" label="Isi pengumuman" :value="$announcement->body" rows="8" required />
        <div class="grid grid-cols-1 gap-5 sm:grid-cols-3">
            <x-admin.input name="published_at" type="datetime-local" label="Tanggal terbit" :value="$announcement->published_at?->format('Y-m-d\TH:i')" />
            <div class="sm:pt-7"><x-admin.toggle name="is_important" label="Tandai penting" :checked="$announcement->is_important" /></div>
            <div class="sm:pt-7"><x-admin.toggle name="is_published" label="Terbitkan" :checked="$announcement->is_published ?? true" /></div>
        </div>

        <div class="flex flex-col-reverse gap-3 border-t border-slate-100 pt-6 sm:flex-row sm:justify-end">
            <a href="{{ route('admin.announcements.index') }}" class="btn btn-outline">Batal</a>
            <button type="submit" class="btn btn-primary"><x-icon name="check-circle" class="size-4" /> Simpan</button>
        </div>
    </form>
</x-layouts.admin>
