<?php

namespace App\Filament\Resources\Projects\Schemas;

use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;
use RalphJSmit\Filament\SEO\SEO;

class ProjectForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Tabs::make('Project')
                    ->persistTabInQueryString()
                    ->columnSpanFull()
                    ->tabs([
                        Tab::make('Content')
                            ->schema([
                                TextInput::make('title')
                                    ->required()
                                    ->maxLength(255)
                                    ->live(onBlur: true)
                                    ->afterStateUpdated(function (string $operation, ?string $state, Get $get, Set $set): void {
                                        if ($operation === 'create' && blank($get('slug')) && filled($state)) {
                                            $set('slug', Str::slug($state));
                                        }
                                    }),
                                TextInput::make('slug')
                                    ->required()
                                    ->maxLength(255)
                                    ->alphaDash()
                                    ->unique(ignoreRecord: true),
                                Textarea::make('excerpt')
                                    ->rows(3)
                                    ->columnSpanFull(),
                                RichEditor::make('body')
                                    ->columnSpanFull(),
                                TextInput::make('category')
                                    ->maxLength(255),
                                TextInput::make('status_label')
                                    ->maxLength(255),
                            ])
                            ->columns(2),
                        Tab::make('Details')
                            ->schema([
                                Repeater::make('meta')
                                    ->label('Meta (label / value)')
                                    ->schema([
                                        TextInput::make('label')->required(),
                                        TextInput::make('value')->required(),
                                    ])
                                    ->columns(2)
                                    ->reorderable()
                                    ->collapsible()
                                    ->defaultItems(0),
                                Repeater::make('benefits')
                                    ->simple(
                                        TextInput::make('text')->required(),
                                    )
                                    ->reorderable()
                                    ->defaultItems(0),
                            ]),
                        Tab::make('Media')
                            ->schema([
                                SpatieMediaLibraryFileUpload::make('cover')
                                    ->disk('public')
                                    ->collection('cover')
                                    ->image()
                                    ->imageEditor()
                                    ->columnSpanFull(),
                                SpatieMediaLibraryFileUpload::make('gallery')
                                    ->disk('public')
                                    ->collection('gallery')
                                    ->image()
                                    ->multiple()
                                    ->reorderable()
                                    ->panelLayout('grid')
                                    ->columnSpanFull(),
                            ]),
                        Tab::make('Publishing')
                            ->schema([
                                Toggle::make('is_published')
                                    ->default(true),
                                Toggle::make('is_featured'),
                                TextInput::make('sort_order')
                                    ->numeric()
                                    ->default(0),
                            ])
                            ->columns(3),
                        Tab::make('SEO')
                            ->schema([
                                SEO::make(),
                            ]),
                    ]),
            ]);
    }
}
