@props(['name' => 'image', 'label' => 'Gambar', 'current' => null, 'removable' => true])
{{-- Unggah gambar dengan pratinjau (Alpine.js). Maks 2 MB: jpg, png, webp. --}}
<div x-data="{ preview: @js($current), remove: false }">
    <span class="form-label">{{ $label }}</span>
    <div class="flex flex-col gap-4 sm:flex-row sm:items-start">
        <div class="flex aspect-[16/9] w-full shrink-0 items-center justify-center overflow-hidden rounded-xl bg-slate-100 ring-1 ring-slate-200 sm:w-56">
            <template x-if="preview && !remove">
                <img :src="preview" alt="Pratinjau gambar" class="size-full object-cover">
            </template>
            <template x-if="!preview || remove">
                <span class="flex flex-col items-center gap-1 text-xs text-slate-400"><x-icon name="image" class="size-8" /> Belum ada gambar</span>
            </template>
        </div>
        <div class="min-w-0 flex-1 space-y-2">
            <input id="{{ $name }}" type="file" name="{{ $name }}" accept="image/jpeg,image/png,image/webp"
                   @change="const f = $event.target.files[0]; if (f) { preview = URL.createObjectURL(f); remove = false; }"
                   class="block w-full text-sm text-slate-600 file:mr-3 file:min-h-11 file:rounded-full file:border-0 file:bg-brand-50 file:px-4 file:text-sm file:font-semibold file:text-brand-700 hover:file:bg-brand-100">
            <p class="text-xs text-slate-500">Format JPG, PNG, atau WEBP, maksimal 2 MB.</p>
            @if ($current && $removable)
                <label class="flex min-h-11 items-center gap-2 text-sm text-slate-600">
                    <input type="checkbox" name="remove_{{ $name }}" value="1" x-model="remove" class="size-4 rounded border-slate-300 text-rose-600">
                    Hapus gambar saat ini
                </label>
            @endif
            @error($name) <p class="form-error">{{ $message }}</p> @enderror
        </div>
    </div>
</div>
