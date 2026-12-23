@php $editing = $news->exists; @endphp
<x-layouts.admin :title="$editing ? 'Ubah Berita' : 'Tambah Berita'">
    <x-admin.page-header :title="$editing ? 'Ubah Berita' : 'Tambah Berita'" subtitle="Field bertanda * wajib diisi. Slug dibuat otomatis dan unik." />

    <form method="POST" action="{{ $editing ? route('admin.news.update', $news) : route('admin.news.store') }}" enctype="multipart/form-data" class="card max-w-4xl space-y-5 p-5 sm:p-8" novalidate>
        @csrf
        @if ($editing) @method('PUT') @endif

        <x-admin.input name="title" label="Judul berita" :value="$news->title" required maxlength="200" />
        <x-admin.textarea name="excerpt" label="Ringkasan" :value="$news->excerpt" rows="2" maxlength="300" help="Opsional, maksimal 300 karakter. Tampil di kartu berita." />
        <x-admin.textarea name="body" label="Isi berita" :value="$news->body" rows="10" required help="Pisahkan paragraf dengan satu baris kosong." />
        <x-admin.image-input name="image" label="Gambar utama" :current="$news->image_url" />
        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
            <x-admin.input name="published_at" type="datetime-local" label="Tanggal terbit" :value="$news->published_at?->format('Y-m-d\TH:i')" help="Kosongkan untuk memakai waktu sekarang." />
            <div class="sm:pt-7"><x-admin.toggle name="is_published" label="Terbitkan" :checked="$news->is_published ?? true" /></div>
        </div>

        <div class="flex flex-col-reverse gap-3 border-t border-slate-100 pt-6 sm:flex-row sm:justify-end">
            <a href="{{ route('admin.news.index') }}" class="btn btn-outline">Batal</a>
            <button type="submit" class="btn btn-primary"><x-icon name="check-circle" class="size-4" /> Simpan</button>
        </div>
    </form>
</x-layouts.admin>
