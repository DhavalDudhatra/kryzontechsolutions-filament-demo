<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\PayrollStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Payroll amounts are financially sensitive and intentionally excluded from
 * array/JSON serialization.
 */
class PayrollRecord extends Model
{
    protected $fillable = [
        'employee_id',
        'period_start',
        'period_end',
        'base_salary',
        'allowances',
        'deductions',
        'tax_amount',
        'net_pay',
        'status',
        'paid_at',
        'approved_by',
        'notes',
        'created_by',
    ];

    protected $hidden = ['base_salary', 'allowances', 'deductions', 'tax_amount', 'net_pay'];

    protected $casts = [
        'period_start' => 'date',
        'period_end' => 'date',
        'base_salary' => 'decimal:2',
        'allowances' => 'decimal:2',
        'deductions' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'net_pay' => 'decimal:2',
        'status' => PayrollStatus::class,
        'paid_at' => 'datetime',
    ];

    /** @return BelongsTo<Employee, $this> */
    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    /** @return BelongsTo<User, $this> */
    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
}
