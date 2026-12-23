<?php

namespace App\Http\Controllers;

use App\Models\AcademicEvent;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Modul khusus Project 1: Kalender akademik dengan filter tahun, semester, dan kategori.
 */
class AcademicCalendarController extends Controller
{
    public function index(Request $request): View
    {
        $period = AcademicEvent::currentPeriod();
        $years = AcademicEvent::availableYears();

        // 1) Tahun akademik: dari query string bila valid, jika tidak pakai tahun berjalan.
        $year = $request->query('tahun');
        if (! in_array($year, $years, true)) {
            $year = in_array($period['year'], $years, true) ? $period['year'] : ($years[0] ?? $period['year']);
        }

        // 2) Semester: ganjil/genap/pendek/semua; bawaan semester berjalan.
        $semester = $request->query('semester', $period['semester']);
        if (! in_array($semester, [...array_keys(AcademicEvent::SEMESTERS), 'semua'], true)) {
            $semester = $period['semester'];
        }

        // 3) Kategori opsional.
        $category = $request->query('kategori');
        if (! is_string($category) || ! array_key_exists($category, AcademicEvent::CATEGORIES)) {
            $category = null;
        }

        $base = AcademicEvent::query()->published()->filter($year, $semester);

        // Ringkasan jumlah agenda per kategori untuk filter tahun & semester aktif.
        $categoryCounts = (clone $base)
            ->selectRaw('category, count(*) as total')
            ->groupBy('category')
            ->pluck('total', 'category');

        $events = $base
            ->when($category, fn ($query) => $query->where('category', $category))
            ->orderBy('start_date')
            ->orderBy('id')
            ->paginate(config('portal.per_page.calendar'))
            ->withQueryString();

        // Kelompokkan agenda per bulan (contoh: "Agustus 2026").
        $groupedEvents = $events->getCollection()
            ->groupBy(fn (AcademicEvent $event) => $event->start_date->translatedFormat('F Y'));

        return view('calendar.index', [
            'years' => $years ?: [$year],
            'year' => $year,
            'semester' => $semester,
            'category' => $category,
            'period' => $period,
            'events' => $events,
            'groupedEvents' => $groupedEvents,
            'categoryCounts' => $categoryCounts,
            'total' => $categoryCounts->sum(),
        ]);
    }

    public function show(string $slug): View
    {
        $event = AcademicEvent::query()->published()->where('slug', $slug)->firstOrFail();

        $related = AcademicEvent::query()->published()
            ->filter($event->academic_year, $event->semester)
            ->whereKeyNot($event->id)
            ->orderBy('start_date')
            ->limit(6)
            ->get();

        return view('calendar.show', compact('event', 'related'));
    }
}
