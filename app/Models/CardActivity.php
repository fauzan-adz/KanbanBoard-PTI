<?php

namespace App\Models;

use App\Enums\CardAction;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CardActivity extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'card_id',
        'user_id',
        'from_list_id',
        'to_list_id',
        'action',
        'description',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'action' => CardAction::class,
        ];
    }

    /**
     * Card that this activity belongs to.
     */
    public function card(): BelongsTo
    {
        return $this->belongsTo(Card::class);
    }

    /**
     * User who performed the action.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Source board list (for move actions).
     */
    public function fromList(): BelongsTo
    {
        return $this->belongsTo(BoardList::class, 'from_list_id');
    }

    /**
     * Destination board list (for move or approval placement actions).
     */
    public function toList(): BelongsTo
    {
        return $this->belongsTo(BoardList::class, 'to_list_id');
    }

    /**
     * Format a compact summary line for the card footer in Blade.
     * Example: "Moved to Sedang Dikerjakan by @username • 14:20"
     */
    public function formattedSummary(): string
    {
        $username = $this->user?->username ?? 'system';
        $time = $this->created_at?->format('H:i') ?? '';

        return trim("{$this->description} by @{$username} • {$time}", ' •');
    }
}
