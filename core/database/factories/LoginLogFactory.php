<?php

namespace SaiAshirwadInformatia\Core\Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use SaiAshirwadInformatia\Core\Models\Industry;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Company>
 */
class LoginLogFactory extends Factory
{
    public static int $userCount = 0;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
    {
        if (self::$userCount === 0) {
            self::$userCount = User::count();
            if (self::$userCount === 0) {
                User::factory()->create();
                self::$userCount = 1;
            }
        }
        return [
            'ip_address_id' => rand(1, 100),
            'user_agent_id' => rand(1, 100),
            'user_id' => rand(1, self::$userCount),
            'email' => $this->faker->email(),
            'created_at' => $this->faker->dateTimeThisYear(),
            'updated_at' => now(),
        ];
    }
}
