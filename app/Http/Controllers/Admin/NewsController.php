<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\NewsRequest;
use App\Models\News;
use App\Support\Upload;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NewsController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q'));

        $news = News::query()->with('author')
            ->when($search !== '', fn ($query) => $query->whereLike('title', "%{$search}%"))
            ->latest()
            ->paginate(config('portal.per_page.admin'))
            ->withQueryString();

        return view('admin.news.index', compact('news', 'search'));
    }

    public function create(): View
    {
        return view('admin.news.form', ['news' => new News(['is_published' => true])]);
    }

    public function store(NewsRequest $request): RedirectResponse
    {
        $data = $this->payload($request);
        $data['image_path'] = Upload::replace($request->file('image'), null, 'news');

        $request->user()->news()->create($data);

        return redirect()->route('admin.news.index')->with('success', 'Berita berhasil ditambahkan.');
    }

    public function edit(News $news): View
    {
        return view('admin.news.form', compact('news'));
    }

    public function update(NewsRequest $request, News $news): RedirectResponse
    {
        $data = $this->payload($request);

        if ($request->boolean('remove_image') && ! $request->hasFile('image')) {
            Upload::delete($news->image_path);
            $data['image_path'] = null;
        } else {
            $data['image_path'] = Upload::replace($request->file('image'), $news->image_path, 'news');
        }

        $news->update($data);

        return redirect()->route('admin.news.index')->with('success', 'Berita berhasil diperbarui.');
    }

    public function destroy(News $news): RedirectResponse
    {
        Upload::delete($news->image_path);
        $news->delete();

        return redirect()->route('admin.news.index')->with('success', 'Berita berhasil dihapus.');
    }

    /** Data yang disimpan; tanggal terbit diisi otomatis saat diterbitkan. */
    protected function payload(NewsRequest $request): array
    {
        $data = $request->safe()->only(['title', 'excerpt', 'body', 'is_published', 'published_at']);

        if ($data['is_published'] && empty($data['published_at'])) {
            $data['published_at'] = now();
        }

        return $data;
    }
}
