<?php

namespace App\Filament\Resources\ContentPages\Schemas;

use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ContentPageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Page details')
                ->schema([
                    TextInput::make('title')
                        ->required()
                        ->maxLength(160),

                    TextInput::make('slug')
                        ->required()
                        ->maxLength(120)
                        ->unique(ignoreRecord: true)
                        ->helperText('Used in the page URL, for example privacy-policy.'),

                    Textarea::make('description')
                        ->rows(3)
                        ->columnSpanFull(),

                    Toggle::make('is_published')
                        ->label('Published')
                        ->default(true),
                ])
                ->columns(2)
                ->columnSpanFull(),

            Section::make('Page content')
                ->schema([
                    Repeater::make('sections')
                        ->label('Sections')
                        ->schema([
                            TextInput::make('heading')
                                ->required()
                                ->maxLength(255),

                            Repeater::make('paragraphs')
                                ->label('Paragraphs')
                                ->simple(
                                    Textarea::make('paragraph')
                                        ->required()
                                        ->rows(3),
                                )
                                ->minItems(1)
                                ->required()
                                ->columnSpanFull(),
                        ])
                        ->minItems(1)
                        ->required()
                        ->collapsible()
                        ->columnSpanFull(),
                ])
                ->columnSpanFull(),
        ]);
    }
}
