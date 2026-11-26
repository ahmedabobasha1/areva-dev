<?php

namespace App\Filament\Resources\JobApplications\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Storage;

class JobApplicationInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Application')
                    ->columns(2)
                    ->schema([
                        TextEntry::make('name'),
                        TextEntry::make('email')
                            ->copyable()
                            ->url(fn ($record): string => 'mailto:'.$record->email),
                        TextEntry::make('phone')
                            ->placeholder('—'),
                        TextEntry::make('jobOpening.title')
                            ->label('Job opening')
                            ->placeholder('—'),
                        TextEntry::make('position')
                            ->placeholder('—'),
                        TextEntry::make('cv_path')
                            ->label('CV')
                            ->placeholder('—')
                            ->formatStateUsing(fn (?string $state): ?string => $state ? basename($state) : null)
                            ->url(
                                fn ($record): ?string => $record->cv_path ? Storage::disk('public')->url($record->cv_path) : null,
                                shouldOpenInNewTab: true,
                            )
                            ->icon('heroicon-o-arrow-down-tray'),
                        TextEntry::make('message')
                            ->placeholder('—')
                            ->columnSpanFull(),
                        TextEntry::make('created_at')
                            ->dateTime(),
                    ]),
            ]);
    }
}
