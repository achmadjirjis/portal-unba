<?php

namespace App\Http\Controllers;

use App\Models\StudyProgram;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StudyProgramController extends Controller
{
    public function index(Request $request): View
    {
        $degree = $request->query('jenjang');
        if (! in_array($degree, StudyProgram::DEGREES, true)) {
            $degree = null;
        }

        $programs = StudyProgram::query()
            ->when($degree, fn ($query) => $query->where('degree', $degree))
            ->orderBy('faculty')
            ->orderBy('name')
            ->get();

        $degrees = StudyProgram::query()->distinct()->orderBy('degree')->pluck('degree');

        return view('programs.index', compact('programs', 'degree', 'degrees'));
    }

    public function show(string $slug): View
    {
        $program = StudyProgram::query()->where('slug', $slug)->firstOrFail();

        $sameFaculty = StudyProgram::query()
            ->where('faculty', $program->faculty)
            ->whereKeyNot($program->id)
            ->orderBy('name')
            ->get();

        return view('programs.show', compact('program', 'sameFaculty'));
    }
}
