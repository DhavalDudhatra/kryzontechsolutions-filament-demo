<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\EmploymentType;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Auth;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

/**
 * Employee record. Salary is excluded from array/JSON serialization and is
 * only exposed through payroll-authorized screens.
 *
 * @property int|string|null $created_by
 */
class Employee extends Model
{
    use LogsActivity;

    protected $fillable = [
        'user_id',
        'department_id',
        'employee_number',
        'first_name',
        'last_name',
        'email',
        'phone',
        'position',
        'employment_type',
        'hire_date',
        'termination_date',
        'salary',
        'is_active',
        'created_by',
    ];

    protected $hidden = ['salary'];

    protected $casts = [
        'employment_type' => EmploymentType::class,
        'hire_date' => 'date',
        'termination_date' => 'date',
        'salary' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['department_id', 'employee_number', 'first_name', 'last_name', 'email', 'position', 'employment_type', 'hire_date', 'termination_date', 'is_active'])
            ->useLogName('hr.employees')
            ->logOnlyDirty()
            ->dontLogEmptyChanges();
    }

    protected static function booted(): void
    {
        static::creating(function (Employee $employee): void {
            $employee->created_by = $employee->created_by ?? (filled($authId = Auth::id()) ? (int) $authId : null);
        });
    }

    protected function fullName(): Attribute
    {
        return Attribute::make(get: fn (): string => trim("{$this->first_name} {$this->last_name}"));
    }

    /** @return BelongsTo<Department, $this> */
    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** @return HasMany<Attendance, $this> */
    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class);
    }

    /** @return HasMany<LeaveRequest, $this> */
    public function leaveRequests(): HasMany
    {
        return $this->hasMany(LeaveRequest::class);
    }

    /** @return HasMany<PayrollRecord, $this> */
    public function payrollRecords(): HasMany
    {
        return $this->hasMany(PayrollRecord::class);
    }
}
