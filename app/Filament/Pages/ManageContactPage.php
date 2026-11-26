<?php

namespace App\Filament\Pages;

use App\Models\ContactPage;
use BackedEnum;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use RalphJSmit\Filament\SEO\SEO;
use UnitEnum;

class ManageContactPage extends SingletonPage
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPhone;

    protected static ?string $navigationLabel = 'Contact Page';

    protected static string|UnitEnum|null $navigationGroup = 'Pages';

    protected static ?int $navigationSort = 4;

    protected static ?string $title = 'Contact Page';

    protected static function modelClass(): string
    {
        return ContactPage::class;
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
                                TextInput::make('faq_title'),
                                TextInput::make('form_title'),
                                Textarea::make('form_body')->rows(4),
                            ]),
                        Tab::make('SEO')
                            ->schema([
                                SEO::make(),
                            ]),
                    ]),
            ]);
    }
}
