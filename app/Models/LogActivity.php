<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LogActivity extends Model
{
    protected $fillable = [
        'user_id',
        'subject',
        'url',
        'method',
        'ip_address',
        'agent',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}