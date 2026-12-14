<?php

namespace App\Filament\Resources\Templates\Schemas;

use Filament\Forms\Components\CodeEditor;
use Filament\Forms\Components\CodeEditor\Enums\Language;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Illuminate\Validation\Rules\Unique;

class TemplateForm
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
                                TextInput::make('code')
                                    ->label('Kode')
                                    ->required()
                                    ->maxLength(50)
                                    ->disabledOn('edit'),

                                TextInput::make('name')
                                    ->label('Nama')
                                    ->required()
                                    ->maxLength(255),

                                Toggle::make('is_active')
                                    ->label('Aktif')
                                    ->default(true)
                                    ->inline(false),
                            ]),

                        Tab::make('Form Input')
                            ->icon('heroicon-o-queue-list')
                            ->schema([
                                self::jsonEditor('form_schema', 'Form Input', required: true)
                                    ->helperText('Definisi isian yang diminta dari pemesan (JSON).'),
                            ]),

                        Tab::make('Pengaturan')
                            ->icon('heroicon-o-cog-6-tooth')
                            ->schema([
                                self::jsonEditor('config', 'Pengaturan', required: false)
                                    ->helperText('Format bebas (JSON). Kosongkan jika tidak dipakai.'),
                            ]),
                    ]),
            ]);
    }

    private static function jsonEditor(string $name, string $label, bool $required): CodeEditor
    {
        return CodeEditor::make($name)
            ->label($label)
            ->language(Language::Json)
            ->required($required)
            ->json()
            ->columnSpanFull()
            ->formatStateUsing(fn($state) => is_array($state)
                ? json_encode($state, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)
                : $state)
            ->dehydrateStateUsing(fn($state) => filled($state) && is_string($state)
                ? json_decode($state, true)
                : null);
    }
}
