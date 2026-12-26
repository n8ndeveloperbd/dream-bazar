<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BlockedEntity extends Model
{
    protected $fillable = ['type', 'value', 'reason', 'blocked_by', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];

    public function blocker(): BelongsTo
    {
        return $this->belongsTo(User::class, 'blocked_by');
    }
}
