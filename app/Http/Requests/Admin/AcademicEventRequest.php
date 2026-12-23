<?php

namespace App\Http\Requests\Admin;

use App\Models\AcademicEvent;
use Closure;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validasi server untuk agenda kalender akademik (modul khusus).
 */
class AcademicEventRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->hasRole('admin', 'editor');
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['is_published' => $this->boolean('is_published')]);
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:150'],
            'category' => ['required', Rule::in(array_keys(AcademicEvent::CATEGORIES))],
            'semester' => ['required', Rule::in(array_keys(AcademicEvent::SEMESTERS))],
            'academic_year' => ['bail', 'required', 'regex:/^\d{4}\/\d{4}$/', function (string $attribute, mixed $value, Closure $fail) {
                [$first, $second] = array_map('intval', explode('/', $value));
                if ($second !== $first + 1) {
                    $fail('Tahun kedua harus satu tahun setelah tahun pertama, contoh 2026/2027.');
                }
            }],
            'start_date' => ['required', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'location' => ['nullable', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:2000'],
            'is_published' => ['boolean'],
        ];
    }
}
