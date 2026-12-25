<?php

namespace App\Models;

use App\Models\Concerns\HasSlug;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Facility extends Model
{
    use HasSlug;

    protected $fillable = [
        'name', 'slug', 'category', 'location', 'description', 'image_path', 'is_active',
    ];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function imageUrl(): ?string
    {
        return $this->image_path
            ? Storage::disk(config('filesystems.media_disk', 'public'))->url($this->image_path)
            : null;
    }
}
