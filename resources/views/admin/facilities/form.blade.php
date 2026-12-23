@php $editing = $facility->exists; @endphp
<x-layouts.admin :title="$editing ? 'Ubah Fasilitas' : 'Tambah Fasilitas'">
    <x-admin.page-header :title="$editing ? 'Ubah Fasilitas' : 'Tambah Fasilitas'" subtitle="Field bertanda * wajib diisi." />

    <form method="POST" action="{{ $editing ? route('admin.facilities.update', $facility) : route('admin.facilities.store') }}" enctype="multipart/form-data" class="card max-w-4xl space-y-5 p-5 sm:p-8" novalidate>
        @csrf
        @if ($editing) @method('PUT') @endif

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-3">
            <x-admin.input class="sm:col-span-2" name="name" label="Nama fasilitas" :value="$facility->name" required maxlength="150" />
            <x-admin.input name="sort_order" type="number" label="Urutan tampil" :value="$facility->sort_order" required min="0" max="999" />
        </div>
        <x-admin.textarea name="description" label="Deskripsi" :value="$facility->description" rows="4" />
        <x-admin.image-input name="image" label="Gambar" :current="$facility->image_url" />

        <div class="flex flex-col-reverse gap-3 border-t border-slate-100 pt-6 sm:flex-row sm:justify-end">
            <a href="{{ route('admin.facilities.index') }}" class="btn btn-outline">Batal</a>
            <button type="submit" class="btn btn-primary"><x-icon name="check-circle" class="size-4" /> Simpan</button>
        </div>
    </form>
</x-layouts.admin>
