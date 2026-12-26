<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FinancialTransaction extends Model
{
    protected $fillable = ['type', 'category', 'amount', 'transaction_date', 'note', 'created_by'];

    protected $casts = ['amount' => 'float', 'transaction_date' => 'date'];
}
