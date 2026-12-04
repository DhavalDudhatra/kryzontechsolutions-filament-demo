<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Services\Reporting\ScheduledReportService;
use Illuminate\Console\Command;

class RunScheduledReports extends Command
{
    protected $signature = 'reports:run-scheduled';

    protected $description = 'Generate and deliver due scheduled reports';

    public function handle(ScheduledReportService $scheduledReports): int
    {
        $count = $scheduledReports->runDue();

        $this->info("Queued {$count} scheduled report(s).");

        return self::SUCCESS;
    }
}
