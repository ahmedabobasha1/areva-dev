<?php

namespace App\Filament\Pages;

use App\Models\HomePage;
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

class ManageHomePage extends SingletonPage
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedHome;

    protected static ?string $navigationLabel = 'Home Page';

    protected static string|UnitEnum|null $navigationGroup = 'Pages';

    protected static ?int $navigationSort = 1;

    protected static ?string $title = 'Home Page';

    protected static function modelClass(): string
    {
        return HomePage::class;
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
                        Tab::make('Hero')
                            ->schema([
                                TextInput::make('hero_headline'),
                                TextInput::make('hero_subtext'),
                                Textarea::make('hero_body')->rows(3),
                                SpatieMediaLibraryFileUpload::make('hero')->disk('public')->collection('hero')->image()->imageEditor(),
                            ]),
                        Tab::make('Marquee')
                            ->schema([
                                TextInput::make('marquee_text'),
                            ]),
                        Tab::make('Story')
                            ->schema([
                                TextInput::make('story_label'),
                                TextInput::make('story_title'),
                                TextInput::make('story_person_name'),
                                TextInput::make('story_person_title'),
                                RichEditor::make('story_body'),
                                TextInput::make('story_button_label'),
                                SpatieMediaLibraryFileUpload::make('story')->disk('public')->collection('story')->image()->imageEditor(),
                            ]),
                        Tab::make('Values')
                            ->schema([
                                TextInput::make('values_years')->label('Years'),
                                TextInput::make('values_heading'),
                                Textarea::make('values_subtitle')->rows(3),
                            ]),
                        Tab::make('Featured')
                            ->schema([
                                TextInput::make('featured_subtitle'),
                                TextInput::make('featured_title'),
                            ]),
                        Tab::make('Awards')
                            ->schema([
                                TextInput::make('awards_subtitle'),
                                TextInput::make('awards_title'),
                                SpatieMediaLibraryFileUpload::make('awards')->disk('public')->collection('awards')->image()->imageEditor(),
                            ]),
                        Tab::make('Video')
                            ->schema([
                                TextInput::make('video_title'),
                                TextInput::make('video_url')->url()->label('Video URL'),
                                SpatieMediaLibraryFileUpload::make('video')->disk('public')->collection('video')->image()->imageEditor(),
                            ]),
                        Tab::make('Insights')
                            ->schema([
                                TextInput::make('insights_label'),
                                TextInput::make('insights_title'),
                            ]),
                        Tab::make('Consult')
                            ->schema([
                                TextInput::make('consult_eyebrow'),
                                TextInput::make('consult_label'),
                                TextInput::make('consult_title'),
                                Textarea::make('consult_body')->rows(3),
                            ]),
                        Tab::make('SEO')
                            ->schema([
                                SEO::make(),
                            ]),
                    ]),
            ]);
    }
}
