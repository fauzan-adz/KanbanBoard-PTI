<?php

namespace App\Http\Controllers;

use App\Models\Group;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class GroupMemberController extends Controller
{
    /**
     * Invite an existing user to the group by username.
     */
    public function store(Request $request, Group $group): RedirectResponse
    {
        $this->authorize('manageMembers', $group);

        $validated = $request->validate([
            'username' => ['required', 'string', 'exists:users,username'],
            'role' => ['required', Rule::in(Group::ROLES)],
        ], [
            'username.exists' => 'Username tidak ditemukan di sistem.',
        ]);

        $member = User::where('username', $validated['username'])->firstOrFail();

        if ($group->hasMember($member)) {
            return back()
                ->withErrors(['username' => "User @{$member->username} sudah terdaftar di grup ini."])
                ->withInput();
        }

        $group->users()->attach($member->id, [
            'role' => $validated['role'],
        ]);

        return back()->with('success', "User @{$member->username} berhasil ditambahkan sebagai {$validated['role']}.");
    }

    /**
     * Update a member's role inside the group.
     */
    public function update(Request $request, Group $group, User $user): RedirectResponse
    {
        $this->authorize('manageMembers', $group);
        abort_unless($group->hasMember($user), 404);

        $validated = $request->validate([
            'role' => ['required', Rule::in(Group::ROLES)],
        ]);

        $isCurrentlyAdmin = $group->userHasRole($user, Group::ROLE_ADMIN);
        $isDemoting = $validated['role'] !== Group::ROLE_ADMIN;

        if ($isCurrentlyAdmin && $isDemoting && $this->isLastGroupAdmin($group)) {
            return back()->with('error', 'Grup harus memiliki minimal satu admin.');
        }

        $group->users()->updateExistingPivot($user->id, [
            'role' => $validated['role'],
        ]);

        return back()->with('success', "Role @{$user->username} diperbarui menjadi {$validated['role']}.");
    }

    /**
     * Remove a member from the group.
     */
    public function destroy(Group $group, User $user): RedirectResponse
    {
        $this->authorize('manageMembers', $group);
        abort_unless($group->hasMember($user), 404);

        if ($group->userHasRole($user, Group::ROLE_ADMIN) && $this->isLastGroupAdmin($group)) {
            return back()->with('error', 'Tidak dapat mengeluarkan admin terakhir dari grup.');
        }

        $group->users()->detach($user->id);

        return back()->with('success', "User @{$user->username} telah dikeluarkan dari grup.");
    }

    private function isLastGroupAdmin(Group $group): bool
    {
        return $group->users()
            ->wherePivot('role', Group::ROLE_ADMIN)
            ->count() <= 1;
    }
}
