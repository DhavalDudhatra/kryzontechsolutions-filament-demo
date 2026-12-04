<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>{{ $type->getLabel() }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 10px; color: #111827; }
        h1 { font-size: 16px; margin-bottom: 4px; }
        .meta { color: #6b7280; margin-bottom: 12px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 12px; }
        th, td { border: 1px solid #d1d5db; padding: 4px 6px; text-align: left; vertical-align: top; }
        th { background: #f3f4f6; }
        td.numeric, th.numeric { text-align: right; }
        .checks { margin-top: 12px; }
        .pass { color: #047857; }
        .fail { color: #b91c1c; }
    </style>
</head>
<body>
    <h1>{{ $type->getLabel() }}</h1>
    <div class="meta">Generated {{ $generatedAt->toDateTimeString() }} from transactional database records.</div>

    <table>
        <thead>
            <tr>
                @foreach ($dataset->columnLabels() as $label)
                    <th>{{ $label }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @forelse ($dataset->rows as $row)
                <tr>
                    @foreach ($dataset->columnKeys() as $key)
                        <td>{{ is_numeric($row[$key] ?? null) ? number_format((float) $row[$key], 2, '.', '') : ($row[$key] ?? '') }}</td>
                    @endforeach
                </tr>
            @empty
                <tr><td colspan="{{ count($dataset->columns) }}">No records for the selected period.</td></tr>
            @endforelse
        </tbody>
    </table>

    @if ($dataset->totals !== [])
        <table>
            <thead><tr><th>Total</th><th>Value</th></tr></thead>
            <tbody>
                @foreach ($dataset->totals as $key => $value)
                    <tr>
                        <td>{{ $dataset->columns[$key] ?? $key }}</td>
                        <td>{{ number_format((float) $value, 2, '.', '') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    @if ($dataset->checks !== [])
        <table class="checks">
            <thead><tr><th>Validation</th><th>Expected</th><th>Actual</th><th>Status</th></tr></thead>
            <tbody>
                @foreach ($dataset->checks as $check)
                    <tr>
                        <td>{{ $check['name'] }}</td>
                        <td>{{ number_format($check['expected'], 2, '.', '') }}</td>
                        <td>{{ number_format($check['actual'], 2, '.', '') }}</td>
                        <td class="{{ $check['passed'] ? 'pass' : 'fail' }}">{{ $check['passed'] ? 'PASS' : 'FAIL' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</body>
</html>
