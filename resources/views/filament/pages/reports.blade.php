<x-filament-panels::page>
    {{ $this->form }}

    @if ($result)
        <section class="mt-6 space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <h2 class="text-lg font-semibold">{{ $reportLabel }}</h2>
                <span class="text-sm text-gray-500 dark:text-gray-400">
                    {{ count($result['rows']) }} row(s) from transactional data
                </span>
            </div>

            <div class="overflow-x-auto rounded-xl border border-gray-200 dark:border-white/10">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 dark:bg-white/5">
                        <tr>
                            @foreach ($result['columns'] as $label)
                                <th class="whitespace-nowrap px-3 py-2 text-left font-semibold">{{ $label }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($result['rows'] as $row)
                            <tr class="border-t border-gray-100 dark:border-white/10">
                                @foreach (array_keys($result['columns']) as $key)
                                    <td class="whitespace-nowrap px-3 py-2">{{ $row[$key] ?? '-' }}</td>
                                @endforeach
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ count($result['columns']) }}" class="px-3 py-4 text-center text-gray-500">
                                    No records for the selected period.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($result['totals'] !== [])
                <div class="grid gap-2 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($result['totals'] as $key => $value)
                        <div class="rounded-xl border border-gray-200 p-3 dark:border-white/10">
                            <div class="text-xs uppercase tracking-wide text-gray-500">{{ $result['columns'][$key] ?? $key }}</div>
                            <div class="text-lg font-semibold">{{ is_numeric($value) ? number_format((float) $value, 2) : $value }}</div>
                        </div>
                    @endforeach
                </div>
            @endif

            @if ($result['checks'] !== [])
                <div class="rounded-xl border border-gray-200 p-3 dark:border-white/10">
                    <h3 class="mb-2 text-sm font-semibold">Total validation</h3>
                    <ul class="space-y-1 text-sm">
                        @foreach ($result['checks'] as $check)
                            <li class="{{ $check['passed'] ? 'text-success-600' : 'text-danger-600' }}">
                                {{ $check['passed'] ? 'PASS' : 'FAIL' }} — {{ $check['name'] }}
                                (expected {{ number_format((float) $check['expected'], 2) }}, actual {{ number_format((float) $check['actual'], 2) }})
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </section>
    @endif
</x-filament-panels::page>
