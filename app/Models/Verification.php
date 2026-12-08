<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Verification extends Model
{
    protected $fillable = [
        'user_id',
        'found_item_id',
        'lost_item_id',
        'item_name',
        'brand',
        'lost_location',
        'date_lost',
        'color',
        'photo_url',
        'status',
        'match_confidence',
        'match_status',
    ];

    protected $casts = [
        'date_lost' => 'date:Y-m-d',
        'match_confidence' => 'decimal:2',
    ];

    /**
     * The student who submitted the verification.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * The claim schedule associated with this verification.
     */
    public function claim(): HasOne
    {
        return $this->hasOne(
            Claim::class,
            'verification_id'
        );
    }

    /**
     * The found item associated with this verification.
     */
    public function foundItem(): BelongsTo
    {
        return $this->belongsTo(
            FoundItem::class,
            'found_item_id'
        );
    }

    /**
     * The lost item associated with this verification.
     */
    public function lostItem(): BelongsTo
    {
        return $this->belongsTo(
            LostItem::class,
            'lost_item_id'
        );
    }
}