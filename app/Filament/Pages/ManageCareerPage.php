<?php

namespace App\Filament\Pages;

use App\Models\CareerPage;
use BackedEnum;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use RalphJSmit\Filament\SEO\SEO;
use UnitEnum;

class ManageCareerPage extends SingletonPage
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBriefcase;

    protected static ?string $navigationLabel = 'Career Page';

    protected static string|UnitEnum|null $navigationGroup = 'Pages';

    protected static ?int $navigationSort = 3;

    protected static ?string $title = 'Career Page';

    protected static function modelClass(): string
    {
        return CareerPage::class;
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Tabs::make('Sections')
                    ->persistTabInQueryString()
                    ->columnSpanFull()
                    ->tabs([
                        Tab::make('Page')
                            ->schema([
                                TextInput::make('page_title'),
                                TextInput::make('intro_title'),
                                Textarea::make('intro_body')->rows(5),
                                TextInput::make('form_title'),
                            ]),
                        Tab::make('SEO')
                            ->schema([
                                SEO::make(),
                            ]),
                    ]),
            ]);
    }
}
