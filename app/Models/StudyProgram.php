<?php

namespace App\Models;

use App\Models\Concerns\HasSlug;
use Illuminate\Database\Eloquent\Model;

class StudyProgram extends Model
{
    use HasSlug;

    protected $fillable = [
        'name', 'slug', 'faculty', 'degree_level', 'research_focus', 'description', 'is_active',
    ];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }
}
