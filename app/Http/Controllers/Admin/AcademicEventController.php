<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AcademicEventRequest;
use App\Models\AcademicEvent;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * CRUD modul khusus: agenda kalender akademik (admin & editor).
 */
class AcademicEventController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q'));
        $year = $request->query('tahun');
        $semester = $request->query('semester');

        $events = AcademicEvent::query()
            ->when($search !== '', fn ($query) => $query->whereLike('title', "%{$search}%"))
            ->filter(
                is_string($year) && $year !== '' ? $year : null,
                array_key_exists((string) $semester, AcademicEvent::SEMESTERS) ? $semester : null,
            )
            ->orderByDesc('start_date')
            ->paginate(config('portal.per_page.admin'))
            ->withQueryString();

        $years = AcademicEvent::query()->distinct()->orderByDesc('academic_year')->pluck('academic_year');

        return view('admin.academic-events.index', compact('events', 'search', 'year', 'semester', 'years'));
    }

    public function create(): View
    {
        $period = AcademicEvent::currentPeriod();

        $event = new AcademicEvent([
            'academic_year' => $period['year'],
            'semester' => $period['semester'],
            'category' => 'perkuliahan',
            'is_published' => true,
        ]);

        return view('admin.academic-events.form', compact('event'));
    }

    public function store(AcademicEventRequest $request): RedirectResponse
    {
        $request->user()->academicEvents()->create($request->validated());

        return redirect()->route('admin.academic-events.index')
            ->with('success', 'Agenda akademik berhasil ditambahkan.');
    }

    public function edit(AcademicEvent $academicEvent): View
    {
        return view('admin.academic-events.form', ['event' => $academicEvent]);
    }

    public function update(AcademicEventRequest $request, AcademicEvent $academicEvent): RedirectResponse
    {
        $academicEvent->update($request->validated());

        return redirect()->route('admin.academic-events.index')
            ->with('success', 'Agenda akademik berhasil diperbarui.');
    }

    public function destroy(AcademicEvent $academicEvent): RedirectResponse
    {
        $academicEvent->delete();

        return redirect()->route('admin.academic-events.index')
            ->with('success', 'Agenda akademik berhasil dihapus.');
    }
}
