<?php

namespace App\Http\Requests\Admin;

use App\Models\StudyProgram;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StudyProgramRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isAdmin();
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['remove_image' => $this->boolean('remove_image')]);
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:150'],
            'degree' => ['required', Rule::in(StudyProgram::DEGREES)],
            'faculty' => ['required', 'string', 'max:150'],
            'accreditation' => ['nullable', 'string', 'max:30'],
            'head_name' => ['nullable', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:3000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_image' => ['boolean'],
        ];
    }
}
