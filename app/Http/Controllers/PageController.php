<?php

namespace App\Http\Controllers;

use App\Models\StudyProgram;
use Illuminate\View\View;

class PageController extends Controller
{
    /** Halaman profil: sambutan lengkap rektor, visi, misi, kontak. */
    public function profile(): View
    {
        return view('profile', [
            'programCount' => StudyProgram::query()->count(),
        ]);
    }
}
