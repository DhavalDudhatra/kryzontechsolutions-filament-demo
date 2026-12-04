<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CurrencyConversionRecord extends Model
{
    protected $fillable = ['from_currency', 'to_currency', 'rate', 'effective_at', 'source'];

    protected $casts = ['rate' => 'decimal:8', 'effective_at' => 'date'];
}
