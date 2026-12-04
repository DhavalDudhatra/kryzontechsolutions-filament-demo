<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DeliveryConfirmation extends Model
{
    protected $fillable = ['shipment_id', 'signature', 'delivery_location', 'confirmed_at', 'confirmed_by_user_id'];

    protected $casts = ['confirmed_at' => 'datetime'];

    /** @return BelongsTo<Shipment, $this> */
    public function shipment(): BelongsTo
    {
        return $this->belongsTo(Shipment::class);
    }
}
