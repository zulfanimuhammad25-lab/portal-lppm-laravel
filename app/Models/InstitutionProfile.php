<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class InstitutionProfile extends Model
{
    protected $fillable = ['key', 'label', 'value', 'image_path'];

    public function imageUrl(): ?string
    {
        return $this->image_path
            ? Storage::disk(config('filesystems.media_disk', 'public'))->url($this->image_path)
            : null;
    }
}
