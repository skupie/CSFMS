<?php

namespace Tests\Feature\Api;

use App\Mail\DepositRecorded;
use App\Models\Member;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class AdminApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_member(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        Sanctum::actingAs($admin);

        $response = $this->postJson('/api/admin/members', [
            'full_name' => 'Member One',
            'nid' => 'NID-1001',
            'email' => 'member1@example.com',
            'password' => 'member-password',
            'mobile_number' => '01700000000',
            'nominee_name' => 'Nominee One',
            'nominee_nid' => 'NID-2001',
            'share' => 2,
        ]);

        $response->assertCreated()
            ->assertJsonPath('member.email', 'member1@example.com')
            ->assertJsonPath('member.share', 2);

        $this->assertDatabaseHas('users', [
            'email' => 'member1@example.com',
            'role' => User::ROLE_MEMBER,
        ]);
        $this->assertDatabaseHas('members', [
            'email' => 'member1@example.com',
            'nid' => 'NID-1001',
        ]);
    }

    public function test_admin_can_manage_deposits(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $member = Member::factory()->create(['share' => 3]);
        Sanctum::actingAs($admin);
        Mail::fake();

        $createResponse = $this->postJson('/api/admin/deposits', [
            'member_id' => $member->id,
            'year' => 2026,
            'month' => 1,
            'base_amount' => 100,
            'type' => 'cash',
            'notes' => 'January contribution',
        ]);

        $createResponse->assertCreated()
            ->assertJsonPath('deposit.member_id', $member->id)
            ->assertJsonPath('deposit.total_amount', 300);
        Mail::assertQueued(DepositRecorded::class);

        $depositId = $createResponse->json('deposit.id');

        $updateResponse = $this->putJson("/api/admin/deposits/{$depositId}", [
            'member_id' => $member->id,
            'year' => 2026,
            'month' => 2,
            'base_amount' => 200,
            'type' => 'bank',
            'notes' => 'Updated contribution',
        ]);

        $updateResponse->assertOk()
            ->assertJsonPath('deposit.month', 2)
            ->assertJsonPath('deposit.total_amount', 600);

        $this->getJson('/api/admin/deposits?member_id='.$member->id)
            ->assertOk()
            ->assertJsonPath('summary.filtered_total', 600);

        $this->deleteJson("/api/admin/deposits/{$depositId}")
            ->assertOk()
            ->assertJsonPath('message', 'Deposit deleted successfully.');

        $this->assertDatabaseMissing('deposits', ['id' => $depositId]);
    }

    public function test_member_cannot_access_admin_endpoints(): void
    {
        $memberUser = User::factory()->create(['role' => User::ROLE_MEMBER]);
        Sanctum::actingAs($memberUser);

        $this->getJson('/api/admin/members')->assertForbidden();
    }
}
