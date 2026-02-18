<?php

namespace SaiAshirwadInformatia\Core\Database\Factories;

use Detection\MobileDetect;
use Illuminate\Database\Eloquent\Factories\Factory;
use Laravel\Jetstream\Agent;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\UserAgent>
 */
class UserAgentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $userAgent = $this->faker->userAgent();

        $agent = new Agent();
        $agent->setUserAgent($userAgent);
        return [
            'user_agent' => $userAgent,
            'browser' => $agent->browser(),
            'browser_version' => $agent->version($agent->browser()),
            'platform' => $agent->platform(),
            'platform_version' => $agent->version($agent->platform()),
        ];
    }
}
