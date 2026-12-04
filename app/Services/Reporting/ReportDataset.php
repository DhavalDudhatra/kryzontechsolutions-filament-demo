<?php

declare(strict_types=1);

namespace App\Services\Reporting;

use App\Enums\ReportType;

final class ReportDataset
{
    /**
     * @param  array<string, string>  $columns  Column key => human label.
     * @param  list<array<string, mixed>>  $rows
     * @param  array<string, float|int>  $totals
     * @param  list<array{name: string, expected: float, actual: float, passed: bool}>  $checks
     */
    public function __construct(
        public readonly ReportType $type,
        public readonly array $columns,
        public readonly array $rows,
        public readonly array $totals = [],
        public readonly array $checks = [],
    ) {}

    /** @return list<string> */
    public function columnLabels(): array
    {
        return array_values($this->columns);
    }

    /** @return list<string> */
    public function columnKeys(): array
    {
        return array_keys($this->columns);
    }

    public function isValid(): bool
    {
        return collect($this->checks)->every(static fn (array $check): bool => $check['passed']);
    }

    /** @return list<list<mixed>> */
    public function rawRows(): array
    {
        return array_map(
            fn (array $row): array => array_map(
                static fn (string $key): mixed => $row[$key] ?? null,
                $this->columnKeys(),
            ),
            $this->rows,
        );
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return [
            'type' => $this->type->value,
            'columns' => $this->columns,
            'rows' => $this->rows,
            'totals' => $this->totals,
            'checks' => $this->checks,
        ];
    }
}
