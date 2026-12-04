<?php

declare(strict_types=1);

namespace App\Services\Hr;

use App\Enums\PayrollStatus;
use App\Models\Employee;
use App\Models\PayrollRecord;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PayrollService
{
    /**
     * Generate idempotent draft payroll records for every employee active
     * during the period. Existing paid records are never overwritten.
     *
     * @return int Number of records generated or refreshed.
     */
    public function generateForPeriod(Carbon $periodStart, Carbon $periodEnd): int
    {
        $start = $periodStart->copy()->startOfDay();
        $end = $periodEnd->copy()->endOfDay();

        if ($end->lessThan($start)) {
            throw new \InvalidArgumentException('Payroll period end cannot be before the start.');
        }

        $generated = 0;

        DB::transaction(function () use ($start, $end, &$generated): void {
            Employee::query()
                ->where('is_active', true)
                ->whereDate('hire_date', '<=', $end)
                ->where(fn ($query) => $query
                    ->whereNull('termination_date')
                    ->orWhereDate('termination_date', '>=', $start))
                ->orderBy('id')
                ->chunkById(200, function ($employees) use ($start, $end, &$generated): void {
                    foreach ($employees as $employee) {
                        $record = PayrollRecord::query()->firstOrNew([
                            'employee_id' => $employee->id,
                            'period_start' => $start->toDateTimeString(),
                            'period_end' => $end->toDateTimeString(),
                        ]);

                        if ($record->exists && $record->status === PayrollStatus::Paid) {
                            continue;
                        }

                        $baseSalary = (float) $employee->salary;
                        $allowances = (float) ($record->allowances ?? 0);
                        $deductions = (float) ($record->deductions ?? 0);
                        $taxAmount = (float) ($record->tax_amount ?? 0);

                        $record->fill([
                            'base_salary' => $baseSalary,
                            'allowances' => $allowances,
                            'deductions' => $deductions,
                            'tax_amount' => $taxAmount,
                            'net_pay' => round($baseSalary + $allowances - $deductions - $taxAmount, 2),
                            'status' => PayrollStatus::Draft,
                            'created_by' => $record->created_by ?? Auth::id(),
                        ])->save();

                        $generated++;
                    }
                });
        });

        return $generated;
    }

    public function markPaid(PayrollRecord $record): PayrollRecord
    {
        $record->forceFill([
            'status' => PayrollStatus::Paid,
            'paid_at' => Carbon::now(),
        ])->save();

        return $record;
    }

    /**
     * @return array{records: int, gross: float, deductions: float, tax: float, net: float}
     */
    public function summary(Carbon $periodStart, Carbon $periodEnd): array
    {
        $totals = PayrollRecord::query()
            ->whereDate('period_start', '>=', $periodStart->toDateString())
            ->whereDate('period_end', '<=', $periodEnd->toDateString())
            ->selectRaw('COUNT(*) as records, COALESCE(SUM(base_salary + allowances), 0) as gross, COALESCE(SUM(deductions), 0) as deductions, COALESCE(SUM(tax_amount), 0) as tax, COALESCE(SUM(net_pay), 0) as net')
            ->first();

        return [
            'records' => (int) ($totals->records ?? 0),
            'gross' => round((float) ($totals->gross ?? 0), 2),
            'deductions' => round((float) ($totals->deductions ?? 0), 2),
            'tax' => round((float) ($totals->tax ?? 0), 2),
            'net' => round((float) ($totals->net ?? 0), 2),
        ];
    }
}
