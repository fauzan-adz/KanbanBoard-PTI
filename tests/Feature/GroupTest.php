<?php

namespace Tests\Feature;

use App\Enums\GroupRole;
use App\Enums\SystemRole;
use App\Models\Group;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GroupTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_see_the_group_dashboard(): void
    {
        $user = User::factory()->create();
        $this->makeGroup($user);

        $this->actingAs($user)
            ->get('/groups')
            ->assertOk();
    }

    public function test_superadmin_can_create_a_group_and_becomes_its_admin(): void
    {
        $superadmin = User::factory()->create([
            'system_role' => SystemRole::SuperAdmin,
        ]);

        $this->actingAs($superadmin)
            ->post('/groups', [
                'name' => 'Grup Baru',
                'description' => 'Deskripsi grup baru.',
            ])
            ->assertRedirect();

        $group = Group::where('name', 'Grup Baru')->firstOrFail();

        $this->assertDatabaseHas('group_user', [
            'group_id' => $group->id,
            'user_id' => $superadmin->id,
            'role' => GroupRole::Admin->value,
        ]);
    }

    public function test_regular_user_cannot_create_a_group(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post('/groups', ['name' => 'Grup Terlarang'])
            ->assertForbidden();

        $this->assertDatabaseMissing('groups', ['name' => 'Grup Terlarang']);
    }

    public function test_member_can_view_a_group_but_non_member_cannot(): void
    {
        $admin = User::factory()->create();
        $member = User::factory()->create();
        $outsider = User::factory()->create();
        $group = $this->makeGroup($admin);

        $group->users()->attach($member->id, ['role' => GroupRole::GenericUser->value]);

        $this->actingAs($member)
            ->get(route('groups.show', $group))
            ->assertOk();

        $this->actingAs($outsider)
            ->get(route('groups.show', $group))
            ->assertForbidden();
    }

    public function test_group_admin_can_update_the_group_but_moderator_cannot(): void
    {
        $admin = User::factory()->create();
        $moderator = User::factory()->create();
        $group = $this->makeGroup($admin);

        $group->users()->attach($moderator->id, ['role' => GroupRole::Moderator->value]);

        $this->actingAs($admin)
            ->patch(route('groups.update', $group), [
                'name' => 'Nama Baru',
                'description' => null,
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('groups', [
            'id' => $group->id,
            'name' => 'Nama Baru',
        ]);

        $this->actingAs($moderator)
            ->patch(route('groups.update', $group), ['name' => 'Nama Lain'])
            ->assertForbidden();
    }

    public function test_group_admin_can_invite_a_member_by_username(): void
    {
        $admin = User::factory()->create();
        $invitee = User::factory()->create(['username' => 'invitee']);
        $group = $this->makeGroup($admin);

        $this->actingAs($admin)
            ->post(route('groups.members.store', $group), [
                'username' => 'invitee',
                'role' => GroupRole::Moderator->value,
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('group_user', [
            'group_id' => $group->id,
            'user_id' => $invitee->id,
            'role' => GroupRole::Moderator->value,
        ]);
    }

    public function test_last_group_admin_cannot_be_demoted(): void
    {
        $admin = User::factory()->create();
        $group = $this->makeGroup($admin);

        $this->actingAs($admin)
            ->patch(route('groups.members.update', [$group, $admin]), [
                'role' => GroupRole::GenericUser->value,
            ])
            ->assertRedirect()
            ->assertSessionHas('error');

        $this->assertDatabaseHas('group_user', [
            'group_id' => $group->id,
            'user_id' => $admin->id,
            'role' => GroupRole::Admin->value,
        ]);
    }

    private function makeGroup(User $creator, GroupRole $role = GroupRole::Admin): Group
    {
        $group = Group::create([
            'name' => 'Grup Uji',
            'description' => 'Grup untuk pengujian.',
            'created_by' => $creator->id,
        ]);

        $group->users()->attach($creator->id, ['role' => $role->value]);

        return $group;
    }
}
