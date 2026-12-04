<?php

namespace App\Filament\Resources\ActivityLogs\Tables;

use App\Models\User;
use App\Support\DateFormats;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Spatie\Activitylog\Models\Activity;

class ActivityLogsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('causer.name')->label('Causer')->placeholder('System')->searchable()->sortable(),
                TextColumn::make('description')->searchable()->limit(60),
                TextColumn::make('subject_type')->label('Subject')->formatStateUsing(fn (?string $state): string => class_basename($state ?? '-'))->sortable(),
                TextColumn::make('event')->badge()->sortable()->placeholder('-')->colors([
                    'success' => 'created',
                    'info' => 'updated',
                    'danger' => 'deleted',
                    'warning' => 'restored',
                    'gray' => fn (?string $state): bool => blank($state) || ! in_array($state, ['created', 'updated', 'deleted', 'restored'], true),
                ]),
                TextColumn::make('created_at')->dateTime(DateFormats::dateTime())->sortable(),
            ])
            ->filters([
                SelectFilter::make('module')
                    ->label('Module')
                    ->options([
                        'catalogue.products' => 'Products',
                        'catalogue.categories' => 'Categories',
                        'sales.orders' => 'Orders',
                        'sales.order_items' => 'Order items',
                        'access.users' => 'Users',
                        'content.email_templates' => 'Email templates',
                        'system.settings' => 'Settings',
                    ])
                    ->query(fn (Builder $query, array $data): Builder => $query->when(
                        $data['value'] ?? null,
                        fn (Builder $query, string $value): Builder => $query->where('log_name', $value),
                    )),
                SelectFilter::make('event')
                    ->options(fn (): array => Activity::query()->whereNotNull('event')->distinct()->pluck('event', 'event')->all()),
                SelectFilter::make('causer_id')
                    ->label('Admin')
                    ->options(fn (): array => User::query()->orderBy('name')->pluck('name', 'id')->all())
                    ->query(fn (Builder $query, array $data): Builder => $query->when(
                        $data['value'] ?? null,
                        fn (Builder $query, string $value): Builder => $query->where('causer_type', (new User)->getMorphClass())->where('causer_id', $value),
                    )),
            ])
            ->recordActions([
                ViewAction::make()->iconButton(),
            ])
            ->paginated([10, 25, 50, 100])
            ->defaultSort('created_at', 'desc')
            ->poll('5s');
    }
}
