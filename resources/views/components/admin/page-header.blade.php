@props(['title', 'subtitle' => null, 'action' => null, 'actionLabel' => null, 'actionIcon' => 'plus'])
<div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
    <div class="min-w-0">
        <h1 class="text-2xl font-extrabold tracking-tight text-slate-900">{{ $title }}</h1>
        @if ($subtitle)
            <p class="mt-1 text-sm text-slate-500">{{ $subtitle }}</p>
        @endif
    </div>
    @if ($action)
        <a href="{{ $action }}" class="btn btn-primary w-full sm:w-auto"><x-icon :name="$actionIcon" class="size-4" /> {{ $actionLabel }}</a>
    @endif
    {{ $slot }}
</div>
