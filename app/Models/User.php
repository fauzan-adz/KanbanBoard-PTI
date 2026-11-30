<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    public const ROLE_SUPERADMIN = 'superadmin';
    public const ROLE_USER = 'user';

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
        ];
    }

    /**
     * Groups that the user belongs to.
     */
    public function groups(): BelongsToMany
    {
        return $this->belongsToMany(Group::class, 'group_user')
            ->withPivot('role')
            ->withTimestamps();
    }

    /**
     * Groups created by this user.
     */
    public function createdGroups(): HasMany
    {
        return $this->hasMany(Group::class, 'created_by');
    }

    /**
     * Cards created or requested by this user.
     */
    public function createdCards(): HasMany
    {
        return $this->hasMany(Card::class, 'created_by');
    }

    /**
     * Cards approved or rejected by this user.
     */
    public function approvedCards(): HasMany
    {
        return $this->hasMany(Card::class, 'approved_by');
    }

    /**
     * Card activities triggered by this user.
     */
    public function cardActivities(): HasMany
    {
        return $this->hasMany(CardActivity::class);
    }

    /**
     * Determine whether the user is a global superadmin.
     */
    public function isSuperAdmin(): bool
    {
        return $this->system_role === self::ROLE_SUPERADMIN;
    }

    /**
     * Get the user's pivot role inside a specific group, or null if not a member.
     */
    public function groupRole(Group|int $group): ?string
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
     * @param  string|array<int, string>  $roles
     */
    public function hasGroupRole(Group|int $group, string|array $roles): bool
    {
        $role = $this->groupRole($group);

        return $role !== null && in_array($role, (array) $roles, true);
    }

    /**
     * Check whether the user is a member of the given group.
     */
    public function isMemberOf(Group|int $group): bool
    {
        return $this->groupRole($group) !== null;
    }

    /**
     * Check whether the user can access the given group (superadmin or member).
     */
    public function canAccessGroup(Group|int $group): bool
    {
        return $this->isSuperAdmin() || $this->isMemberOf($group);
    }

    /**
     * Check whether the user has admin privileges in the given group.
     */
    public function isGroupAdmin(Group|int $group): bool
    {
        return $this->isSuperAdmin() || $this->hasGroupRole($group, Group::ROLE_ADMIN);
    }

    /**
     * Check whether the user is a moderator in the given group.
     */
    public function isGroupModerator(Group|int $group): bool
    {
        return $this->hasGroupRole($group, Group::ROLE_MODERATOR);
    }

    /**
     * Check whether the user can create cards directly and approve/reject requests.
     */
    public function canManageCardsIn(Group|int $group): bool
    {
        return $this->isSuperAdmin()
            || $this->hasGroupRole($group, [Group::ROLE_ADMIN, Group::ROLE_MODERATOR]);
    }
}
