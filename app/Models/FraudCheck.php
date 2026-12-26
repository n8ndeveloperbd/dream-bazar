<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FraudCheck extends Model
{
    protected $fillable = ['phone', 'provider', 'status', 'success_rate', 'summary', 'payload', 'checked_by', 'checked_at'];

    protected $casts = [
        'payload' => 'array',
        'success_rate' => 'float',
        'checked_at' => 'datetime',
    ];

    public function checker(): BelongsTo
    {
        return $this->belongsTo(User::class, 'checked_by');
    }
}
