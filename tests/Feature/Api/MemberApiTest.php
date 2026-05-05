<?php

namespace Tests\Feature\Api;

use App\Models\Deposit;
use App\Models\Member;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class MemberApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_member_can_view_profile_ledger_due_summary_and_share_details(): void
    {
        $member = Member::factory()->create(['share' => 2]);
        $user = $member->user;

        Deposit::factory()->for($member)->create([
            'year' => 2026,
            'month' => 1,
            'base_amount' => 100,
            'total_amount' => 200,
        ]);
        Deposit::factory()->for($member)->create([
            'year' => 2026,
            'month' => 13,
            'base_amount' => 500,
            'total_amount' => 1000,
        ]);

        Sanctum::actingAs($user);

        $this->getJson('/api/member/profile')
            ->assertOk()
            ->assertJsonPath('member.id', $member->id);

        $this->getJson('/api/member/ledger?year=2026')
            ->assertOk()
            ->assertJsonPath('year', 2026)
            ->assertJsonPath('year_total', 700)
            ->assertJsonPath('lifetime_total', 700);

        $this->getJson('/api/member/due-summary?year=2026')
            ->assertOk()
            ->assertJsonStructure([
                'selected_year',
                'available_years',
                'summary' => ['total', 'months'],
            ]);

        $this->getJson('/api/member/share-details')
            ->assertOk()
            ->assertJsonPath('total_deposited', 700);
    }

    public function test_admin_cannot_access_member_endpoints(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        Sanctum::actingAs($admin);

        $this->getJson('/api/member/profile')->assertForbidden();
    }
}
