<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Member>
*/
class MemberFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $fullName = $this->faker->name();
        $email = $this->faker->unique()->safeEmail();

        return [
            'user_id' => User::factory()->withPersonalTeam()->state([
                'name' => $fullName,
                'email' => $email,
                'role' => User::ROLE_MEMBER,
            ]),
            'image' => null,
            'full_name' => $fullName,
            'nid' => $this->faker->unique()->numerify('##########'),
            'email' => $email,
            'mobile_number' => $this->faker->numerify('01#########'),
            'nominee_name' => $this->faker->name(),
            'nominee_nid' => $this->faker->numerify('##########'),
            'nominee_photo' => null,
            'share' => $this->faker->numberBetween(1, 10),
        ];
    }
}
