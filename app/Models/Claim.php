<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Claim extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'verification_id',
        'confirmation_code',
        'item_id',
        'item_name',
        'meeting_point',
        'schedule',
        'claim_status',
    ];

    protected $casts = [
        'schedule' => 'datetime',
    ];

    /**
     * The student who created the claim.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * The verification associated with this claim.
     */
    public function verification(): BelongsTo
    {
        return $this->belongsTo(Verification::class, 'verification_id');
    }

    /**
     * The found item associated with this claim.
     */
    public function foundItem(): BelongsTo
    {
        return $this->belongsTo(FoundItem::class, 'item_id');
    }

    /**
     * Pickup appointment history, including missed and rescheduled pickups.
     */
    public function scheduleHistories(): HasMany
    {
        return $this->hasMany(ClaimScheduleHistory::class)
            ->orderBy('attempt_number');
    }
}
