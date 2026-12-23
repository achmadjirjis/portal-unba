<x-layouts.public title="Berita">
    <x-page-header title="Berita Kampus" icon="newspaper" subtitle="Kabar terbaru kegiatan akademik, prestasi, riset, dan kerja sama Universitas Negeri Banua."
        :crumbs="['Berita' => null]" />

    <div class="container-page mt-8">
        <form method="GET" action="{{ route('news.index') }}" class="card flex flex-col gap-3 p-4 sm:flex-row sm:items-center" role="search">
            <label for="q" class="sr-only">Cari berita</label>
            <div class="relative flex-1">
                <x-icon name="search" class="pointer-events-none absolute top-1/2 left-3.5 size-4 -translate-y-1/2 text-slate-400" />
                <input id="q" name="q" type="search" value="{{ $search }}" placeholder="Cari judul berita…" class="form-input pl-10">
            </div>
            <button type="submit" class="btn btn-primary">Cari</button>
        </form>

        @if ($search !== '')
            <p class="mt-4 text-sm text-slate-600">Hasil pencarian “<strong>{{ $search }}</strong>”: {{ $news->total() }} berita.
                <a href="{{ route('news.index') }}" class="font-semibold text-brand-700 hover:underline">Hapus pencarian</a></p>
        @endif

        @if ($news->isEmpty())
            <x-empty-state class="mt-6" icon="newspaper" title="Berita tidak ditemukan" message="Coba kata kunci lain." />
        @else
            <div class="mt-6 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($news as $item)
                    <x-news-card :news="$item" />
                @endforeach
            </div>
            <div class="mt-8">{{ $news->links() }}</div>
        @endif
    </div>
</x-layouts.public>
