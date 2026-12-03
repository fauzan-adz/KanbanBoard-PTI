<?php

namespace App\Models;

use App\Enums\GroupRole;
use App\Enums\SystemRole;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'system_role',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'system_role' => SystemRole::class,
        ];
    }

    /**
     * Groups that the user belongs to.
     */
    public function groups(): BelongsToMany
    {
        return $this->belongsToMany(Group::class, 'group_user')
            ->using(GroupUser::class)
            ->withPivot('role')
            ->withTimestamps();
    }

    /**
     * Determine whether the user is a global superadmin.
     */
    public function isSuperAdmin(): bool
    {
        return $this->system_role === SystemRole::SuperAdmin;
    }

    /**
     * Get the user's role inside a specific group, or null if not a member.
     */
    public function groupRole(Group|int $group): ?GroupRole
    {
        $groupId = $group instanceof Group ? $group->id : $group;

        if ($this->relationLoaded('groups')) {
            return $this->groups->firstWhere('id', $groupId)?->pivot?->role;
        }

        return $this->groups()
            ->where('groups.id', $groupId)
            ->first()
            ?->pivot
            ?->role;
    }

    /**
     * Check whether the user holds one of the given roles inside a specific group.
     *
     * @param  GroupRole|array<int, GroupRole>  $roles
     */
    public function hasGroupRole(Group|int $group, GroupRole|array $roles): bool
    {
        $role = $this->groupRole($group);
        $roles = is_array($roles) ? $roles : [$roles];

        return $role !== null && in_array($role, $roles, true);
    }

    /**
     * Check whether the user is a member of the given group.
     */
    public function isMemberOf(Group|int $group): bool
    {
        return $this->groupRole($group) !== null;
    }

    /**
     * Check whether the user has admin privileges in the given group.
     */
    public function isGroupAdmin(Group|int $group): bool
    {
        return $this->isSuperAdmin() || $this->hasGroupRole($group, GroupRole::Admin);
    }

    /**
     * Check whether the user can create cards directly and approve/reject requests.
     */
    public function canManageCardsIn(Group|int $group): bool
    {
        return $this->isSuperAdmin()
            || $this->hasGroupRole($group, [GroupRole::Admin, GroupRole::Moderator]);
    }
}
