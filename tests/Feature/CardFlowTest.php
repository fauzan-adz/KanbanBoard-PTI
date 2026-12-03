<?php

namespace Tests\Feature;

use App\Enums\CardAction;
use App\Enums\CardStatus;
use App\Enums\GroupRole;
use App\Models\BoardList;
use App\Models\Card;
use App\Models\Category;
use App\Models\Group;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CardFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_member_can_request_a_card(): void
    {
        [$group, , , $member] = $this->makeGroupWithBoard();

        $this->actingAs($member)
            ->post(route('groups.cards.request', $group), [
                'title' => 'Request dari anggota',
                'description' => 'Detail request.',
            ])
            ->assertRedirect();

        $card = Card::where('title', 'Request dari anggota')->firstOrFail();

        $this->assertSame(CardStatus::Pending, $card->status);
        $this->assertNull($card->board_list_id);
        $this->assertDatabaseHas('card_activities', [
            'card_id' => $card->id,
            'action' => CardAction::Requested->value,
        ]);
    }

    public function test_moderator_can_approve_a_pending_card(): void
    {
        [$group, $list, , $member, $moderator] = $this->makeGroupWithBoard();

        $card = Card::create([
            'group_id' => $group->id,
            'created_by' => $member->id,
            'title' => 'Request menunggu approval',
            'status' => CardStatus::Pending->value,
            'position' => 0,
        ]);

        $this->actingAs($moderator)
            ->post(route('groups.cards.approve', [$group, $card]), [
                'board_list_id' => $list->id,
            ])
            ->assertRedirect();

        $card->refresh();

        $this->assertSame(CardStatus::Approved, $card->status);
        $this->assertSame($list->id, $card->board_list_id);
        $this->assertSame($moderator->id, $card->approved_by);
    }

    public function test_regular_member_cannot_approve_a_pending_card(): void
    {
        [$group, $list, , $member] = $this->makeGroupWithBoard();

        $card = Card::create([
            'group_id' => $group->id,
            'created_by' => $member->id,
            'title' => 'Request tidak boleh di-approve sendiri',
            'status' => CardStatus::Pending->value,
            'position' => 0,
        ]);

        $this->actingAs($member)
            ->post(route('groups.cards.approve', [$group, $card]), [
                'board_list_id' => $list->id,
            ])
            ->assertForbidden();
    }

    public function test_moderator_can_create_an_approved_card_directly(): void
    {
        [$group, $list, $category, , $moderator] = $this->makeGroupWithBoard();

        $this->actingAs($moderator)
            ->post(route('groups.cards.store', $group), [
                'title' => 'Card langsung',
                'description' => 'Dibuat oleh moderator.',
                'board_list_id' => $list->id,
                'category_id' => $category->id,
            ])
            ->assertRedirect();

        $card = Card::where('title', 'Card langsung')->firstOrFail();

        $this->assertSame(CardStatus::Approved, $card->status);
        $this->assertSame($moderator->id, $card->approved_by);
    }

    public function test_member_can_move_a_card_and_the_move_is_logged(): void
    {
        [$group, $list, , $member] = $this->makeGroupWithBoard();
        $targetList = BoardList::create([
            'group_id' => $group->id,
            'name' => 'Selesai',
            'position' => 1,
        ]);

        $card = Card::create([
            'group_id' => $group->id,
            'board_list_id' => $list->id,
            'created_by' => $member->id,
            'title' => 'Card untuk dipindah',
            'status' => CardStatus::Approved->value,
            'position' => 0,
        ]);

        $this->actingAs($member)
            ->patchJson(route('groups.cards.move', [$group, $card]), [
                'board_list_id' => $targetList->id,
                'ordered_card_ids' => [$card->id],
            ])
            ->assertOk()
            ->assertJson(['moved_between_lists' => true]);

        $this->assertDatabaseHas('cards', [
            'id' => $card->id,
            'board_list_id' => $targetList->id,
        ]);

        $this->assertDatabaseHas('card_activities', [
            'card_id' => $card->id,
            'action' => CardAction::Moved->value,
            'to_list_id' => $targetList->id,
        ]);
    }

    public function test_card_from_another_group_is_not_accessible(): void
    {
        [$group, , , $member] = $this->makeGroupWithBoard();

        $otherAdmin = User::factory()->create();
        $otherGroup = Group::create([
            'name' => 'Grup Lain',
            'created_by' => $otherAdmin->id,
        ]);
        $otherGroup->users()->attach($otherAdmin->id, ['role' => GroupRole::Admin->value]);

        $otherCard = Card::create([
            'group_id' => $otherGroup->id,
            'created_by' => $otherAdmin->id,
            'title' => 'Card grup lain',
            'status' => CardStatus::Pending->value,
            'position' => 0,
        ]);

        $this->actingAs($member)
            ->get(route('groups.cards.show', [$group, $otherCard]))
            ->assertNotFound();
    }

    /**
     * @return array{0: Group, 1: BoardList, 2: Category, 3: User, 4: User}
     */
    private function makeGroupWithBoard(): array
    {
        $admin = User::factory()->create();
        $moderator = User::factory()->create();
        $member = User::factory()->create();

        $group = Group::create([
            'name' => 'Grup Kanban Uji',
            'created_by' => $admin->id,
        ]);

        $group->users()->attach([
            $admin->id => ['role' => GroupRole::Admin->value],
            $moderator->id => ['role' => GroupRole::Moderator->value],
            $member->id => ['role' => GroupRole::GenericUser->value],
        ]);

        $list = BoardList::create([
            'group_id' => $group->id,
            'name' => 'To Do',
            'position' => 0,
        ]);

        $category = Category::create([
            'group_id' => $group->id,
            'name' => 'Operasional',
            'color' => '#0d6efd',
        ]);

        return [$group, $list, $category, $member, $moderator];
    }
}
