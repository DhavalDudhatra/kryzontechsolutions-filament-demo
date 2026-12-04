@include('mail.layout', [
    'title' => 'Scheduled report',
    'body' => '<h1>'.e($export->report_type->getLabel()).'</h1><p>Your scheduled report for <strong>'.e($export->period_start ?? $export->created_at?->toDateString()).'</strong> is attached.</p><p>'.e($export->generated_rows).' rows were generated from live transactional data.</p>',
    'brand' => [
        'name' => config('app.name', 'KryzonMart'),
        'logo' => asset('logo.svg'),
    ],
])
