<?php

namespace App\Policies;

use App\Models\Group;
use App\Models\User;

class GroupPolicy
{
    /**
     * Global superadmin has full access to all groups and actions.
     */
    public function before(User $user, string $ability): ?bool
    {
        if ($user->isSuperAdmin()) {
            return true;
        }

        return null;
    }

    /**
     * Any authenticated user can view the group dashboard (scoped to their memberships).
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Only superadmin (handled in before) can create new closed groups by default.
     * Change to `return true;` if regular users are allowed to create groups.
     */
    public function create(User $user): bool
    {
        return false;
    }

    /**
     * Group members can view the Kanban board and group details.
     */
    public function view(User $user, Group $group): bool
    {
        return $user->isMemberOf($group);
    }

    /**
     * Group admin can update group information.
     */
    public function update(User $user, Group $group): bool
    {
        return $user->hasGroupRole($group, Group::ROLE_ADMIN);
    }

    /**
     * Only superadmin (handled in before) can delete a group.
     */
    public function delete(User $user, Group $group): bool
    {
        return false;
    }

    /**
     * Group admin can invite, remove, and change roles of group members.
     */
    public function manageMembers(User $user, Group $group): bool
    {
        return $user->hasGroupRole($group, Group::ROLE_ADMIN);
    }

    /**
     * Group admin can CRUD categories inside the group.
     */
    public function manageCategories(User $user, Group $group): bool
    {
        return $user->hasGroupRole($group, Group::ROLE_ADMIN);
    }

    /**
     * Group admin can CRUD board lists inside the group.
     */
    public function manageLists(User $user, Group $group): bool
    {
        return $user->hasGroupRole($group, Group::ROLE_ADMIN);
    }

    /**
     * Group admin and moderator can create cards directly onto a board list.
     */
    public function createCard(User $user, Group $group): bool
    {
        return $user->hasGroupRole($group, [
            Group::ROLE_ADMIN,
            Group::ROLE_MODERATOR,
        ]);
    }

    /**
     * Any group member (primarily generic_user) can submit a pending Request Card.
     */
    public function requestCard(User $user, Group $group): bool
    {
        return $user->isMemberOf($group);
    }

    /**
     * Group admin and moderator can approve or reject pending Request Cards.
     */
    public function approveCard(User $user, Group $group): bool
    {
        return $user->hasGroupRole($group, [
            Group::ROLE_ADMIN,
            Group::ROLE_MODERATOR,
        ]);
    }

    /**
     * All group members can drag-and-drop cards across lists.
     */
    public function moveCard(User $user, Group $group): bool
    {
        return $user->isMemberOf($group);
    }

    /**
     * Group admin and moderator can delete cards from the group.
     */
    public function deleteCard(User $user, Group $group): bool
    {
        return $user->hasGroupRole($group, [
            Group::ROLE_ADMIN,
            Group::ROLE_MODERATOR,
        ]);
    }
}
