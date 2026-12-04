<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Mail\ScheduledReportMail;
use App\Models\ReportExport;
use App\Services\Reporting\ReportExportService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class GenerateReportExport implements ShouldBeUnique, ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 1;

    public int $timeout = 300;

    public function __construct(public readonly int $exportId) {}

    public function uniqueId(): string
    {
        return 'report-export-'.$this->exportId;
    }

    public function handle(ReportExportService $reports): void
    {
        $export = ReportExport::query()->find($this->exportId);

        if (! $export instanceof ReportExport) {
            return;
        }

        $generated = $reports->generate($export);

        if (! $generated->isCompleted()) {
            return;
        }

        $scheduledReport = $generated->scheduledReport;

        if ($scheduledReport === null) {
            return;
        }

        $recipients = collect($scheduledReport->recipients ?? [])
            ->filter(fn ($email): bool => is_string($email) && filter_var($email, FILTER_VALIDATE_EMAIL) !== false)
            ->unique()
            ->values();

        if ($recipients->isNotEmpty()) {
            Mail::to($recipients->all())->queue(new ScheduledReportMail($generated));
        }
    }
}
