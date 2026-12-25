<?php

namespace App\Http\Requests;

use App\Enums\GrantCategory;
use App\Enums\GrantStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateGrantRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:200'],
            'slug' => ['nullable', 'string', 'max:220', Rule::unique('grants', 'slug')->ignore($this->route('grant')->id)],
            'category' => ['required', Rule::enum(GrantCategory::class)],
            'scheme' => ['required', 'string', 'max:120'],
            'funding_source' => ['required', 'string', 'max:150'],
            'budget_max' => ['nullable', 'numeric', 'min:0'],
            'fiscal_year' => ['required', 'integer', 'min:2000', 'max:2100'],
            'open_date' => ['required', 'date'],
            'deadline_date' => ['required', 'date', 'after_or_equal:open_date'],
            'status' => ['required', Rule::enum(GrantStatus::class)],
            'summary' => ['required', 'string'],
            'description' => ['required', 'string'],
            'guideline_url' => ['nullable', 'url', 'max:500'],
            'banner' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }
}
