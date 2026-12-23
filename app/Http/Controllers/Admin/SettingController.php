<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SettingRequest;
use App\Models\Setting;
use App\Support\SiteSettings;
use App\Support\Upload;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/** Pengaturan situs: identitas, hero, sambutan rektor, visi-misi, kontak (khusus admin). */
class SettingController extends Controller
{
    public function edit(SiteSettings $site): View
    {
        return view('admin.settings.edit', ['values' => $site->all()]);
    }

    public function update(SettingRequest $request, SiteSettings $site): RedirectResponse
    {
        $values = $request->safe()->only(SettingRequest::TEXT_FIELDS);

        // Gambar hero & foto rektor: ganti berkas lama bila ada unggahan baru.
        foreach (['hero_image' => 'settings', 'rector_photo' => 'settings'] as $field => $folder) {
            if ($request->hasFile($field)) {
                $values[$field] = Upload::replace($request->file($field), $site->get($field), $folder);
            }
        }

        Setting::putMany($values);
        $site->flush();

        return redirect()->route('admin.settings.edit')->with('success', 'Pengaturan situs berhasil disimpan.');
    }
}
