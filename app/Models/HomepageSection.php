<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HomepageSection extends Model
{
    protected $fillable = [
        'key',
        'type',
        'collection_key',
        'badge_bn',
        'badge_en',
        'title_bn',
        'title_en',
        'subtitle_bn',
        'subtitle_en',
        'view_all_url',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'sort_order' => 'integer',
        'is_active' => 'boolean',
    ];
}
