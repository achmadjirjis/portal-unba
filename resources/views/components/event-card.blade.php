@props(['event'])
{{-- Kartu agenda ringkas (beranda). --}}
<a href="{{ route('calendar.show', $event->slug) }}" class="card group flex h-full gap-4 p-4 transition hover:-translate-y-0.5 hover:shadow-md sm:p-5">
    <div class="flex w-16 shrink-0 flex-col items-center justify-center rounded-xl py-2 text-center ring-1 ring-inset {{ $event->styles['block'] }}">
        <span class="text-2xl leading-none font-extrabold">{{ $event->start_date->format('d') }}</span>
        <span class="mt-1 text-xs font-bold uppercase">{{ $event->start_date->translatedFormat('M') }}</span>
        <span class="text-[11px] font-medium opacity-75">{{ $event->start_date->format('Y') }}</span>
    </div>
    <div class="min-w-0 flex-1">
        <div class="flex flex-wrap gap-1.5">
            <x-event-badges :event="$event" />
        </div>
        <h3 class="mt-2 font-bold leading-snug text-slate-900 group-hover:text-brand-700">{{ $event->title }}</h3>
        <p class="mt-1 flex items-center gap-1.5 text-sm text-slate-500">
            <x-icon name="clock" class="size-4 shrink-0" /> {{ $event->date_range }}
        </p>
    </div>
</a>
