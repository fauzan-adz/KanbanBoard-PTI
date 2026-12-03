<?php

namespace Database\Seeders;

use App\Enums\CardAction;
use App\Enums\CardStatus;
use App\Enums\GroupRole;
use App\Models\BoardList;
use App\Models\Card;
use App\Models\CardActivity;
use App\Models\Category;
use App\Models\Group;
use App\Models\User;
use Illuminate\Database\Seeder;

class DemoBoardSeeder extends Seeder
{
    /**
     * Seed a demo group with categories, board lists, cards, and activity logs.
     */
    public function run(): void
    {
        $superadmin = User::where('username', 'superadmin')->firstOrFail();
        $moderator = User::where('username', 'testuser')->firstOrFail();
        $member = User::where('username', 'staff')->firstOrFail();

        $group = Group::firstOrCreate(
            ['name' => 'Operasional Toko Pusat'],
            [
                'description' => 'Contoh grup operasional untuk mencoba alur Kanban, request card, dan approval.',
                'created_by' => $superadmin->id,
            ],
        );

        $group->users()->syncWithoutDetaching([
            $superadmin->id => ['role' => GroupRole::Admin->value],
            $moderator->id => ['role' => GroupRole::Moderator->value],
            $member->id => ['role' => GroupRole::GenericUser->value],
        ]);

        $categories = collect([
            'Urgent' => '#dc3545',
            'Operasional' => '#0d6efd',
            'Inventori' => '#198754',
        ])->mapWithKeys(function (string $color, string $name) use ($group): array {
            $category = Category::firstOrCreate(
                ['group_id' => $group->id, 'name' => $name],
                ['color' => $color],
            );

            return [$name => $category];
        });

        $lists = collect(['To Do', 'Sedang Dikerjakan', 'Selesai'])
            ->mapWithKeys(function (string $name, int $position) use ($group): array {
                $list = BoardList::firstOrCreate(
                    ['group_id' => $group->id, 'name' => $name],
                    ['position' => $position],
                );

                return [$name => $list];
            });

        $todoCard = Card::firstOrCreate(
            ['group_id' => $group->id, 'title' => 'Cek stok kertas struk'],
            [
                'board_list_id' => $lists['To Do']->id,
                'category_id' => $categories['Inventori']->id,
                'created_by' => $member->id,
                'approved_by' => $moderator->id,
                'description' => 'Pastikan stok kertas struk kasir masih cukup untuk satu minggu ke depan.',
                'status' => CardStatus::Approved->value,
                'position' => 0,
                'due_date' => now()->addDays(2),
                'approved_at' => now()->subDay(),
            ],
        );

        $doingCard = Card::firstOrCreate(
            ['group_id' => $group->id, 'title' => 'Update harga display'],
            [
                'board_list_id' => $lists['Sedang Dikerjakan']->id,
                'category_id' => $categories['Urgent']->id,
                'created_by' => $moderator->id,
                'approved_by' => $moderator->id,
                'description' => 'Sesuaikan label harga di rak display dengan daftar harga terbaru.',
                'status' => CardStatus::Approved->value,
                'position' => 0,
                'due_date' => now()->addDays(1),
                'approved_at' => now()->subHours(5),
            ],
        );

        $doneCard = Card::firstOrCreate(
            ['group_id' => $group->id, 'title' => 'Rekap penjualan mingguan'],
            [
                'board_list_id' => $lists['Selesai']->id,
                'category_id' => $categories['Operasional']->id,
                'created_by' => $moderator->id,
                'approved_by' => $superadmin->id,
                'description' => 'Rekap penjualan minggu lalu sudah dikirim ke manajer.',
                'status' => CardStatus::Approved->value,
                'position' => 0,
                'approved_at' => now()->subDays(3),
            ],
        );

        Card::firstOrCreate(
            ['group_id' => $group->id, 'title' => 'Ajukan pembelian scanner barcode'],
            [
                'board_list_id' => null,
                'category_id' => $categories['Operasional']->id,
                'created_by' => $member->id,
                'description' => 'Scanner lama sering gagal membaca barcode. Ajukan pembelian satu unit baru.',
                'status' => CardStatus::Pending->value,
                'position' => 0,
                'due_date' => now()->addWeek(),
            ],
        );

        $this->recordActivity($todoCard, $member, CardAction::Requested, 'Requested new card');
        $this->recordActivity($todoCard, $moderator, CardAction::Approved, 'Approved & placed in To Do', $lists['To Do']->id);
        $this->recordActivity($doingCard, $moderator, CardAction::Created, 'Created in Sedang Dikerjakan', $lists['Sedang Dikerjakan']->id);
        $this->recordActivity($doneCard, $moderator, CardAction::Created, 'Created in Selesai', $lists['Selesai']->id);
    }

    private function recordActivity(Card $card, User $user, CardAction $action, string $description, ?int $toListId = null): void
    {
        CardActivity::firstOrCreate(
            [
                'card_id' => $card->id,
                'action' => $action->value,
                'description' => $description,
            ],
            [
                'user_id' => $user->id,
                'to_list_id' => $toListId,
            ],
        );
    }
}
