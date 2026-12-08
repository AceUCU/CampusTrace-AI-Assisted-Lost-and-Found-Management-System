<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    protected $fillable = [
        'user_id',
        'lost_item_id',
        'found_item_id',
        'verification_id',
        'claim_schedule_id',
        'title',
        'message',
        'is_read',
    ];
}
