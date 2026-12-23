<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StudyProgramRequest;
use App\Models\StudyProgram;
use App\Support\Upload;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** CRUD program studi (khusus admin). */
class StudyProgramController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q'));

        $programs = StudyProgram::query()
            ->when($search !== '', fn ($query) => $query->whereLike('name', "%{$search}%"))
            ->orderBy('faculty')->orderBy('name')
            ->paginate(config('portal.per_page.admin'))
            ->withQueryString();

        return view('admin.study-programs.index', compact('programs', 'search'));
    }

    public function create(): View
    {
        return view('admin.study-programs.form', ['program' => new StudyProgram(['degree' => 'S1'])]);
    }

    public function store(StudyProgramRequest $request): RedirectResponse
    {
        $data = $request->safe()->except(['image', 'remove_image']);
        $data['image_path'] = Upload::replace($request->file('image'), null, 'study-programs');

        StudyProgram::query()->create($data);

        return redirect()->route('admin.study-programs.index')->with('success', 'Program studi berhasil ditambahkan.');
    }

    public function edit(StudyProgram $studyProgram): View
    {
        return view('admin.study-programs.form', ['program' => $studyProgram]);
    }

    public function update(StudyProgramRequest $request, StudyProgram $studyProgram): RedirectResponse
    {
        $data = $request->safe()->except(['image', 'remove_image']);

        if ($request->boolean('remove_image') && ! $request->hasFile('image')) {
            Upload::delete($studyProgram->image_path);
            $data['image_path'] = null;
        } else {
            $data['image_path'] = Upload::replace($request->file('image'), $studyProgram->image_path, 'study-programs');
        }

        $studyProgram->update($data);

        return redirect()->route('admin.study-programs.index')->with('success', 'Program studi berhasil diperbarui.');
    }

    public function destroy(StudyProgram $studyProgram): RedirectResponse
    {
        Upload::delete($studyProgram->image_path);
        $studyProgram->delete();

        return redirect()->route('admin.study-programs.index')->with('success', 'Program studi berhasil dihapus.');
    }
}
