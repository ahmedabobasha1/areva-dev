<?php

namespace App\Filament\Pages;

use App\Models\ErrorPage;
use BackedEnum;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use RalphJSmit\Filament\SEO\SEO;
use UnitEnum;

class ManageErrorPage extends SingletonPage
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedExclamationTriangle;

    protected static ?string $navigationLabel = '404 Page';

    protected static string|UnitEnum|null $navigationGroup = 'Pages';

    protected static ?int $navigationSort = 5;

    protected static ?string $title = '404 Page';

    protected static function modelClass(): string
    {
        return ErrorPage::class;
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
                        Tab::make('Content')
                            ->schema([
                                TextInput::make('title'),
                                Textarea::make('message')->rows(3),
                                TextInput::make('home_button'),
                                TextInput::make('contact_button'),
                            ]),
                        Tab::make('SEO')
                            ->schema([
                                SEO::make(),
                            ]),
                    ]),
            ]);
    }
}
