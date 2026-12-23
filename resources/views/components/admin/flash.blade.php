{{-- Pesan sukses/gagal setelah aksi (toast, bisa ditutup, hilang otomatis). --}}
@foreach (['success' => ['bg-emerald-600', 'check-circle'], 'error' => ['bg-rose-600', 'alert']] as $type => [$color, $icon])
    @if (session($type))
        <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 5000)" x-show="show" x-transition
             class="fixed right-4 bottom-4 left-4 z-[80] sm:left-auto sm:w-96" role="status">
            <div class="flex items-start gap-3 rounded-2xl {{ $color }} p-4 text-white shadow-lg">
                <x-icon :name="$icon" class="mt-0.5 size-5 shrink-0" />
                <p class="flex-1 text-sm font-semibold">{{ session($type) }}</p>
                <button type="button" @click="show = false" class="-m-1 inline-flex size-8 items-center justify-center rounded-full hover:bg-white/15" aria-label="Tutup">
                    <x-icon name="x" class="size-4" />
                </button>
            </div>
        </div>
    @endif
@endforeach
