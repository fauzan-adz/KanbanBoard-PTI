<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Group extends Model
{
    use HasFactory;

    public const ROLE_ADMIN = 'admin';
    public const ROLE_MODERATOR = 'moderator';
    public const ROLE_GENERIC_USER = 'generic_user';

    public const ROLES = [
        self::ROLE_ADMIN,
        self::ROLE_MODERATOR,
        self::ROLE_GENERIC_USER,
    ];

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'description',
        'created_by',
    ];

    /**
     * User who created the group.
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Members belonging to this group.
     */
    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'group_user')
            ->withPivot('role')
            ->withTimestamps();
    }

    /**
     * Categories defined within this group.
     */
    public function categories(): HasMany
    {
        return $this->hasMany(Category::class)->orderBy('name');
    }

    /**
     * Board lists (columns) belonging to this group, ordered by position.
     */
    public function boardLists(): HasMany
    {
        return $this->hasMany(BoardList::class)->orderBy('position');
    }

    /**
     * All cards belonging to this group.
     */
    public function cards(): HasMany
    {
        return $this->hasMany(Card::class);
    }

    /**
     * Pending request cards awaiting approval in this group.
     */
    public function pendingCards(): HasMany
    {
        return $this->hasMany(Card::class)
            ->where('status', Card::STATUS_PENDING)
            ->latest();
    }

    /**
     * Get the role of a given user inside this group.
     */
    public function getUserRole(User $user): ?string
    {
        return $user->groupRole($this);
    }

    /**
     * Check whether the given user is a member of this group.
     */
    public function hasMember(User $user): bool
    {
        return $user->isMemberOf($this);
    }

    /**
     * Check whether the given user holds any of the specified roles in this group.
     *
     * @param  string|array<int, string>  $roles
     */
    public function userHasRole(User $user, string|array $roles): bool
    {
        return $user->hasGroupRole($this, $roles);
    }
}
