<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PopupOffer extends Model
{
    protected $fillable = ['title', 'message', 'coupon_code', 'cta_url', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];
}
