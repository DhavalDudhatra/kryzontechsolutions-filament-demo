<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PackageInformation extends Model
{
    protected $fillable = ['shipment_id', 'carrier_name', 'package_type', 'length', 'width', 'height', 'weight', 'weight_unit', 'dimension_unit', 'notes'];

    protected $casts = [
        'length' => 'decimal:2', 'width' => 'decimal:2', 'height' => 'decimal:2',
        'weight' => 'decimal:2',
    ];

    /** @return BelongsTo<Shipment, $this> */
    public function shipment(): BelongsTo
    {
        return $this->belongsTo(Shipment::class);
    }
}
