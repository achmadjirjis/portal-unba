@props(['event'])
{{-- Badge kategori (warna per kategori) dan status agenda. --}}
<span class="badge {{ $event->styles['badge'] }}">
    <span class="size-1.5 rounded-full {{ $event->styles['dot'] }}"></span>
    {{ $event->category_label }}
</span>
<span class="badge {{ \App\Models\AcademicEvent::STATUS_STYLES[$event->status] }}">
    @if ($event->status === 'ongoing')
        <span class="relative flex size-2">
            <span class="absolute inline-flex size-full animate-ping rounded-full bg-green-400 opacity-75"></span>
            <span class="relative inline-flex size-2 rounded-full bg-green-500"></span>
        </span>
    @endif
    {{ $event->status_label }}
</span>
