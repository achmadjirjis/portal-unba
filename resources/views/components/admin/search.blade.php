@props(['value' => '', 'placeholder' => 'Cari…'])
{{-- Form pencarian + slot untuk filter tambahan (GET). --}}
<form method="GET" class="card mb-4 flex flex-col gap-3 p-3 sm:flex-row sm:items-center" role="search">
    <div class="relative flex-1">
        <x-icon name="search" class="pointer-events-none absolute top-1/2 left-3.5 size-4 -translate-y-1/2 text-slate-400" />
        <input name="q" type="search" value="{{ $value }}" placeholder="{{ $placeholder }}" class="form-input pl-10" aria-label="{{ $placeholder }}">
    </div>
    {{ $slot }}
    <button type="submit" class="btn btn-primary"><x-icon name="filter" class="size-4" /> Terapkan</button>
</form>
