<x-layouts.public title="Profil">
    <x-page-header title="Profil {{ $site->site_name }}" icon="landmark" :subtitle="$site->tagline" :crumbs="['Profil' => null]" />

    <div class="container-page mt-8 grid grid-cols-1 gap-8 lg:grid-cols-3">
        <article class="card p-6 sm:p-8 lg:col-span-2">
            <p class="text-xs font-bold tracking-[0.18em] text-gold-600 uppercase">Sambutan Rektor</p>
            <div class="mt-5 flex items-center gap-4">
                @if ($site->rectorPhotoUrl())
                    <img src="{{ $site->rectorPhotoUrl() }}" alt="Foto {{ $site->rector_name }}" class="size-20 rounded-2xl object-cover">
                @else
                    <span class="inline-flex size-20 shrink-0 items-center justify-center rounded-2xl bg-brand-900 text-2xl font-extrabold text-gold-400">{{ $site->rectorInitials() }}</span>
                @endif
                <div>
                    <p class="text-lg font-extrabold text-slate-900">{{ $site->rector_name }}</p>
                    <p class="text-sm text-slate-500">{{ $site->rector_title }}</p>
                </div>
            </div>
            <div class="prose-content mt-6 text-[15px] sm:text-base">
                @foreach ($site->rectorParagraphs() as $paragraph)
                    <p>{{ $paragraph }}</p>
                @endforeach
            </div>
        </article>

        <aside class="space-y-6">
            <div class="card p-6">
                <h2 class="flex items-center gap-2 text-lg font-extrabold text-slate-900"><x-icon name="target" class="size-5 text-gold-600" /> Visi</h2>
                <p class="mt-3 leading-relaxed text-slate-700">{{ $site->vision }}</p>
            </div>
            <div class="card p-6">
                <h2 class="flex items-center gap-2 text-lg font-extrabold text-slate-900"><x-icon name="flag" class="size-5 text-gold-600" /> Misi</h2>
                <ol class="mt-3 space-y-3">
                    @foreach ($site->missionList() as $mission)
                        <li class="flex gap-3 text-sm leading-relaxed text-slate-700">
                            <span class="inline-flex size-6 shrink-0 items-center justify-center rounded-full bg-brand-900 text-xs font-bold text-gold-400">{{ $loop->iteration }}</span>
                            {{ $mission }}
                        </li>
                    @endforeach
                </ol>
            </div>
            <div class="card p-6">
                <h2 class="text-lg font-extrabold text-slate-900">Kontak</h2>
                <ul class="mt-3 space-y-3 text-sm text-slate-700">
                    <li class="flex gap-3"><x-icon name="map-pin" class="mt-0.5 size-4 shrink-0 text-brand-600" /> {{ $site->address }}</li>
                    <li class="flex gap-3"><x-icon name="phone" class="mt-0.5 size-4 shrink-0 text-brand-600" /> {{ $site->phone }}</li>
                    <li class="flex gap-3"><x-icon name="mail" class="mt-0.5 size-4 shrink-0 text-brand-600" /> <span class="break-all">{{ $site->email }}</span></li>
                    <li class="flex gap-3"><x-icon name="graduation-cap" class="mt-0.5 size-4 shrink-0 text-brand-600" /> {{ $programCount }} program studi</li>
                </ul>
            </div>
        </aside>
    </div>
</x-layouts.public>
