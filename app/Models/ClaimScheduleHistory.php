<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ClaimScheduleHistory extends Model
{
    protected $fillable = [
        'claim_id',
        'schedule',
        'status',
        'attempt_number',
    ];

    protected $casts = [
        'schedule' => 'datetime',
    ];

    public function claim(): BelongsTo
    {
        return $this->belongsTo(Claim::class);
    }
}
