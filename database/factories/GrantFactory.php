<?php

namespace Database\Factories;

use App\Enums\GrantCategory;
use App\Enums\GrantStatus;
use App\Models\Grant;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Grant>
 */
class GrantFactory extends Factory
{
    protected $model = Grant::class;

    public function definition(): array
    {
        $open = fake()->dateTimeBetween('-1 month', '+1 month');
        $deadline = (clone $open)->modify('+30 days');

        return [
            'title' => 'Hibah '.fake()->unique()->words(3, true),
            'category' => fake()->randomElement(GrantCategory::cases()),
            'scheme' => fake()->randomElement(['Penelitian Dasar', 'Penelitian Terapan', 'PKM Reguler', 'PKM Kemitraan']),
            'funding_source' => fake()->randomElement(['Kemendikbudristek', 'Internal LPPM', 'DRTPM']),
            'budget_max' => fake()->numberBetween(5, 100) * 1_000_000,
            'fiscal_year' => 2026,
            'open_date' => $open->format('Y-m-d'),
            'deadline_date' => $deadline->format('Y-m-d'),
            'status' => GrantStatus::Open,
            'summary' => fake()->sentence(12),
            'description' => fake()->paragraphs(2, true),
            'guideline_url' => 'https://lppm.example.ac.id/panduan/'.fake()->unique()->slug(2),
        ];
    }

    public function draft(): static
    {
        return $this->state(['status' => GrantStatus::Draft]);
    }
}
