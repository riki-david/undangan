<?php

namespace App\Filament\Resources\Templates\Schemas;

use Filament\Infolists\Components\CodeEntry;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Phiki\Grammar\Grammar;

class TemplateInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Tabs::make('Template')
                    ->columnSpanFull()
                    ->persistTabInQueryString()
                    ->tabs([
                        Tab::make('Informasi')
                            ->icon('heroicon-o-information-circle')
                            ->columns(2)
                            ->schema([
                                TextEntry::make('code')
                                    ->label('Kode')
                                    ->badge(),

                                TextEntry::make('name')
                                    ->label('Nama'),

                                IconEntry::make('is_active')
                                    ->label('Aktif')
                                    ->boolean(),

                                TextEntry::make('created_at')
                                    ->label('Dibuat Pada')
                                    ->dateTime()
                                    ->placeholder('-'),

                                TextEntry::make('updated_at')
                                    ->label('Diperbarui Pada')
                                    ->dateTime()
                                    ->placeholder('-'),
                            ]),

                        Tab::make('Form Input')
                            ->icon('heroicon-o-queue-list')
                            ->schema([
                                self::jsonEntry('form_schema'),
                            ]),

                        Tab::make('Pengaturan')
                            ->icon('heroicon-o-cog-6-tooth')
                            ->schema([
                                self::jsonEntry('config')
                                    ->placeholder('Tidak ada pengaturan'),
                            ]),
                    ]),
            ]);
    }

    private static function jsonEntry(string $name): CodeEntry
    {
        return CodeEntry::make($name)
            ->hiddenLabel()
            ->grammar(Grammar::Json)
            ->jsonFlags(JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)
            ->copyable()
            ->columnSpanFull();
    }
}
