<x-filament-widgets::widget>
    <x-filament::section
        heading="Recent changes"
        description="Latest updates across your shop, newest first — so you know what happened and when."
        icon="heroicon-o-clock"
        icon-size="md"
        compact
        collapsible
    >
        <div class="space-y-3">
            @forelse ($activities as $activity)
                <div class="flex items-center gap-3 rounded-lg border border-gray-200 p-3 dark:border-white/10">
                    <x-filament::icon
                        :icon="match($activity['event']) {
                            'created' => 'heroicon-o-plus-circle',
                            'updated' => 'heroicon-o-pencil-square',
                            'deleted' => 'heroicon-o-trash',
                            default => 'heroicon-o-information-circle',
                        }"
                        class="size-6 shrink-0 text-primary-600 dark:text-primary-400"
                    />
                    <div class="min-w-0 flex-1">
                        <a href="{{ $activity['url'] }}" class="block truncate text-sm font-medium text-gray-900 hover:text-primary-600 dark:text-white dark:hover:text-primary-400">
                            {{ $activity['description'] }}
                        </a>
                        <p class="text-xs text-gray-500 dark:text-gray-400">
                            {{ $activity['who'] }} &middot; {{ $activity['when'] }}
                            @if (filled($activity['subject']))
                                &middot; {{ $activity['subject'] }}
                            @endif
                        </p>
                    </div>
                    <x-filament::badge :color="match($activity['event']) {
                        'created' => 'success',
                        'updated' => 'info',
                        'deleted' => 'danger',
                        default => 'gray',
                    }">
                        {{ ucfirst((string) $activity['event']) }}
                    </x-filament::badge>
                </div>
            @empty
                <div class="rounded-lg bg-gray-50 p-4 text-center dark:bg-white/5">
                    <p class="text-sm font-medium text-gray-900 dark:text-white">You're all caught up</p>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                        No recent changes yet. Add a product or place an order and it will show up here.
                    </p>
                </div>
            @endforelse
        </div>

        <div class="mt-4 border-t border-gray-200 pt-4 dark:border-white/10">
            <a href="{{ \App\Filament\Resources\ActivityLogs\ActivityLogResource::getUrl() }}"
               class="text-sm font-medium text-primary-600 hover:text-primary-500 dark:text-primary-400">
                View full activity history →
            </a>
        </div>
    </x-filament::section>
</x-filament-widgets::widget>
