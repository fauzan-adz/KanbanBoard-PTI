<?php

namespace App\Http\Controllers;

use App\Models\BoardList;
use App\Models\Group;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class BoardListController extends Controller
{
    /**
     * Store a new board list (column) in the group.
     */
    public function store(Request $request, Group $group): RedirectResponse
    {
        $this->authorize('manageLists', $group);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
        ]);

        $nextPosition = ($group->boardLists()->max('position') ?? -1) + 1;

        $group->boardLists()->create([
            'name' => $validated['name'],
            'position' => $nextPosition,
        ]);

        return back()->with('success', "List \"{$validated['name']}\" berhasil ditambahkan.");
    }

    /**
     * Update a board list's name or position.
     */
    public function update(Request $request, Group $group, BoardList $boardList): RedirectResponse
    {
        $this->authorize('manageLists', $group);
        abort_unless($boardList->group_id === $group->id, 404);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'position' => ['nullable', 'integer', 'min:0'],
        ]);

        $boardList->update([
            'name' => $validated['name'],
            'position' => $validated['position'] ?? $boardList->position,
        ]);

        return back()->with('success', "List \"{$boardList->name}\" berhasil diperbarui.");
    }

    /**
     * Delete an empty board list from the group.
     */
    public function destroy(Group $group, BoardList $boardList): RedirectResponse
    {
        $this->authorize('manageLists', $group);
        abort_unless($boardList->group_id === $group->id, 404);

        if ($boardList->approvedCards()->exists()) {
            return back()->with('error', 'List masih memiliki card aktif. Pindahkan card terlebih dahulu sebelum menghapus list.');
        }

        $name = $boardList->name;
        $boardList->delete();

        return back()->with('success', "List \"{$name}\" berhasil dihapus.");
    }
}
