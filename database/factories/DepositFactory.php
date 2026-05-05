<?php

namespace Database\Factories;

use App\Models\Deposit;
use App\Models\Member;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Deposit>
*/
class DepositFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $year = $this->faker->numberBetween(Carbon::now()->subYears(3)->year, Carbon::now()->year);

        return [
            'member_id' => Member::factory(),
            'year' => $year,
            'month' => $this->faker->numberBetween(1, 12),
            'base_amount' => $this->faker->randomFloat(2, 50, 500),
            'total_amount' => 0,
            'type' => $this->faker->randomElement(['cash', 'bkash', 'bank', 'due']),
            'deposited_at' => Carbon::now()->subDays($this->faker->numberBetween(0, 365)),
            'notes' => $this->faker->optional()->sentence(),
        ];
    }

    public function configure(): static
    {
        return $this
            ->afterMaking(function (Deposit $deposit) {
                $share = in_array((int) $deposit->month, [13, 14], true)
                    ? 1
                    : ($deposit->member?->share ?? 1);

                $deposit->total_amount = (float) $deposit->base_amount * $share;
            })
            ->afterCreating(function (Deposit $deposit) {
                $share = in_array((int) $deposit->month, [13, 14], true)
                    ? 1
                    : ($deposit->member?->share ?? 1);

                $deposit->updateQuietly([
                    'total_amount' => (float) $deposit->base_amount * $share,
                ]);
            });
    }
}
