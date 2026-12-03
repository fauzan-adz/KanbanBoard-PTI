<?php

namespace App\Http\Controllers;

use App\Enums\GroupRole;
use App\Http\Requests\StoreGroupMemberRequest;
use App\Http\Requests\UpdateGroupMemberRequest;
use App\Models\Group;
use App\Models\User;
use Illuminate\Http\RedirectResponse;

class GroupMemberController extends Controller
{
    /**
     * Invite an existing user to the group by username.
     */
    public function store(StoreGroupMemberRequest $request, Group $group): RedirectResponse
    {
        $validated = $request->validated();
        $role = GroupRole::from($validated['role']);

        $member = User::where('username', $validated['username'])->firstOrFail();

        if ($member->isMemberOf($group)) {
            return back()
                ->withErrors(['username' => "User @{$member->username} sudah terdaftar di grup ini."])
                ->withInput();
        }

        $group->users()->attach($member->id, [
            'role' => $role->value,
        ]);

        return back()->with('success', "User @{$member->username} berhasil ditambahkan sebagai {$role->label()}.");
    }

    /**
     * Update a member's role inside the group.
     */
    public function update(UpdateGroupMemberRequest $request, Group $group, User $user): RedirectResponse
    {
        $validated = $request->validated();
        $role = GroupRole::from($validated['role']);

        $isCurrentlyAdmin = $user->hasGroupRole($group, GroupRole::Admin);
        $isDemoting = $role !== GroupRole::Admin;

        if ($isCurrentlyAdmin && $isDemoting && $this->isLastGroupAdmin($group)) {
            return back()->with('error', 'Grup harus memiliki minimal satu admin.');
        }

        $group->users()->updateExistingPivot($user->id, [
            'role' => $role->value,
        ]);

        return back()->with('success', "Role @{$user->username} diperbarui menjadi {$role->label()}.");
    }

    /**
     * Remove a member from the group.
     */
    public function destroy(Group $group, User $user): RedirectResponse
    {
        $this->authorize('manageMembers', $group);

        if ($user->hasGroupRole($group, GroupRole::Admin) && $this->isLastGroupAdmin($group)) {
            return back()->with('error', 'Tidak dapat mengeluarkan admin terakhir dari grup.');
        }

        $group->users()->detach($user->id);

        return back()->with('success', "User @{$user->username} telah dikeluarkan dari grup.");
    }

    private function isLastGroupAdmin(Group $group): bool
    {
        return $group->users()
            ->wherePivot('role', GroupRole::Admin->value)
            ->count() <= 1;
    }
}
