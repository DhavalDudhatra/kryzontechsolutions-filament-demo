<?php

declare(strict_types=1);

namespace App\Exports;

use App\Services\Reporting\ReportDataset;
use Maatwebsite\Excel\Concerns\FromArray;

class ReportDatasetSheet implements FromArray
{
    public function __construct(private readonly ReportDataset $dataset) {}

    public function array(): array
    {
        $rows = [$this->dataset->columnLabels()];

        foreach ($this->dataset->rawRows() as $row) {
            $rows[] = array_map(fn (mixed $value): mixed => $this->sanitize($value), $row);
        }

        return $rows;
    }

    private function sanitize(mixed $value): mixed
    {
        if (! is_string($value) || $value === '') {
            return $value;
        }

        return preg_match('/^[=+\-@\t\r]/', $value) === 1 ? "'".$value : $value;
    }
}
