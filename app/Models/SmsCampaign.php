<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SmsCampaign extends Model
{
    protected $fillable = ['title', 'message', 'audience', 'recipients_count', 'status', 'created_by', 'sent_at'];

    protected $casts = ['recipients_count' => 'integer', 'sent_at' => 'datetime'];
}
