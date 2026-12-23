@props(['name', 'label', 'checked' => false, 'help' => null])
{{-- Sakelar on/off. Bila tidak dicentang, field tidak terkirim dan dibaca false oleh Form Request. --}}
<label class="flex min-h-11 cursor-pointer items-start gap-3">
    <span class="relative mt-0.5 inline-flex shrink-0">
        <input type="checkbox" name="{{ $name }}" value="1" class="peer sr-only" @checked(old($name, $checked))>
        <span class="h-6 w-11 rounded-full bg-slate-300 transition peer-checked:bg-brand-600 peer-focus-visible:ring-2 peer-focus-visible:ring-brand-500 peer-focus-visible:ring-offset-2"></span>
        <span class="absolute top-0.5 left-0.5 size-5 rounded-full bg-white shadow transition peer-checked:translate-x-5"></span>
    </span>
    <span>
        <span class="block text-sm font-semibold text-slate-800">{{ $label }}</span>
        @if ($help)<span class="block text-xs text-slate-500">{{ $help }}</span>@endif
    </span>
</label>
