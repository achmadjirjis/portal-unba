@php
    use App\Models\StudyProgram;
    $editing = $program->exists;
@endphp
<x-layouts.admin :title="$editing ? 'Ubah Program Studi' : 'Tambah Program Studi'">
    <x-admin.page-header :title="$editing ? 'Ubah Program Studi' : 'Tambah Program Studi'" subtitle="Field bertanda * wajib diisi." />

    <form method="POST" action="{{ $editing ? route('admin.study-programs.update', $program) : route('admin.study-programs.store') }}" enctype="multipart/form-data" class="card max-w-4xl space-y-5 p-5 sm:p-8" novalidate>
        @csrf
        @if ($editing) @method('PUT') @endif

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
            <x-admin.input class="sm:col-span-2" name="name" label="Nama program studi" :value="$program->name" required maxlength="150" />
            <x-admin.select name="degree" label="Jenjang" :options="array_combine(StudyProgram::DEGREES, StudyProgram::DEGREES)" :value="$program->degree" required />
            <x-admin.input name="accreditation" label="Akreditasi" :value="$program->accreditation" list="akreditasi" maxlength="30" />
            <datalist id="akreditasi">
                @foreach (StudyProgram::ACCREDITATIONS as $option)<option value="{{ $option }}"></option>@endforeach
            </datalist>
            <x-admin.input name="faculty" label="Fakultas" :value="$program->faculty" required maxlength="150" />
            <x-admin.input name="head_name" label="Ketua program studi" :value="$program->head_name" maxlength="150" />
            <x-admin.textarea class="sm:col-span-2" name="description" label="Deskripsi" :value="$program->description" rows="5" />
        </div>
        <x-admin.image-input name="image" label="Gambar" :current="$program->image_url" />

        <div class="flex flex-col-reverse gap-3 border-t border-slate-100 pt-6 sm:flex-row sm:justify-end">
            <a href="{{ route('admin.study-programs.index') }}" class="btn btn-outline">Batal</a>
            <button type="submit" class="btn btn-primary"><x-icon name="check-circle" class="size-4" /> Simpan</button>
        </div>
    </form>
</x-layouts.admin>
