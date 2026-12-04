<?php

declare(strict_types=1);

namespace App\Services\Reporting;

use App\Models\ScheduledReport;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Log;

class ScheduledReportService
{
    public function __construct(private readonly ReportExportService $exports) {}

    /**
     * Run every due scheduled report once per period. Export deduplication
     * guarantees a report is calculated only once per period.
     */
    public function runDue(?Carbon $now = null): int
    {
        $now ??= Carbon::now();

        $reports = ScheduledReport::query()
            ->with('createdBy')
            ->where('is_active', true)
            ->where(fn ($query) => $query->whereNull('next_run_at')->orWhere('next_run_at', '<=', $now))
            ->orderBy('id')
            ->get();

        $generated = 0;

        foreach ($reports as $scheduledReport) {
            if ($scheduledReport->createdBy === null) {
                continue;
            }

            $filters = $this->periodFilters($scheduledReport, $now);
            $deduplicationKey = sprintf(
                'scheduled-%d-%s-%s',
                $scheduledReport->id,
                $filters['date_from'],
                $filters['date_to'],
            );

            try {
                $this->exports->queue(
                    $scheduledReport->report_type,
                    $scheduledReport->format,
                    $filters,
                    $scheduledReport->createdBy,
                    $scheduledReport,
                    $deduplicationKey,
                );

                $generated++;
            } catch (AuthorizationException $exception) {
                Log::warning('Scheduled report owner is no longer authorized; disabling it.', [
                    'scheduled_report_id' => $scheduledReport->id,
                    'exception' => $exception->getMessage(),
                ]);
                $scheduledReport->forceFill(['is_active' => false])->save();

                continue;
            }

            $scheduledReport->forceFill([
                'last_run_at' => $now,
                'next_run_at' => $this->nextRunAt($scheduledReport, $now),
            ])->save();
        }

        return $generated;
    }

    /**
     * @return array<string, mixed>
     */
    private function periodFilters(ScheduledReport $scheduledReport, Carbon $now): array
    {
        $filters = $scheduledReport->filters ?? [];

        if (filled($filters['date_from'] ?? null) && filled($filters['date_to'] ?? null) && ! ($filters['relative'] ?? false)) {
            unset($filters['relative']);

            return $filters;
        }

        [$start, $end] = match ($scheduledReport->frequency) {
            ScheduledReport::FREQUENCY_DAILY => [$now->copy()->subDay()->startOfDay(), $now->copy()->subDay()->endOfDay()],
            ScheduledReport::FREQUENCY_WEEKLY => [$now->copy()->subWeek()->startOfDay(), $now->copy()->subDay()->endOfDay()],
            default => [$now->copy()->subMonthNoOverflow()->startOfMonth(), $now->copy()->subMonthNoOverflow()->endOfMonth()],
        };

        $filters['date_from'] = $start->toDateString();
        $filters['date_to'] = $end->toDateString();
        unset($filters['relative'], $filters['period']);

        return $filters;
    }

    private function nextRunAt(ScheduledReport $scheduledReport, Carbon $now): Carbon
    {
        return match ($scheduledReport->frequency) {
            ScheduledReport::FREQUENCY_DAILY => $now->copy()->addDay(),
            ScheduledReport::FREQUENCY_WEEKLY => $now->copy()->addWeek(),
            default => $now->copy()->addMonthNoOverflow(),
        };
    }
}
