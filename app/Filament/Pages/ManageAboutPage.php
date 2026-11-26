<?php

namespace App\Filament\Pages;

use App\Models\AboutPage;
use BackedEnum;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use RalphJSmit\Filament\SEO\SEO;
use UnitEnum;

class ManageAboutPage extends SingletonPage
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedInformationCircle;

    protected static ?string $navigationLabel = 'About Page';

    protected static string|UnitEnum|null $navigationGroup = 'Pages';

    protected static ?int $navigationSort = 2;

    protected static ?string $title = 'About Page';

    protected static function modelClass(): string
    {
        return AboutPage::class;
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
                        Tab::make('General')
                            ->schema([
                                TextInput::make('page_title'),
                            ]),
                        Tab::make('Story')
                            ->schema([
                                TextInput::make('story_label'),
                                TextInput::make('story_title'),
                                TextInput::make('story_person_name'),
                                TextInput::make('story_person_title'),
                                RichEditor::make('story_body'),
                                SpatieMediaLibraryFileUpload::make('story')->disk('public')->collection('story')->image()->imageEditor(),
                            ]),
                        Tab::make('Mission')
                            ->schema([
                                TextInput::make('mission_tag'),
                                TextInput::make('mission_title'),
                                Textarea::make('mission_body')->rows(3),
                                SpatieMediaLibraryFileUpload::make('mission')->disk('public')->collection('mission')->image()->imageEditor(),
                            ]),
                        Tab::make('Vision')
                            ->schema([
                                TextInput::make('vision_tag'),
                                TextInput::make('vision_title'),
                                Textarea::make('vision_body')->rows(3),
                                SpatieMediaLibraryFileUpload::make('vision')->disk('public')->collection('vision')->image()->imageEditor(),
                            ]),
                        Tab::make('Values')
                            ->schema([
                                TextInput::make('values_years')->label('Years'),
                                TextInput::make('values_heading'),
                                Textarea::make('values_subtitle')->rows(3),
                            ]),
                        Tab::make('Awards')
                            ->schema([
                                TextInput::make('awards_subtitle'),
                                TextInput::make('awards_title'),
                                SpatieMediaLibraryFileUpload::make('awards')->disk('public')->collection('awards')->image()->imageEditor(),
                            ]),
                        Tab::make('SEO')
                            ->schema([
                                SEO::make(),
                            ]),
                    ]),
            ]);
    }
}
