@props(['icon' => 'image', 'tone' => 'brand'])
@php
    $tones = [
        'brand' => 'from-brand-700 via-brand-800 to-brand-950',
        'gold' => 'from-gold-400 via-gold-500 to-gold-700',
        'teal' => 'from-teal-500 via-teal-700 to-brand-900',
        'violet' => 'from-violet-500 via-brand-700 to-brand-950',
    ];
@endphp
{{-- Pengganti gambar bila konten belum memiliki foto. --}}
<div {{ $attributes->merge(['class' => 'relative flex items-center justify-center overflow-hidden bg-gradient-to-br '.($tones[$tone] ?? $tones['brand'])]) }} aria-hidden="true">
    <div class="absolute -right-6 -bottom-6 size-32 rounded-full bg-white/10"></div>
    <div class="absolute -top-8 -left-8 size-24 rounded-full bg-white/5"></div>
    <x-icon :name="$icon" class="relative size-12 text-white/85" :stroke="1.5" />
</div>
