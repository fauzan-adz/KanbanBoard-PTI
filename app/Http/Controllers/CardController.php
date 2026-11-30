<?php

namespace App\Http\Controllers;

use App\Models\BoardList;
use App\Models\Card;
use App\Models\CardActivity;
use App\Models\Group;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class CardController extends Controller
{
    /**
     * Create an approved card directly onto a board list (admin & moderator).
     */
    public function store(Request $request, Group $group): RedirectResponse
    {
        $this->authorize('createCard', $group);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'board_list_id' => [
                'required',
                Rule::exists('board_lists', 'id')->where('group_id', $group->id),
            ],
            'category_id' => [
                'nullable',
                Rule::exists('categories', 'id')->where('group_id', $group->id),
            ],
            'due_date' => ['nullable', 'date'],
        ]);

        $user = $request->user();
        $boardList = BoardList::findOrFail($validated['board_list_id']);

        DB::transaction(function () use ($group, $user, $boardList, $validated): void {
            $card = Card::create([
                'group_id' => $group->id,
                'board_list_id' => $boardList->id,
                'category_id' => $validated['category_id'] ?? null,
                'created_by' => $user->id,
                'approved_by' => $user->id,
                'title' => $validated['title'],
                'description' => $validated['description'] ?? null,
                'status' => Card::STATUS_APPROVED,
                'position' => $this->nextCardPosition($boardList->id),
                'due_date' => $validated['due_date'] ?? null,
                'approved_at' => now(),
            ]);

            $card->activities()->create([
                'user_id' => $user->id,
                'to_list_id' => $boardList->id,
                'action' => CardActivity::ACTION_CREATED,
                'description' => "Created in {$boardList->name}",
            ]);
        });

        return back()->with('success', 'Card berhasil dibuat.');
    }

    /**
     * Submit a pending Request Card (generic_user / any group member).
     */
    public function requestCard(Request $request, Group $group): RedirectResponse
    {
        $this->authorize('requestCard', $group);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'category_id' => [
                'nullable',
                Rule::exists('categories', 'id')->where('group_id', $group->id),
            ],
            'due_date' => ['nullable', 'date'],
        ]);

        $user = $request->user();

        DB::transaction(function () use ($group, $user, $validated): void {
            $card = Card::create([
                'group_id' => $group->id,
                'board_list_id' => null,
                'category_id' => $validated['category_id'] ?? null,
                'created_by' => $user->id,
                'title' => $validated['title'],
                'description' => $validated['description'] ?? null,
                'status' => Card::STATUS_PENDING,
                'position' => 0,
                'due_date' => $validated['due_date'] ?? null,
            ]);

            $card->activities()->create([
                'user_id' => $user->id,
                'action' => CardActivity::ACTION_REQUESTED,
                'description' => 'Requested new card',
            ]);
        });

        return back()->with('success', 'Request card berhasil dikirim dan menunggu persetujuan admin/moderator.');
    }

    /**
     * Approve a pending Request Card and place it into a board list.
     */
    public function approve(Request $request, Group $group, Card $card): RedirectResponse
    {
        $this->authorize('approveCard', $group);
        abort_unless($card->group_id === $group->id, 404);

        if (! $card->isPending()) {
            return back()->with('error', 'Card ini sudah diproses sebelumnya.');
        }

        $validated = $request->validate([
            'board_list_id' => [
                'required',
                Rule::exists('board_lists', 'id')->where('group_id', $group->id),
            ],
        ]);

        $user = $request->user();
        $boardList = BoardList::findOrFail($validated['board_list_id']);

        DB::transaction(function () use ($card, $user, $boardList): void {
            $card->update([
                'board_list_id' => $boardList->id,
                'status' => Card::STATUS_APPROVED,
                'approved_by' => $user->id,
                'approved_at' => now(),
                'position' => $this->nextCardPosition($boardList->id),
            ]);

            $card->activities()->create([
                'user_id' => $user->id,
                'to_list_id' => $boardList->id,
                'action' => CardActivity::ACTION_APPROVED,
                'description' => "Approved & placed in {$boardList->name}",
            ]);
        });

        return back()->with('success', "Card \"{$card->title}\" disetujui dan dimasukkan ke {$boardList->name}.");
    }

    /**
     * Reject a pending Request Card.
     */
    public function reject(Request $request, Group $group, Card $card): RedirectResponse
    {
        $this->authorize('approveCard', $group);
        abort_unless($card->group_id === $group->id, 404);

        if (! $card->isPending()) {
            return back()->with('error', 'Card ini sudah diproses sebelumnya.');
        }

        $user = $request->user();

        DB::transaction(function () use ($card, $user): void {
            $card->update([
                'status' => Card::STATUS_REJECTED,
                'approved_by' => $user->id,
                'approved_at' => now(),
            ]);

            $card->activities()->create([
                'user_id' => $user->id,
                'action' => CardActivity::ACTION_REJECTED,
                'description' => 'Rejected card request',
            ]);
        });

        return back()->with('success', "Request card \"{$card->title}\" ditolak.");
    }

    /**
     * Return card details and full activity log as JSON for the detail modal.
     */
    public function show(Group $group, Card $card): JsonResponse
    {
        $this->authorize('view', $group);
        abort_unless($card->group_id === $group->id, 404);

        $card->load([
            'category:id,name,color',
            'boardList:id,name',
            'creator:id,name,username',
            'approver:id,name,username',
            'activities.user:id,name,username',
            'activities.fromList:id,name',
            'activities.toList:id,name',
        ]);

        return response()->json([
            'id' => $card->id,
            'title' => $card->title,
            'description' => $card->description,
            'status' => $card->status,
            'due_date' => $card->due_date?->format('d M Y'),
            'board_list' => $card->boardList?->name,
            'category' => $card->category ? [
                'name' => $card->category->name,
                'color' => $card->category->color,
            ] : null,
            'creator' => $card->creator ? [
                'name' => $card->creator->name,
                'username' => $card->creator->username,
            ] : null,
            'approver' => $card->approver ? [
                'name' => $card->approver->name,
                'username' => $card->approver->username,
            ] : null,
            'activities' => $card->activities->map(fn (CardActivity $activity) => [
                'id' => $activity->id,
                'action' => $activity->action,
                'description' => $activity->description,
                'summary' => $activity->formattedSummary(),
                'username' => $activity->user?->username ?? 'system',
                'from_list' => $activity->fromList?->name,
                'to_list' => $activity->toList?->name,
                'timestamp' => $activity->created_at?->format('d M Y H:i'),
            ]),
        ]);
    }

    /**
     * AJAX endpoint for SortableJS drag-and-drop card reordering & list movement.
     */
    public function move(Request $request, Group $group, Card $card): JsonResponse
    {
        $this->authorize('moveCard', $group);
        abort_unless($card->group_id === $group->id, 404);

        if (! $card->isApproved()) {
            return response()->json([
                'message' => 'Hanya card berstatus approved yang dapat dipindahkan di papan Kanban.',
            ], 422);
        }

        $validated = $request->validate([
            'board_list_id' => [
                'required',
                Rule::exists('board_lists', 'id')->where('group_id', $group->id),
            ],
            'ordered_card_ids' => ['required', 'array', 'min:1'],
            'ordered_card_ids.*' => [
                'integer',
                Rule::exists('cards', 'id')
                    ->where('group_id', $group->id)
                    ->where('status', Card::STATUS_APPROVED),
            ],
        ]);

        $targetList = BoardList::findOrFail($validated['board_list_id']);
        $orderedCardIds = array_values(array_unique(array_map('intval', $validated['ordered_card_ids'])));

        if (! in_array($card->id, $orderedCardIds, true)) {
            $orderedCardIds[] = $card->id;
        }

        $fromListId = $card->board_list_id;
        $movedBetweenLists = $fromListId !== $targetList->id;
        $user = $request->user();

        $latestActivity = DB::transaction(function () use (
            $card,
            $targetList,
            $orderedCardIds,
            $fromListId,
            $movedBetweenLists,
            $user
        ): ?CardActivity {
            foreach ($orderedCardIds as $position => $cardId) {
                Card::where('id', $cardId)
                    ->where('group_id', $card->group_id)
                    ->update([
                        'board_list_id' => $targetList->id,
                        'position' => $position,
                    ]);
            }

            if (! $movedBetweenLists) {
                return null;
            }

            $activity = $card->activities()->create([
                'user_id' => $user->id,
                'from_list_id' => $fromListId,
                'to_list_id' => $targetList->id,
                'action' => CardActivity::ACTION_MOVED,
                'description' => "Moved to {$targetList->name}",
            ]);

            $activity->load('user:id,username');

            return $activity;
        });

        return response()->json([
            'message' => 'Posisi card berhasil diperbarui.',
            'moved_between_lists' => $movedBetweenLists,
            'latest_log' => $latestActivity?->formattedSummary(),
        ]);
    }

    /**
     * Delete a card from the group.
     */
    public function destroy(Group $group, Card $card): RedirectResponse
    {
        $this->authorize('deleteCard', $group);
        abort_unless($card->group_id === $group->id, 404);

        $card->delete();

        return back()->with('success', 'Card berhasil dihapus.');
    }

    private function nextCardPosition(int $boardListId): int
    {
        $max = Card::where('board_list_id', $boardListId)
            ->where('status', Card::STATUS_APPROVED)
            ->max('position');

        return ($max ?? -1) + 1;
    }
}
