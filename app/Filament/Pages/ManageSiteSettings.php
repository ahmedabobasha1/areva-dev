<?php

namespace App\Filament\Pages;

use App\Models\SiteSetting;
use BackedEnum;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use UnitEnum;

class ManageSiteSettings extends SingletonPage
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCog6Tooth;

    protected static ?string $navigationLabel = 'Site Settings';

    protected static string|UnitEnum|null $navigationGroup = 'Settings';

    protected static ?int $navigationSort = 1;

    protected static ?string $title = 'Site Settings';

    protected static function modelClass(): string
    {
        return SiteSetting::class;
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Tabs::make('Settings')
                    ->persistTabInQueryString()
                    ->columnSpanFull()
                    ->tabs([
                        Tab::make('Branding')
                            ->schema([
                                SpatieMediaLibraryFileUpload::make('logo')->disk('public')
                                    ->collection('logo')
                                    ->image()
                                    ->imageEditor(),
                                SpatieMediaLibraryFileUpload::make('logo_dark')->disk('public')
                                    ->collection('logo_dark')
                                    ->label('Logo (dark)')
                                    ->image()
                                    ->imageEditor(),
                                SpatieMediaLibraryFileUpload::make('favicon')->disk('public')
                                    ->collection('favicon')
                                    ->image(),
                                TextInput::make('preloader_text'),
                                FileUpload::make('company_profile_path')
                                    ->label('Company profile (PDF)')
                                    ->disk('public')
                                    ->directory('company')
                                    ->acceptedFileTypes(['application/pdf'])
                                    ->downloadable(),
                            ]),
                        Tab::make('Contact')
                            ->columns(2)
                            ->schema([
                                TextInput::make('phone')->tel(),
                                TextInput::make('whatsapp')->tel(),
                                TextInput::make('email')->email()->columnSpanFull(),
                            ]),
                        Tab::make('Offices')
                            ->columns(2)
                            ->schema([
                                TextInput::make('office_1_title')->label('Office 1 title'),
                                Textarea::make('office_1_address')->label('Office 1 address')->rows(2),
                                TextInput::make('office_2_title')->label('Office 2 title'),
                                Textarea::make('office_2_address')->label('Office 2 address')->rows(2),
                                Textarea::make('map_embed_url')
                                    ->label('Map embed URL')
                                    ->rows(2)
                                    ->columnSpanFull(),
                            ]),
                        Tab::make('Social')
                            ->columns(2)
                            ->schema([
                                TextInput::make('facebook')->url(),
                                TextInput::make('instagram')->url(),
                                TextInput::make('linkedin')->url(),
                                TextInput::make('youtube')->url(),
                            ]),
                        Tab::make('Footer')
                            ->schema([
                                TextInput::make('footer_cta')->label('Footer CTA'),
                                TextInput::make('copyright'),
                            ]),
                    ]),
            ]);
    }
}
