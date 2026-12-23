@props(['event'])
{{-- Satu agenda pada daftar kalender akademik; tombol Detail memakai Alpine.js x-collapse. --}}
<li x-data="{ open: false }" class="card p-4 sm:p-5">
    <div class="flex gap-4">
        <div class="flex w-16 shrink-0 flex-col items-center justify-center self-start rounded-xl py-2.5 text-center ring-1 ring-inset sm:w-20 {{ $event->styles['block'] }}">
            <span class="text-2xl leading-none font-extrabold sm:text-3xl">{{ $event->start_date->format('d') }}</span>
            <span class="mt-1 text-xs font-bold uppercase">{{ $event->start_date->translatedFormat('M') }}</span>
            <span class="text-[11px] font-semibold opacity-70">{{ $event->start_date->translatedFormat('D') }}</span>
        </div>

        <div class="min-w-0 flex-1">
            <div class="flex flex-wrap items-center gap-1.5">
                <x-event-badges :event="$event" />
            </div>
            <h3 class="mt-2 text-base leading-snug font-bold text-slate-900 sm:text-lg">
                <a href="{{ route('calendar.show', $event->slug) }}" class="hover:text-brand-700">{{ $event->title }}</a>
            </h3>
            <div class="mt-1.5 flex flex-col gap-1 text-sm text-slate-500 sm:flex-row sm:flex-wrap sm:gap-x-4">
                <span class="inline-flex items-start gap-1.5"><x-icon name="clock" class="mt-0.5 size-4 shrink-0" />
                    <span>{{ $event->date_range }}@if ($event->duration_days > 1) <span class="text-slate-400">({{ $event->duration_days }} hari)</span>@endif</span>
                </span>
                @if ($event->location)
                    <span class="inline-flex items-start gap-1.5"><x-icon name="map-pin" class="mt-0.5 size-4 shrink-0" /> <span>{{ $event->location }}</span></span>
                @endif
            </div>

            @if ($event->description)
                <button type="button" @click="open = !open" class="mt-1 inline-flex min-h-11 items-center gap-1 text-sm font-semibold text-brand-700 hover:text-brand-900 sm:min-h-8"
                        :aria-expanded="open.toString()">
                    <span x-text="open ? 'Tutup detail' : 'Detail'">Detail</span>
                    <x-icon name="chevron-down" class="size-4 transition" ::class="open && 'rotate-180'" />
                </button>
                <div x-show="open" x-collapse x-cloak>
                    <p class="rounded-xl bg-slate-50 p-3 text-sm leading-relaxed text-slate-600">{{ $event->description }}</p>
                    <a href="{{ route('calendar.show', $event->slug) }}" class="mt-2 inline-flex items-center gap-1 text-sm font-semibold text-brand-700 hover:text-brand-900">
                        Halaman agenda <x-icon name="arrow-right" class="size-4" />
                    </a>
                </div>
            @endif
        </div>
    </div>
</li>
