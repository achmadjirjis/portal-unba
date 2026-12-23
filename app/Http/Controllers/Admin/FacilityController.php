<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\FacilityRequest;
use App\Models\Facility;
use App\Support\Upload;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** CRUD fasilitas kampus (khusus admin). */
class FacilityController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q'));

        $facilities = Facility::query()
            ->when($search !== '', fn ($query) => $query->whereLike('name', "%{$search}%"))
            ->ordered()
            ->paginate(config('portal.per_page.admin'))
            ->withQueryString();

        return view('admin.facilities.index', compact('facilities', 'search'));
    }

    public function create(): View
    {
        $next = (int) Facility::query()->max('sort_order') + 1;

        return view('admin.facilities.form', ['facility' => new Facility(['sort_order' => $next])]);
    }

    public function store(FacilityRequest $request): RedirectResponse
    {
        $data = $request->safe()->except(['image', 'remove_image']);
        $data['image_path'] = Upload::replace($request->file('image'), null, 'facilities');

        Facility::query()->create($data);

        return redirect()->route('admin.facilities.index')->with('success', 'Fasilitas berhasil ditambahkan.');
    }

    public function edit(Facility $facility): View
    {
        return view('admin.facilities.form', compact('facility'));
    }

    public function update(FacilityRequest $request, Facility $facility): RedirectResponse
    {
        $data = $request->safe()->except(['image', 'remove_image']);

        if ($request->boolean('remove_image') && ! $request->hasFile('image')) {
            Upload::delete($facility->image_path);
            $data['image_path'] = null;
        } else {
            $data['image_path'] = Upload::replace($request->file('image'), $facility->image_path, 'facilities');
        }

        $facility->update($data);

        return redirect()->route('admin.facilities.index')->with('success', 'Fasilitas berhasil diperbarui.');
    }

    public function destroy(Facility $facility): RedirectResponse
    {
        Upload::delete($facility->image_path);
        $facility->delete();

        return redirect()->route('admin.facilities.index')->with('success', 'Fasilitas berhasil dihapus.');
    }
}
