@props(['icon' => 'inbox', 'title' => 'Belum ada data', 'message' => null])
<div {{ $attributes->merge(['class' => 'card flex flex-col items-center px-6 py-12 text-center']) }}>
    <span class="inline-flex size-14 items-center justify-center rounded-2xl bg-brand-50 text-brand-600">
        <x-icon :name="$icon" class="size-7" />
    </span>
    <h3 class="mt-4 text-base font-bold text-slate-900">{{ $title }}</h3>
    @if ($message)
        <p class="mt-1 max-w-md text-sm text-slate-500">{{ $message }}</p>
    @endif
    {{ $slot }}
</div>
