<?php

namespace App\Models;

use App\Enums\CardStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Card extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'group_id',
        'board_list_id',
        'category_id',
        'created_by',
        'approved_by',
        'title',
        'description',
        'status',
        'position',
        'due_date',
        'approved_at',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'position' => 'integer',
            'due_date' => 'date',
            'approved_at' => 'datetime',
            'status' => CardStatus::class,
        ];
    }

    /**
     * Group that owns this card.
     */
    public function group(): BelongsTo
    {
        return $this->belongsTo(Group::class);
    }

    /**
     * Board list (column) where this card resides. Null while pending/unassigned.
     */
    public function boardList(): BelongsTo
    {
        return $this->belongsTo(BoardList::class, 'board_list_id');
    }

    /**
     * Optional category assigned to this card.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * User who created or requested this card.
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Admin or moderator who approved/rejected this card.
     */
    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    /**
     * Full activity log history for this card.
     */
    public function activities(): HasMany
    {
        return $this->hasMany(CardActivity::class)->latest('id');
    }

    /**
     * Latest activity entry (used for compact footer log on the Kanban card).
     */
    public function latestActivity(): HasOne
    {
        return $this->hasOne(CardActivity::class)->latestOfMany('id');
    }

    public function isPending(): bool
    {
        return $this->status === CardStatus::Pending;
    }

    public function isApproved(): bool
    {
        return $this->status === CardStatus::Approved;
    }

    public function isRejected(): bool
    {
        return $this->status === CardStatus::Rejected;
    }
}
