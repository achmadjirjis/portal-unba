@php
    use App\Models\User;
    $editing = $user->exists;
    $self = $editing && $user->is(auth()->user());
@endphp
<x-layouts.admin :title="$editing ? 'Ubah Pengguna' : 'Tambah Pengguna'">
    <x-admin.page-header :title="$editing ? 'Ubah Pengguna' : 'Tambah Pengguna'"
        :subtitle="$editing ? 'Kosongkan kata sandi bila tidak ingin mengubahnya.' : 'Kata sandi minimal 8 karakter.'" />

    <form method="POST" action="{{ $editing ? route('admin.users.update', $user) : route('admin.users.store') }}" class="card max-w-3xl space-y-5 p-5 sm:p-8" novalidate>
        @csrf
        @if ($editing) @method('PUT') @endif

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
            <x-admin.input name="name" label="Nama" :value="$user->name" required maxlength="100" />
            <x-admin.input name="email" type="email" label="Email" :value="$user->email" required autocomplete="off" />
            <div class="sm:col-span-2">
                @if ($self)
                    <input type="hidden" name="role" value="{{ $user->role }}">
                    <p class="rounded-xl bg-amber-50 p-3 text-sm text-amber-800">Anda tidak dapat mengubah peran akun Anda sendiri (saat ini: <strong>{{ $user->role_label }}</strong>).</p>
                @else
                    <x-admin.select name="role" label="Peran" :options="User::ROLES" :value="$user->role" required />
                    <p class="mt-1.5 text-xs text-slate-500">Admin: semua modul. Editor: Kalender Akademik, Berita, Pengumuman.</p>
                @endif
            </div>
            <x-admin.input name="password" type="password" label="Kata sandi" :required="! $editing" autocomplete="new-password" />
            <x-admin.input name="password_confirmation" type="password" label="Ulangi kata sandi" :required="! $editing" autocomplete="new-password" />
        </div>

        <div class="flex flex-col-reverse gap-3 border-t border-slate-100 pt-6 sm:flex-row sm:justify-end">
            <a href="{{ route('admin.users.index') }}" class="btn btn-outline">Batal</a>
            <button type="submit" class="btn btn-primary"><x-icon name="check-circle" class="size-4" /> Simpan</button>
        </div>
    </form>
</x-layouts.admin>
