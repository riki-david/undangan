<?php

namespace App\Filament\Tables;

use App\Models\Template;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\Layout\Stack;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class TemplatesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->query(Template::query()->where('is_active', true))
            ->defaultSort('name')
            ->paginated([12, 24])
            ->defaultPaginationPageOption(12)
            ->contentGrid(['default' => 2, 'md' => 3, 'xl' => 4])
            ->columns([
                Stack::make([
                    ImageColumn::make('thumbnail')
                        ->disk('public')
                        ->imageHeight('12rem')
                        ->imageWidth('100%'),

                    TextColumn::make('name')
                        ->searchable()
                        ->weight('medium'),
                ])->space(2),
            ]);
    }
}
