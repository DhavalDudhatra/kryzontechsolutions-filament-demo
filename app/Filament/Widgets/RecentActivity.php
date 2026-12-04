<?php

namespace App\Filament\Widgets;

use App\Enums\Permission;
use App\Filament\Resources\ActivityLogs\ActivityLogResource;
use App\Filament\Widgets\Concerns\IsNotLazyLoaded;
use Filament\Widgets\Widget;
use Illuminate\Support\Facades\Gate;
use Spatie\Activitylog\Models\Activity;

class RecentActivity extends Widget
{
    use IsNotLazyLoaded;

    protected static ?int $sort = 4;

    protected int|string|array $columnSpan = 2;

    protected string $view = 'filament.widgets.recent-activity';

    // Only admins who can view the audit trail see this widget.
    public static function canView(): bool
    {
        return Gate::allows(Permission::ActivityLogsView->value);
    }

    protected function getViewData(): array
    {
        $activities = Activity::query()->with('causer')->latest('created_at')->limit(8)->get()
            ->map(fn (Activity $activity) => [
                'description' => $activity->description,
                'event' => $activity->event ?? 'info',
                'who' => $activity->causer->name ?? 'System',
                'when' => $activity->created_at?->diffForHumans() ?? '',
                'subject' => $activity->subject_type ? class_basename($activity->subject_type).' #'.$activity->subject_id : null,
                'url' => ActivityLogResource::getUrl('view', ['record' => $activity]),
            ]);

        return ['activities' => $activities];
    }
}
