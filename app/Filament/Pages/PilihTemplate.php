<?php

namespace App\Filament\Pages;

use App\Filament\Resources\Orders\OrderResource;
use App\Models\Template;
use App\Support\TemplateSummary;
use Filament\Pages\Page;
use Filament\Schemas\Components\EmbeddedTable;
use Filament\Schemas\Schema;
use Filament\Support\Enums\FontWeight;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\Layout\Stack;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class PilihTemplate extends Page implements HasTable
{
    use InteractsWithTable;

    protected static ?string $title = 'Pilih Template Undangan';

    protected static ?string $slug = 'pilih-template';

    protected static bool $shouldRegisterNavigation = false;

    public static function canAccess(): bool
    {
        return OrderResource::canCreate();
    }

    public function getSubheading(): ?string
    {
        return 'Pilih satu template untuk memulai pesanan. Data pemesan, undangan, dan tamu diisi setelahnya.';
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(Template::query()->where('is_active', true))
            ->defaultSort('name')
            ->paginated([12, 24])
            ->defaultPaginationPageOption(12)
            ->searchPlaceholder('Cari nama template...')
            ->emptyStateHeading('Template tidak ditemukan')
            ->emptyStateDescription('Ubah kata kunci pencarian atau reset filter.')
            ->contentGrid(['default' => 1, 'sm' => 2, 'lg' => 3, 'xl' => 4])
            ->recordUrl(fn(Template $record): string => OrderResource::getUrl('create', [
                'template' => $record->getKey(),
            ]))
            ->columns([
                Stack::make([
                    ImageColumn::make('thumbnail')
                        ->disk('public')
                        ->imageHeight('14rem')
                        ->imageWidth('100%')
                        ->extraImgAttributes(['class' => 'rounded-lg object-cover']),

                    TextColumn::make('name')
                        ->searchable()
                        ->weight(FontWeight::SemiBold),

                    TextColumn::make('code')
                        ->badge()
                        ->color('gray'),

                    TextColumn::make('ringkasan')
                        ->state(fn(Template $record): string => TemplateSummary::text($record))
                        ->color('gray'),
                ])->space(2),
            ])
            ->filters([
                Filter::make('baru')
                    ->label('Baru (30 hari terakhir)')
                    ->query(fn(Builder $query): Builder => $query->where('created_at', '>=', now()->subDays(30))),
            ]);
    }

    public function content(Schema $schema): Schema
    {
        return $schema->components([
            EmbeddedTable::make(),
        ]);
    }
}
