<?php

namespace App\Http\Controllers;

use App\Models\AcademicEvent;
use App\Models\Announcement;
use App\Models\Facility;
use App\Models\News;
use App\Models\StudyProgram;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        return view('home', [
            'period' => AcademicEvent::currentPeriod(),
            'upcomingEvents' => AcademicEvent::query()->published()->notFinished()
                ->orderBy('start_date')->limit(4)->get(),
            'latestNews' => News::query()->published()->latestFirst()->limit(3)->get(),
            'announcements' => Announcement::query()->published()
                ->orderByDesc('is_important')->latestFirst()->limit(5)->get(),
            'programs' => StudyProgram::query()->oldest('id')->limit(6)->get(),
            'programCount' => StudyProgram::query()->count(),
            'facilities' => Facility::query()->ordered()->limit(4)->get(),
        ]);
    }
}
