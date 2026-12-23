<?php

namespace App\Http\Controllers;

use App\Models\News;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NewsController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q'));

        $news = News::query()->published()
            ->when($search !== '', fn ($query) => $query->whereLike('title', "%{$search}%"))
            ->latestFirst()
            ->paginate(config('portal.per_page.news'))
            ->withQueryString();

        return view('news.index', compact('news', 'search'));
    }

    public function show(string $slug): View
    {
        $news = News::query()->published()->where('slug', $slug)->firstOrFail();

        $related = News::query()->published()->whereKeyNot($news->id)
            ->latestFirst()->limit(3)->get();

        return view('news.show', compact('news', 'related'));
    }
}
