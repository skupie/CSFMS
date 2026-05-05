<?php

namespace Database\Seeders;

use App\Models\Deposit;
use App\Models\Member;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;

class CooperativeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'System Admin',
                'password' => Hash::make('password'),
                'role' => User::ROLE_ADMIN,
            ]
        );

        if (! $admin->ownedTeams()->exists()) {
            $team = $admin->ownedTeams()->create([
                'name' => $admin->name . "'s Team",
                'user_id' => $admin->id,
                'personal_team' => true,
            ]);

            $admin->forceFill(['current_team_id' => $team->id])->save();
        }

        $faker = fake();

        Member::factory()
            ->count(5)
            ->create()
            ->each(function (Member $member) use ($faker) {
                $member->user->forceFill([
                    'role' => User::ROLE_MEMBER,
                    'password' => Hash::make('password'),
                    'name' => $member->full_name,
                    'email' => $member->email,
                ])->save();

                if (! $member->user->ownedTeams()->exists()) {
                    $team = $member->user->ownedTeams()->create([
                        'name' => $member->full_name . "'s Team",
                        'user_id' => $member->user->id,
                        'personal_team' => true,
                    ]);

                    $member->user->forceFill(['current_team_id' => $team->id])->save();
                }

                $years = collect([
                    Carbon::now()->year,
                    Carbon::now()->subYear()->year,
                ]);

                $years->each(function ($year) use ($member, $faker) {
                    $months = collect(range(1, 12))->shuffle()->take(3);

                    $months->each(function ($month) use ($member, $year, $faker) {
                        $depositedAt = Carbon::create($year, $month, $faker->numberBetween(1, 28), $faker->numberBetween(9, 17), $faker->numberBetween(0, 59));

                        Deposit::factory()
                            ->for($member)
                            ->create([
                                'year' => $year,
                                'month' => $month,
                                'base_amount' => $faker->randomFloat(2, 50, 200),
                                'type' => $faker->randomElement(['cash', 'bkash', 'bank', 'due']),
                                'deposited_at' => $depositedAt,
                                'notes' => $faker->optional()->sentence(),
                            ]);
                    });
                });
            });
    }
}
