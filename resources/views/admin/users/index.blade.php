<x-layouts.admin title="Pengguna">
    <x-admin.page-header title="Manajemen Pengguna" subtitle="Khusus admin. Editor yang membuka halaman ini akan ditolak (403)." :action="route('admin.users.create')" action-label="Tambah Pengguna" />

    <x-admin.search :value="$search" placeholder="Cari nama atau email…" />

    <div class="card overflow-hidden">
        <ul class="divide-y divide-slate-100">
            @foreach ($users as $user)
                <li class="flex items-center gap-4 p-4">
                    <span class="inline-flex size-11 shrink-0 items-center justify-center rounded-full bg-brand-900 text-sm font-bold text-gold-400">{{ $user->initials }}</span>
                    <div class="min-w-0 flex-1">
                        <p class="font-semibold text-slate-900">{{ $user->name }}
                            @if ($user->is(auth()->user()))<span class="text-xs font-medium text-slate-400">(Anda)</span>@endif
                        </p>
                        <p class="mt-0.5 truncate text-xs text-slate-500">{{ $user->email }}</p>
                    </div>
                    <span @class(['badge', 'bg-brand-50 text-brand-700 ring-brand-200' => $user->isAdmin(), 'bg-teal-50 text-teal-700 ring-teal-200' => ! $user->isAdmin()])>{{ $user->role_label }}</span>
                    <x-admin.actions :edit="route('admin.users.edit', $user)" :destroy="route('admin.users.destroy', $user)" :label="'pengguna '.$user->name" />
                </li>
            @endforeach
        </ul>
    </div>
    <div class="mt-6">{{ $users->links() }}</div>
</x-layouts.admin>
