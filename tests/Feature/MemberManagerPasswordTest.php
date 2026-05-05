<?php

namespace Tests\Feature;

use App\Livewire\Members\MemberManager;
use App\Models\Member;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class MemberManagerPasswordTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_member_with_password(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $this->actingAs($admin);

        Livewire::test(MemberManager::class)
            ->call('createMember')
            ->set('full_name', 'Member One')
            ->set('nid', 'NID-NEW-001')
            ->set('email', 'member-one@example.com')
            ->set('mobile_number', '01700000001')
            ->set('nominee_name', 'Nominee One')
            ->set('nominee_nid', 'NID-NOM-001')
            ->set('share', 2)
            ->set('password', 'member-password')
            ->set('password_confirmation', 'member-password')
            ->set('imageFile', UploadedFile::fake()->image('member.jpg'))
            ->set('nomineePhotoFile', UploadedFile::fake()->image('nominee.jpg'))
            ->call('saveMember')
            ->assertHasNoErrors();

        $user = User::where('email', 'member-one@example.com')->firstOrFail();

        $this->assertTrue(Hash::check('member-password', $user->password));
        $this->assertEquals(User::ROLE_MEMBER, $user->role);
    }

    public function test_admin_can_reset_existing_member_password(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $member = Member::factory()->create();

        $this->actingAs($admin);

        Livewire::test(MemberManager::class)
            ->call('editMember', $member->id)
            ->set('password', 'updated-password')
            ->set('password_confirmation', 'updated-password')
            ->call('saveMember')
            ->assertHasNoErrors();

        $this->assertTrue(Hash::check('updated-password', $member->user->fresh()->password));
    }
}
