<?php

namespace App\Models;

use App\Enums\ReturnRequestStatus;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Carbon;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

/**
 * @property int $id
 * @property int $order_id
 * @property ReturnRequestStatus $status
 * @property bool $is_processed
 * @property Carbon|null $processed_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read Collection<int, ReturnRequestItem> $items
 */
class ReturnRequest extends Model
{
    use LogsActivity;

    protected $fillable = ['order_id', 'status', 'is_processed', 'processed_at'];

    protected $casts = [
        'status' => ReturnRequestStatus::class,
        'is_processed' => 'boolean',
        'processed_at' => 'datetime',
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()->logFillable()->useLogName('shipping.return_requests')->logOnlyDirty()->dontLogEmptyChanges();
    }

    /** @return BelongsTo<Order, $this> */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    /** @return HasMany<ReturnRequestItem, $this> */
    public function items(): HasMany
    {
        return $this->hasMany(ReturnRequestItem::class, 'return_request_id');
    }

    /** @return HasMany<ReturnShipment, $this> */
    public function returnShipments(): HasMany
    {
        return $this->hasMany(ReturnShipment::class, 'return_request_id');
    }

    /** @return HasOne<RefundWorkflow, $this> */
    public function refundWorkflow(): HasOne
    {
        return $this->hasOne(RefundWorkflow::class);
    }
}
