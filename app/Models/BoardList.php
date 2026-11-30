<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BoardList extends Model
{fadil123@cobain.com
    use HasFactory;

    /**fadil123@cobain.com
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'board_lists';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'group_id',
        'name',
        'position',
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
        ];
    }

    /**
     * Group that owns this board list.
     */
    public function group(): BelongsTo
    {
        return $this->belongsTo(Group::class);
    }

    /**
     * All cards assigned to this board list ordered by position.
     */
    public function cards(): HasMany
    {
        return $this->hasMany(Card::class, 'board_list_id')->orderBy('position');
    }

    /**
     * Approved cards displayed on the Kanban board column.
     */
    public function approvedCards(): HasMany
    {
        return $this->hasMany(Card::class, 'board_list_id')
            ->where('status', Card::STATUS_APPROVED)
            ->orderBy('position');
    }
}
