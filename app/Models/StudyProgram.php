<?php

namespace App\Models;

use App\Models\Concerns\HasImage;
use App\Models\Concerns\HasUniqueSlug;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['name', 'slug', 'degree', 'faculty', 'accreditation', 'head_name', 'description', 'image_path'])]
class StudyProgram extends Model
{
    use HasFactory, HasImage, HasUniqueSlug;

    /** Slug dibuat dari kolom name. */
    protected string $slugFrom = 'name';

    public const DEGREES = ['D3', 'D4', 'S1', 'S2', 'S3'];

    public const ACCREDITATIONS = ['Unggul', 'Baik Sekali', 'Baik', 'A', 'B', 'C'];
}
