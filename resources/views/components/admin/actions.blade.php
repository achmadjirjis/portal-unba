@props(['edit', 'destroy', 'label' => 'data ini'])
{{-- Tombol ubah & hapus (hapus dengan konfirmasi). --}}
<div class="flex items-center justify-end gap-1">
    <a href="{{ $edit }}" class="inline-flex size-10 items-center justify-center rounded-full text-slate-600 hover:bg-brand-50 hover:text-brand-700" title="Ubah" aria-label="Ubah {{ $label }}">
        <x-icon name="pencil" class="size-4" />
    </a>
    <form method="POST" action="{{ $destroy }}" onsubmit="return confirm('Hapus {{ addslashes($label) }}? Tindakan ini tidak dapat dibatalkan.')">
        @csrf
        @method('DELETE')
        <button type="submit" class="inline-flex size-10 items-center justify-center rounded-full text-slate-600 hover:bg-rose-50 hover:text-rose-600" title="Hapus" aria-label="Hapus {{ $label }}">
            <x-icon name="trash" class="size-4" />
        </button>
    </form>
</div>
