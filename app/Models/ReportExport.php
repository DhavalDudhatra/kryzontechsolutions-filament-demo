<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\ReportFormat;
use App\Enums\ReportType;
use App\Models\Concerns\HasMerchantVisibility;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReportExport extends Model
{
    use HasMerchantVisibility;

    public const STATUS_PENDING = 'pending';

    public const STATUS_PROCESSING = 'processing';

    public const STATUS_COMPLETED = 'completed';

    public const STATUS_FAILED = 'failed';

    protected $fillable = [
        'report_type',
        'format',
        'filters',
        'filters_hash',
        'deduplication_key',
        'status',
        'file_path',
        'file_size',
        'generated_rows',
        'error_message',
        'generated_at',
        'user_id',
        'merchant_id',
        'scheduled_report_id',
    ];

    protected $casts = [
        'report_type' => ReportType::class,
        'format' => ReportFormat::class,
        'filters' => 'array',
        'generated_at' => 'datetime',
    ];

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** @return BelongsTo<ScheduledReport, $this> */
    public function scheduledReport(): BelongsTo
    {
        return $this->belongsTo(ScheduledReport::class);
    }

    public function isCompleted(): bool
    {
        return $this->status === self::STATUS_COMPLETED;
    }
}
