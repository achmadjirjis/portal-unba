<x-layouts.admin title="Program Studi">
    <x-admin.page-header title="Program Studi" subtitle="Khusus admin." :action="route('admin.study-programs.create')" action-label="Tambah Program Studi" />

    <x-admin.search :value="$search" placeholder="Cari nama program studi…" />

    @if ($programs->isEmpty())
        <x-empty-state icon="graduation-cap" title="Belum ada program studi" />
    @else
        <div class="card overflow-hidden">
            <ul class="divide-y divide-slate-100">
                @foreach ($programs as $program)
                    <li class="flex items-center gap-4 p-4">
                        <span class="inline-flex size-11 shrink-0 items-center justify-center rounded-xl bg-brand-900 text-sm font-extrabold text-gold-400">{{ $program->degree }}</span>
                        <div class="min-w-0 flex-1">
                            <p class="font-semibold text-slate-900">{{ $program->name }}</p>
                            <p class="mt-0.5 text-xs text-slate-500">{{ $program->faculty }} · Akreditasi {{ $program->accreditation ?: '—' }}</p>
                        </div>
                        <x-admin.actions :edit="route('admin.study-programs.edit', $program)" :destroy="route('admin.study-programs.destroy', $program)" :label="'program studi '.$program->name" />
                    </li>
                @endforeach
            </ul>
        </div>
        <div class="mt-6">{{ $programs->links() }}</div>
    @endif
</x-layouts.admin>
