<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ShippingLabel extends Model
{
    protected $fillable = ['shipment_id', 'label_number', 'file_path', 'is_printed', 'printed_at', 'created_by_user_id'];

    protected $casts = ['is_printed' => 'boolean', 'printed_at' => 'datetime'];

    /** @return BelongsTo<Shipment, $this> */
    public function shipment(): BelongsTo
    {
        return $this->belongsTo(Shipment::class);
    }
}
