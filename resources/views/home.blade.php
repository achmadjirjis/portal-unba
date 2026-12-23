<x-layouts.public>
    {{-- ================= HERO ================= --}}
    <section class="relative isolate overflow-hidden bg-brand-950">
        @if ($site->heroImageUrl())
            <img src="{{ $site->heroImageUrl() }}" alt="" class="absolute inset-0 -z-20 size-full object-cover">
        @endif
        <div class="absolute inset-0 -z-10 bg-gradient-to-r from-brand-950 via-brand-950/90 to-brand-900/60"></div>
        <div class="pointer-events-none absolute -right-24 -bottom-24 -z-10 size-96 rounded-full bg-gold-500/20 blur-3xl" aria-hidden="true"></div>

        <div class="container-page grid grid-cols-1 items-center gap-10 pt-14 pb-28 sm:pt-20 lg:grid-cols-12 lg:pt-24 lg:pb-36">
            <div class="lg:col-span-7">
                <p class="inline-flex items-center gap-2 rounded-full bg-white/10 px-3 py-1 text-xs font-semibold text-gold-300 ring-1 ring-white/20">
                    <x-icon name="map-pin" class="size-3.5" /> Banjarmasin · Kota Seribu Sungai
                </p>
                <h1 class="mt-5 text-3xl leading-tight font-extrabold tracking-tight text-balance text-white sm:text-5xl lg:text-[56px]">
                    {{ $site->hero_title }}
                </h1>
                <p class="mt-5 max-w-2xl text-base leading-relaxed text-brand-100 sm:text-lg">{{ $site->hero_subtitle }}</p>
                <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                    <a href="{{ route('calendar.index') }}" class="btn btn-gold w-full sm:w-auto">
                        <x-icon name="calendar-days" class="size-4" /> Lihat Kalender Akademik
                    </a>
                    <a href="{{ route('programs.index') }}" class="btn btn-ghost-light w-full sm:w-auto">
                        <x-icon name="graduation-cap" class="size-4" /> Program Studi
                    </a>
                </div>
            </div>

            {{-- Kartu semester berjalan --}}
            <div class="lg:col-span-5">
                <div class="rounded-3xl bg-white/10 p-5 text-white ring-1 ring-white/20 backdrop-blur-md sm:p-6">
                    <p class="text-xs font-bold tracking-[0.16em] text-gold-300 uppercase">Semester berjalan</p>
                    <p class="mt-1 text-2xl font-extrabold">
                        {{ \App\Models\AcademicEvent::SEMESTERS[$period['semester']] }} {{ $period['year'] }}
                    </p>
                    <ul class="mt-4 space-y-3">
                        @forelse ($upcomingEvents->take(3) as $event)
                            <li>
                                <a href="{{ route('calendar.show', $event->slug) }}" class="flex items-center gap-3 rounded-2xl bg-white/5 p-3 ring-1 ring-white/10 transition hover:bg-white/15">
                                    <span class="flex size-12 shrink-0 flex-col items-center justify-center rounded-xl bg-white text-brand-900">
                                        <span class="text-lg leading-none font-extrabold">{{ $event->start_date->format('d') }}</span>
                                        <span class="text-[10px] font-bold uppercase">{{ $event->start_date->translatedFormat('M') }}</span>
                                    </span>
                                    <span class="min-w-0">
                                        <span class="block truncate text-sm font-semibold">{{ $event->title }}</span>
                                        <span class="mt-0.5 block text-xs text-brand-200">{{ $event->date_range }} · {{ $event->status_label }}</span>
                                    </span>
                                </a>
                            </li>
                        @empty
                            <li class="text-sm text-brand-100">Belum ada agenda terdekat.</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>
    </section>

    {{-- ================= STATISTIK ================= --}}
    <section class="container-page relative z-10 -mt-16 lg:-mt-20">
        <div class="card grid grid-cols-2 divide-slate-200 p-2 sm:p-4 lg:grid-cols-4 lg:divide-x">
            @foreach ([
                ['icon' => 'graduation-cap', 'value' => $programCount, 'label' => 'Program Studi'],
                ['icon' => 'users', 'value' => $site->stats_students, 'label' => 'Mahasiswa Aktif'],
                ['icon' => 'award', 'value' => $site->stats_lecturers, 'label' => 'Dosen'],
                ['icon' => 'handshake', 'value' => $site->stats_partners, 'label' => 'Mitra Kerja Sama'],
            ] as $stat)
                <div class="flex items-center gap-3 p-3 sm:p-4">
                    <span class="inline-flex size-11 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-brand-600 sm:size-12">
                        <x-icon :name="$stat['icon']" class="size-5 sm:size-6" />
                    </span>
                    <div class="min-w-0">
                        <p class="text-xl font-extrabold text-brand-950 sm:text-2xl">{{ $stat['value'] }}</p>
                        <p class="text-xs font-medium text-slate-500 sm:text-sm">{{ $stat['label'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- ================= AGENDA AKADEMIK TERDEKAT (modul khusus) ================= --}}
    <section class="container-page mt-16">
        <x-section-heading eyebrow="Kalender Akademik" title="Agenda Akademik Terdekat" :href="route('calendar.index')" link-label="Buka kalender lengkap" />
        @if ($upcomingEvents->isNotEmpty())
            <div class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-4">
                @foreach ($upcomingEvents as $event)
                    <x-event-card :event="$event" />
                @endforeach
            </div>
        @else
            <x-empty-state icon="calendar" title="Belum ada agenda terdekat" message="Agenda baru akan tampil setelah ditambahkan oleh admin atau editor." />
        @endif
    </section>

    {{-- ================= SAMBUTAN REKTOR + PENGUMUMAN ================= --}}
    <section class="container-page mt-16 grid grid-cols-1 gap-6 lg:grid-cols-5">
        <div class="card relative overflow-hidden p-6 sm:p-8 lg:col-span-3">
            <x-icon name="quote" class="absolute top-6 right-6 hidden size-16 text-brand-50 sm:block" :stroke="1.5" />
            <p class="text-xs font-bold tracking-[0.18em] text-gold-600 uppercase">Sambutan Rektor</p>
            <div class="mt-5 flex items-center gap-4">
                @if ($site->rectorPhotoUrl())
                    <img src="{{ $site->rectorPhotoUrl() }}" alt="Foto {{ $site->rector_name }}" class="size-16 rounded-2xl object-cover ring-4 ring-brand-50 sm:size-20">
                @else
                    <span class="inline-flex size-16 shrink-0 items-center justify-center rounded-2xl bg-brand-900 text-xl font-extrabold text-gold-400 ring-4 ring-brand-50 sm:size-20 sm:text-2xl">{{ $site->rectorInitials() }}</span>
                @endif
                <div class="min-w-0">
                    <p class="font-extrabold text-slate-900">{{ $site->rector_name }}</p>
                    <p class="text-sm text-slate-500">{{ $site->rector_title }}</p>
                </div>
            </div>
            <div class="mt-5 space-y-3 text-[15px] leading-relaxed text-slate-600">
                @foreach (array_slice($site->rectorParagraphs(), 0, 3) as $paragraph)
                    <p>{{ $paragraph }}</p>
                @endforeach
            </div>
            <a href="{{ route('profile') }}" class="mt-5 inline-flex min-h-11 items-center gap-1.5 text-sm font-semibold text-brand-700 hover:text-brand-900">
                Baca sambutan lengkap <x-icon name="arrow-right" class="size-4" />
            </a>
        </div>

        <div class="card flex flex-col p-6 sm:p-8 lg:col-span-2">
            <div class="flex items-center justify-between gap-3">
                <h2 class="text-xl font-extrabold text-brand-950">Pengumuman</h2>
                <a href="{{ route('announcements.index') }}" class="inline-flex min-h-11 items-center text-sm font-semibold text-brand-700 hover:text-brand-900">Semua</a>
            </div>
            <ul class="mt-3 divide-y divide-slate-100">
                @forelse ($announcements as $announcement)
                    <li>
                        <a href="{{ route('announcements.show', $announcement->slug) }}" class="group block py-3">
                            <div class="flex items-center gap-2 text-xs text-slate-500">
                                @if ($announcement->is_important)
                                    <span class="badge bg-rose-50 text-rose-700 ring-rose-200">Penting</span>
                                @endif
                                <span>{{ $announcement->display_date }}</span>
                            </div>
                            <p class="mt-1 font-semibold leading-snug text-slate-800 group-hover:text-brand-700">{{ $announcement->title }}</p>
                        </a>
                    </li>
                @empty
                    <li class="py-6 text-sm text-slate-500">Belum ada pengumuman.</li>
                @endforelse
            </ul>
        </div>
    </section>

    {{-- ================= BERITA TERBARU ================= --}}
    <section class="container-page mt-16">
        <x-section-heading eyebrow="Kabar Kampus" title="Berita Terbaru" :href="route('news.index')" />
        <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
            @forelse ($latestNews as $item)
                <x-news-card :news="$item" />
            @empty
                <x-empty-state class="md:col-span-3" icon="newspaper" title="Belum ada berita" />
            @endforelse
        </div>
    </section>

    {{-- ================= VISI & MISI ================= --}}
    <section class="mt-16 bg-brand-900 py-14 text-white sm:py-16">
        <div class="container-page grid grid-cols-1 gap-10 lg:grid-cols-2">
            <div>
                <p class="text-xs font-bold tracking-[0.18em] text-gold-400 uppercase">Visi</p>
                <blockquote class="mt-3 text-xl leading-relaxed font-bold text-balance sm:text-2xl">“{{ $site->vision }}”</blockquote>
                <a href="{{ route('profile') }}" class="btn btn-ghost-light mt-6">Profil lengkap <x-icon name="arrow-right" class="size-4" /></a>
            </div>
            <div>
                <p class="text-xs font-bold tracking-[0.18em] text-gold-400 uppercase">Misi</p>
                <ol class="mt-3 space-y-3">
                    @foreach ($site->missionList() as $mission)
                        <li class="flex gap-3">
                            <span class="inline-flex size-7 shrink-0 items-center justify-center rounded-full bg-gold-500 text-sm font-extrabold text-brand-950">{{ $loop->iteration }}</span>
                            <span class="text-[15px] leading-relaxed text-brand-100">{{ $mission }}</span>
                        </li>
                    @endforeach
                </ol>
            </div>
        </div>
    </section>

    {{-- ================= PROGRAM STUDI ================= --}}
    <section class="container-page mt-16">
        <x-section-heading eyebrow="Akademik" title="Program Studi" :href="route('programs.index')" />
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($programs as $program)
                <a href="{{ route('programs.show', $program->slug) }}" class="card group flex gap-4 p-5 transition hover:-translate-y-0.5 hover:shadow-md">
                    <span class="inline-flex size-12 shrink-0 items-center justify-center rounded-xl bg-brand-900 text-sm font-extrabold text-gold-400">{{ $program->degree }}</span>
                    <div class="min-w-0">
                        <h3 class="font-bold leading-snug text-slate-900 group-hover:text-brand-700">{{ $program->name }}</h3>
                        <p class="mt-0.5 text-sm text-slate-500">{{ $program->faculty }}</p>
                        @if ($program->accreditation)
                            <span class="badge mt-2 bg-gold-50 text-gold-700 ring-gold-200"><x-icon name="badge-check" class="size-3.5" /> Akreditasi {{ $program->accreditation }}</span>
                        @endif
                    </div>
                </a>
            @endforeach
        </div>
    </section>

    {{-- ================= FASILITAS ================= --}}
    <section class="container-page mt-16">
        <x-section-heading eyebrow="Kampus" title="Fasilitas" :href="route('facilities.index')" />
        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($facilities as $facility)
                <article class="card overflow-hidden">
                    @if ($facility->image_url)
                        <img src="{{ $facility->image_url }}" alt="{{ $facility->name }}" loading="lazy" class="aspect-[4/3] w-full object-cover">
                    @else
                        <x-image-placeholder icon="building" tone="teal" class="aspect-[4/3] w-full" />
                    @endif
                    <div class="p-5">
                        <h3 class="font-bold text-slate-900">{{ $facility->name }}</h3>
                        <p class="mt-1 line-clamp-2 text-sm text-slate-600">{{ $facility->description }}</p>
                    </div>
                </article>
            @endforeach
        </div>
    </section>
</x-layouts.public>
