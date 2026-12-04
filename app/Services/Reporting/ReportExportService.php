<?php

declare(strict_types=1);

namespace App\Services\Reporting;

use App\Enums\ReportFormat;
use App\Enums\ReportType;
use App\Exports\ReportDatasetSheet;
use App\Jobs\GenerateReportExport;
use App\Models\ReportExport;
use App\Models\ScheduledReport;
use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Excel as ExcelWriter;
use Maatwebsite\Excel\Facades\Excel;
use Spatie\LaravelPdf\Facades\Pdf;
use Throwable;

class ReportExportService
{
    /**
     * Queue an export once per report/format/filter combination.
     *
     * @param  array<string, mixed>  $filters
     */
    public function queue(
        ReportType $type,
        ReportFormat $format,
        array $filters = [],
        ?User $user = null,
        ?ScheduledReport $scheduledReport = null,
        ?string $deduplicationKey = null,
    ): ReportExport {
        $this->authorize($type, $user, $scheduledReport);

        $filters = $this->scopedFilters($filters, $user);
        $filtersHash = hash('sha256', json_encode($this->normalizeArray($filters), JSON_THROW_ON_ERROR));

        $deduplicationKey ??= hash('sha256', implode('|', [
            $type->value,
            $format->value,
            $filtersHash,
            (string) ($user?->id ?? 0),
        ]));

        $export = ReportExport::query()->firstOrCreate(
            ['deduplication_key' => $deduplicationKey],
            [
                'report_type' => $type,
                'format' => $format,
                'filters' => $filters,
                'filters_hash' => $filtersHash,
                'status' => ReportExport::STATUS_PENDING,
                'user_id' => $user?->id,
                'merchant_id' => $filters['merchant_id'] ?? null,
                'scheduled_report_id' => $scheduledReport?->id,
            ],
        );

        if ($export->status === ReportExport::STATUS_FAILED) {
            $export->forceFill(['status' => ReportExport::STATUS_PENDING, 'error_message' => null])->save();
        }

        if (in_array($export->status, [ReportExport::STATUS_PENDING, ReportExport::STATUS_PROCESSING], true)) {
            GenerateReportExport::dispatch($export->id);
        }

        return $export;
    }

    public function generate(ReportExport $export): ReportExport
    {
        $claimed = ReportExport::query()
            ->whereKey($export->id)
            ->whereIn('status', [ReportExport::STATUS_PENDING, ReportExport::STATUS_FAILED])
            ->update(['status' => ReportExport::STATUS_PROCESSING, 'error_message' => null]);

        if ($claimed === 0 && $export->status !== ReportExport::STATUS_PROCESSING) {
            return $export->refresh();
        }

        $export->refresh();

        try {
            $dataset = app(ReportService::class)->build($export->report_type, $export->filters ?? []);
            $path = $this->pathFor($export);

            match ($export->format) {
                ReportFormat::Csv => $this->writeCsv($export, $dataset, $path),
                ReportFormat::Excel => Excel::store(new ReportDatasetSheet($dataset), $path, 'local', ExcelWriter::XLSX),
                ReportFormat::Pdf => $this->writePdf($export, $dataset, $path),
            };

            $export->forceFill([
                'status' => ReportExport::STATUS_COMPLETED,
                'file_path' => $path,
                'file_size' => Storage::disk('local')->exists($path) ? Storage::disk('local')->size($path) : 0,
                'generated_rows' => count($dataset->rows),
                'generated_at' => Carbon::now(),
                'error_message' => null,
            ])->save();
        } catch (Throwable $exception) {
            Log::error('Report export generation failed.', [
                'report_export_id' => $export->id,
                'report_type' => $export->report_type->value,
                'exception' => $exception->getMessage(),
            ]);

            $export->forceFill([
                'status' => ReportExport::STATUS_FAILED,
                'error_message' => Str::limit($exception->getMessage(), 1000),
            ])->save();
        }

        return $export->refresh();
    }

    public function pathFor(ReportExport $export): string
    {
        return sprintf(
            'reports/%s/%s/%s.%s',
            $export->report_type->value,
            Carbon::now()->format('Ymd'),
            Str::substr($export->deduplication_key, 0, 32),
            $export->format->extension(),
        );
    }

    public function deleteFile(ReportExport $export): void
    {
        if (filled($export->file_path) && Storage::disk('local')->exists($export->file_path)) {
            Storage::disk('local')->delete($export->file_path);
        }
    }

    private function writeCsv(ReportExport $export, ReportDataset $dataset, string $path): void
    {
        $stream = fopen('php://temp', 'r+');

        if ($stream === false) {
            throw new \RuntimeException('Unable to open a temporary stream for the CSV export.');
        }

        fputcsv($stream, $dataset->columnLabels());

        foreach ($dataset->rawRows() as $row) {
            fputcsv($stream, array_map(fn (mixed $value): mixed => $this->sanitizeCsvValue($value), $row));
        }

        foreach ($dataset->checks as $check) {
            fputcsv($stream, [
                $check['passed'] ? 'PASS' : 'FAIL',
                $check['name'],
                $check['expected'],
                $check['actual'],
            ]);
        }

        rewind($stream);
        Storage::disk('local')->writeStream($path, $stream);

        if (is_resource($stream)) {
            fclose($stream);
        }
    }

    private function writePdf(ReportExport $export, ReportDataset $dataset, string $path): void
    {
        Pdf::view('reports.pdf', [
            'type' => $export->report_type,
            'dataset' => $dataset,
            'generatedAt' => Carbon::now(),
        ])->format('a4')->save(Storage::disk('local')->path($path));
    }

    private function sanitizeCsvValue(mixed $value): mixed
    {
        if (! is_string($value) || $value === '') {
            return $value;
        }

        return preg_match('/^[=+\-@\t\r]/', $value) === 1 ? "'".$value : $value;
    }

    /**
     * @param  array<string, mixed>  $filters
     * @return array<string, mixed>
     */
    private function scopedFilters(array $filters, ?User $user): array
    {
        if ($user instanceof User && ! $user->hasAnyRole(['super_admin', 'admin', 'staff'])) {
            $filters['merchant_id'] = $user->isSeller() ? ($user->primaryMerchant?->id ?? 0) : 0;
        }

        unset($filters['page'], $filters['per_page']);

        return $filters;
    }

    /**
     * @param  array<int|string, mixed>  $values
     * @return array<int|string, mixed>
     */
    private function normalizeArray(array $values): array
    {
        $normalized = [];

        foreach ($values as $key => $value) {
            if ($value === null || $value === '') {
                continue;
            }

            $normalized[$key] = is_array($value) ? $this->normalizeArray($value) : $value;
        }

        ksort($normalized);

        return $normalized;
    }

    private function authorize(ReportType $type, ?User $user, ?ScheduledReport $scheduledReport): void
    {
        if ($user instanceof User) {
            if (Gate::forUser($user)->denies($type->permission()->value) || $user->cannot('reports.export')) {
                throw new AuthorizationException('You are not allowed to export this report.');
            }

            return;
        }

        if (! $scheduledReport instanceof ScheduledReport) {
            throw new AuthorizationException('A user or scheduled report is required to export a report.');
        }

        $creator = $scheduledReport->createdBy;

        if (! $creator instanceof User || Gate::forUser($creator)->denies($type->permission()->value)) {
            throw new AuthorizationException('The scheduled report owner is not allowed to export this report.');
        }
    }
}
