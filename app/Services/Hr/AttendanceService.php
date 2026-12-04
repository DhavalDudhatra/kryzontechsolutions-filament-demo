<?php

declare(strict_types=1);

namespace App\Services\Hr;

use App\Enums\AttendanceStatus;
use App\Models\Attendance;
use App\Models\Employee;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class AttendanceService
{
    /**
     * @param  array{date: string, check_in?: string|null, check_out?: string|null, status?: AttendanceStatus|string|null, worked_minutes?: int|null, notes?: string|null}  $attributes
     */
    public function record(Employee $employee, array $attributes): Attendance
    {
        $date = Carbon::parse($attributes['date'])->toDateString();
        $status = $attributes['status'] ?? AttendanceStatus::Present;

        if (is_string($status)) {
            $status = AttendanceStatus::from($status);
        }

        return DB::transaction(function () use ($employee, $attributes, $date, $status): Attendance {
            $checkIn = $attributes['check_in'] ?? null;
            $checkOut = $attributes['check_out'] ?? null;
            $workedMinutes = $attributes['worked_minutes'] ?? $this->calculateWorkedMinutes($checkIn, $checkOut);

            if ($status === AttendanceStatus::HalfDay && ! filled($attributes['worked_minutes'] ?? null)) {
                $workedMinutes = 240;
            }

            return Attendance::query()->updateOrCreate(
                ['employee_id' => $employee->id, 'date' => Carbon::parse($date)->toDateTimeString()],
                [
                    'check_in' => $checkIn,
                    'check_out' => $checkOut,
                    'status' => $status,
                    'worked_minutes' => $workedMinutes,
                    'notes' => $attributes['notes'] ?? null,
                ],
            );
        });
    }

    /**
     * @return array{present: int, absent: int, late: int, half_day: int, leave: int, worked_minutes: int, days: int}
     */
    public function monthlySummary(Employee $employee, int $year, int $month): array
    {
        $start = Carbon::create($year, $month, 1)->startOfDay();
        $end = $start->copy()->endOfMonth();

        $counts = Attendance::query()
            ->where('employee_id', $employee->id)
            ->whereBetween('date', [$start->toDateString(), $end->toDateString()])
            ->selectRaw('status, COUNT(*) as total, COALESCE(SUM(worked_minutes), 0) as minutes')
            ->groupBy('status')
            ->get();

        $summary = [
            'present' => 0,
            'absent' => 0,
            'late' => 0,
            'half_day' => 0,
            'leave' => 0,
            'worked_minutes' => 0,
            'days' => (int) $counts->sum('total'),
        ];

        foreach ($counts as $row) {
            $status = $row->status instanceof AttendanceStatus ? $row->status->value : (string) $row->status;

            if (array_key_exists($status, $summary)) {
                $summary[$status] = (int) $row->total;
            }

            $summary['worked_minutes'] += (int) $row->minutes;
        }

        return $summary;
    }

    private function calculateWorkedMinutes(?string $checkIn, ?string $checkOut): int
    {
        if (! filled($checkIn) || ! filled($checkOut)) {
            return 0;
        }

        $start = Carbon::parse($checkIn);
        $end = Carbon::parse($checkOut);

        return max(0, (int) $start->diffInMinutes($end, false));
    }
}
