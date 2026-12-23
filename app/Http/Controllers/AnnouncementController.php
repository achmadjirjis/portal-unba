<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use Illuminate\View\View;

class AnnouncementController extends Controller
{
    public function index(): View
    {
        $announcements = Announcement::query()->published()->latestFirst()
            ->paginate(config('portal.per_page.announcements'))
            ->withQueryString();

        return view('announcements.index', compact('announcements'));
    }

    public function show(string $slug): View
    {
        $announcement = Announcement::query()->published()->where('slug', $slug)->firstOrFail();

        $others = Announcement::query()->published()->whereKeyNot($announcement->id)
            ->latestFirst()->limit(5)->get();

        return view('announcements.show', compact('announcement', 'others'));
    }
}
