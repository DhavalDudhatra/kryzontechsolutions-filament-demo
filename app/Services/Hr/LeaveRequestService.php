<?php

declare(strict_types=1);

namespace App\Services\Hr;

use App\Enums\LeaveRequestStatus;
use App\Models\Employee;
use App\Models\LeaveRequest;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class LeaveRequestService
{
    /**
     * @param  array{type: string, start_date: string, end_date: string, days?: float|int|string|null, reason?: string|null}  $attributes
     */
    public function submit(Employee $employee, array $attributes): LeaveRequest
    {
        $start = Carbon::parse($attributes['start_date'])->startOfDay();
        $end = Carbon::parse($attributes['end_date'])->startOfDay();

        if ($end->lessThan($start)) {
            throw new InvalidArgumentException('Leave end date cannot be before the start date.');
        }

        return DB::transaction(fn (): LeaveRequest => LeaveRequest::query()->create([
            'employee_id' => $employee->id,
            'type' => $attributes['type'],
            'start_date' => $start->toDateString(),
            'end_date' => $end->toDateString(),
            'days' => $attributes['days'] ?? $start->diffInDays($end) + 1,
            'reason' => $attributes['reason'] ?? null,
            'status' => LeaveRequestStatus::Pending,
            'created_by' => Auth::id(),
        ]));
    }

    public function approve(LeaveRequest $leaveRequest): LeaveRequest
    {
        return $this->decide($leaveRequest, LeaveRequestStatus::Approved);
    }

    public function reject(LeaveRequest $leaveRequest): LeaveRequest
    {
        return $this->decide($leaveRequest, LeaveRequestStatus::Rejected);
    }

    private function decide(LeaveRequest $leaveRequest, LeaveRequestStatus $status): LeaveRequest
    {
        if ($leaveRequest->status !== LeaveRequestStatus::Pending) {
            throw new InvalidArgumentException('Only pending leave requests can be decided.');
        }

        $leaveRequest->forceFill([
            'status' => $status,
            'approved_by' => Auth::id(),
            'decided_at' => Carbon::now(),
        ])->save();

        return $leaveRequest;
    }
}
