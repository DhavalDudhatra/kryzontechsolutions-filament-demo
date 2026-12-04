<?php

namespace App\Models\Models;

use Database\Factories\Models\MerchantFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Merchant extends Model
{
    /** @use HasFactory<MerchantFactory> */
    use HasFactory;
}
