@php use App\Support\Upload; @endphp
<x-layouts.admin title="Pengaturan Situs">
    <x-admin.page-header title="Pengaturan Situs" subtitle="Khusus admin. Mengubah identitas, hero, sambutan rektor, visi-misi, kontak, dan statistik di beranda." />

    <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data" class="max-w-4xl space-y-6" novalidate>
        @csrf
        @method('PUT')

        <section class="card space-y-5 p-5 sm:p-8">
            <h2 class="text-lg font-extrabold text-slate-900">Identitas</h2>
            <div class="grid grid-cols-1 gap-5 sm:grid-cols-3">
                <x-admin.input class="sm:col-span-2" name="site_name" label="Nama institusi" :value="$values['site_name']" required />
                <x-admin.input name="site_short_name" label="Singkatan" :value="$values['site_short_name']" required maxlength="20" />
            </div>
            <x-admin.input name="tagline" label="Slogan" :value="$values['tagline']" />
        </section>

        <section class="card space-y-5 p-5 sm:p-8">
            <h2 class="text-lg font-extrabold text-slate-900">Hero beranda</h2>
            <x-admin.input name="hero_title" label="Judul hero" :value="$values['hero_title']" required />
            <x-admin.textarea name="hero_subtitle" label="Subjudul hero" :value="$values['hero_subtitle']" rows="2" />
            <x-admin.image-input name="hero_image" label="Gambar latar hero" :current="Upload::url($values['hero_image'])" :removable="false" />
        </section>

        <section class="card space-y-5 p-5 sm:p-8">
            <h2 class="text-lg font-extrabold text-slate-900">Sambutan rektor</h2>
            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                <x-admin.input name="rector_name" label="Nama rektor" :value="$values['rector_name']" required />
                <x-admin.input name="rector_title" label="Jabatan" :value="$values['rector_title']" />
            </div>
            <x-admin.textarea name="rector_message" label="Isi sambutan" :value="$values['rector_message']" rows="8" required help="Pisahkan paragraf dengan satu baris kosong." />
            <x-admin.image-input name="rector_photo" label="Foto rektor" :current="Upload::url($values['rector_photo'])" :removable="false" />
        </section>

        <section class="card space-y-5 p-5 sm:p-8">
            <h2 class="text-lg font-extrabold text-slate-900">Visi &amp; misi</h2>
            <x-admin.textarea name="vision" label="Visi" :value="$values['vision']" rows="3" required />
            <x-admin.textarea name="mission" label="Misi" :value="$values['mission']" rows="6" required help="Satu poin misi per baris." />
        </section>

        <section class="card space-y-5 p-5 sm:p-8">
            <h2 class="text-lg font-extrabold text-slate-900">Kontak &amp; statistik</h2>
            <x-admin.input name="address" label="Alamat" :value="$values['address']" required />
            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                <x-admin.input name="phone" label="Telepon" :value="$values['phone']" />
                <x-admin.input name="email" type="email" label="Email" :value="$values['email']" />
            </div>
            <div class="grid grid-cols-1 gap-5 sm:grid-cols-3">
                <x-admin.input name="stats_students" label="Jumlah mahasiswa" :value="$values['stats_students']" />
                <x-admin.input name="stats_lecturers" label="Jumlah dosen" :value="$values['stats_lecturers']" />
                <x-admin.input name="stats_partners" label="Jumlah mitra" :value="$values['stats_partners']" />
            </div>
            <x-admin.textarea name="footer_note" label="Catatan footer" :value="$values['footer_note']" rows="2" />
        </section>

        <div class="flex justify-end">
            <button type="submit" class="btn btn-primary w-full sm:w-auto"><x-icon name="check-circle" class="size-4" /> Simpan pengaturan</button>
        </div>
    </form>
</x-layouts.admin>
