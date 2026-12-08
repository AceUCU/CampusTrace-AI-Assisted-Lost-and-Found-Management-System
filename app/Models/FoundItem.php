<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FoundItem extends Model
{
    use HasFactory;

    /**
     * Fields that can be mass assigned.
     */
    protected $fillable = [
        'user_id',
        'item_name',
        'category',
        'brand',
        'found_location',
        'date',
        'description',
        'image_url',
        'status',
    ];

    /**
     * The user who reported the found item.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Verifications associated with this found item.
     */
    public function verifications(): HasMany
    {
        return $this->hasMany(
            Verification::class,
            'found_item_id'
        );
    }

    /**
     * Get the name of the person who reported this item.
     */
    public function getFoundByAttribute(): string
    {
        return $this->user?->name ?? 'Unknown User';
    }
}
