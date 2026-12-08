<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LostItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'item_name',
        'category',
        'brand',
        'last_seen_location',
        'date',
        'description',
        'image_url',
        'status',
    ];

    /**
     * The user who reported the lost item.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Verifications associated with this lost item.
     */
    public function verifications(): HasMany
    {
        return $this->hasMany(
            Verification::class,
            'lost_item_id'
        );
    }
}