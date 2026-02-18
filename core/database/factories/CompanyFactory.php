<?php

namespace SaiAshirwadInformatia\Core\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use SaiAshirwadInformatia\Core\Models\Industry;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Company>
 */
class CompanyFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
    {
        return [
            'industry_id' => Industry::factory(),
            'name' => $this->faker->company(),
            'description' => $this->faker->realText(),
            'domain' => $this->faker->word(),
            'created_at' => $this->faker->dateTimeThisYear(),
            'updated_at' => now(),
        ];
    }
}
