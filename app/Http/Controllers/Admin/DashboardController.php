<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicEvent;
use App\Models\Announcement;
use App\Models\Facility;
use App\Models\News;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $isAdmin = $request->user()->isAdmin();

        // Kartu ringkasan: editor hanya melihat modul miliknya.
        $stats = [
            ['label' => 'Agenda Akademik', 'value' => AcademicEvent::query()->count(), 'icon' => 'calendar', 'route' => 'admin.academic-events.index'],
            ['label' => 'Berita', 'value' => News::query()->count(), 'icon' => 'newspaper', 'route' => 'admin.news.index'],
            ['label' => 'Pengumuman', 'value' => Announcement::query()->count(), 'icon' => 'megaphone', 'route' => 'admin.announcements.index'],
        ];

        if ($isAdmin) {
            $stats[] = ['label' => 'Program Studi', 'value' => StudyProgram::query()->count(), 'icon' => 'graduation-cap', 'route' => 'admin.study-programs.index'];
            $stats[] = ['label' => 'Fasilitas', 'value' => Facility::query()->count(), 'icon' => 'building', 'route' => 'admin.facilities.index'];
            $stats[] = ['label' => 'Pengguna', 'value' => User::query()->count(), 'icon' => 'users', 'route' => 'admin.users.index'];
        }

        return view('admin.dashboard', [
            'stats' => $stats,
            'period' => AcademicEvent::currentPeriod(),
            'upcomingEvents' => AcademicEvent::query()->notFinished()->orderBy('start_date')->limit(5)->get(),
            'latestNews' => News::query()->with('author')->latest()->limit(5)->get(),
        ]);
    }
}
