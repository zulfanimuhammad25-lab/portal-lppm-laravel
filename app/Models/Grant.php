<?php

namespace App\Models;

use App\Enums\GrantCategory;
use App\Enums\GrantStatus;
use App\Models\Concerns\HasSlug;
use Database\Factories\GrantFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Grant extends Model
{
    use HasFactory, HasSlug;

    protected $fillable = [
        'title', 'slug', 'category', 'scheme', 'funding_source', 'budget_max',
        'fiscal_year', 'open_date', 'deadline_date', 'status', 'summary',
        'description', 'guideline_url', 'banner_path', 'user_id',
    ];

    protected function casts(): array
    {
        return [
            'category' => GrantCategory::class,
            'status' => GrantStatus::class,
            'budget_max' => 'decimal:2',
            'fiscal_year' => 'integer',
            'open_date' => 'date',
            'deadline_date' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scopePublic(Builder $query): Builder
    {
        return $query->where('status', '!=', GrantStatus::Draft->value);
    }

    public function bannerUrl(): ?string
    {
        return $this->banner_path
            ? Storage::disk(config('filesystems.media_disk', 'public'))->url($this->banner_path)
            : null;
    }
}
