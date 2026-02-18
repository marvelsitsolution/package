<?php

namespace SaiAshirwadInformatia\Core\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use SaiAshirwadInformatia\Core\Models\Industry;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Company>
 */
class GroupFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
    {
        return [
            'name' => $this->faker->company(),
            'start_date' => $this->faker->date(),
            'created_at' => $this->faker->dateTimeThisYear(),
            'updated_at' => now(),
        ];
    }
}
