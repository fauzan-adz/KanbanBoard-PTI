<?php

namespace App\Http\Controllers;

use App\Models\Card;
use App\Models\Group;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class GroupController extends Controller
{
    /**
     * Display the group dashboard accessible to the authenticated user.
     */
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Group::class);

        $user = $request->user();

        $query = $user->isSuperAdmin()
            ? Group::query()
            : $user->groups();

        $groups = $query
            ->with('creator:id,name,username')
            ->withCount([
                'users',
                'boardLists',
                'cards as approved_cards_count' => fn ($q) => $q->where('status', Card::STATUS_APPROVED),
                'cards as pending_cards_count' => fn ($q) => $q->where('status', Card::STATUS_PENDING),
            ])
            ->latest()
            ->get();

        return view('groups.index', compact('groups'));
    }

    /**
     * Store a newly created closed group.
     */
    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', Group::class);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        $group = DB::transaction(function () use ($request, $validated): Group {
            $group = Group::create([
                'name' => $validated['name'],
                'description' => $validated['description'] ?? null,
                'created_by' => $request->user()->id,
            ]);

            // Assign creator as initial group admin
            $group->users()->attach($request->user()->id, [
                'role' => Group::ROLE_ADMIN,
            ]);

            return $group;
        });

        return redirect()
            ->route('groups.show', $group)
            ->with('success', "Grup \"{$group->name}\" berhasil dibuat.");
    }

    /**
     * Display the Kanban board for a specific group.
     */
    public function show(Request $request, Group $group): View
    {
        $this->authorize('view', $group);

        $user = $request->user();

        $group->load([
            'categories',
            'users' => fn ($q) => $q->orderBy('name'),
            'boardLists.approvedCards' => fn ($q) => $q
                ->with(['category', 'creator:id,name,username', 'latestActivity.user:id,username'])
                ->orderBy('position'),
        ]);

        $pendingCards = $user->can('approveCard', $group)
            ? $group->pendingCards()->with(['category', 'creator:id,name,username'])->get()
            : $group->pendingCards()
                ->where('created_by', $user->id)
                ->with(['category', 'creator:id,name,username'])
                ->get();

        return view('groups.show', [
            'group' => $group,
            'pendingCards' => $pendingCards,
            'userGroupRole' => $user->groupRole($group),
        ]);
    }

    /**
     * Update group details.
     */
    public function update(Request $request, Group $group): RedirectResponse
    {
        $this->authorize('update', $group);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        $group->update($validated);

        return back()->with('success', 'Informasi grup berhasil diperbarui.');
    }

    /**
     * Delete a group and all its related data.
     */
    public function destroy(Group $group): RedirectResponse
    {
        $this->authorize('delete', $group);

        $name = $group->name;
        $group->delete();

        return redirect()
            ->route('groups.index')
            ->with('success', "Grup \"{$name}\" berhasil dihapus.");
    }
}
