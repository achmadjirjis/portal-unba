<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class SettingRequest extends FormRequest
{
    /** Field teks yang disimpan ke tabel settings. */
    public const TEXT_FIELDS = [
        'site_name', 'site_short_name', 'tagline', 'hero_title', 'hero_subtitle',
        'rector_name', 'rector_title', 'rector_message', 'vision', 'mission',
        'address', 'phone', 'email', 'stats_students', 'stats_lecturers', 'stats_partners', 'footer_note',
    ];

    public function authorize(): bool
    {
        return (bool) $this->user()?->isAdmin();
    }

    public function rules(): array
    {
        return [
            'site_name' => ['required', 'string', 'max:150'],
            'site_short_name' => ['required', 'string', 'max:20'],
            'tagline' => ['nullable', 'string', 'max:150'],
            'hero_title' => ['required', 'string', 'max:150'],
            'hero_subtitle' => ['nullable', 'string', 'max:300'],
            'hero_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'rector_name' => ['required', 'string', 'max:150'],
            'rector_title' => ['nullable', 'string', 'max:150'],
            'rector_photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'rector_message' => ['required', 'string', 'max:5000'],
            'vision' => ['required', 'string', 'max:1000'],
            'mission' => ['required', 'string', 'max:3000'],
            'address' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:150'],
            'stats_students' => ['nullable', 'string', 'max:20'],
            'stats_lecturers' => ['nullable', 'string', 'max:20'],
            'stats_partners' => ['nullable', 'string', 'max:20'],
            'footer_note' => ['nullable', 'string', 'max:300'],
        ];
    }
}
