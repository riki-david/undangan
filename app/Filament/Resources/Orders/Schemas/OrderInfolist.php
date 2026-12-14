<?php

namespace App\Filament\Resources\Orders\Schemas;

use App\Models\Template;
use App\Support\TemplateSummary;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Fieldset;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Components\Text;
use Filament\Schemas\Schema;
use Filament\Support\Enums\FontWeight;
use Illuminate\Database\Eloquent\Model;

class OrderInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Tabs::make('order-tabs')
                    ->columnSpanFull()
                    ->persistTabInQueryString()
                    ->tabs([
                        self::pesananTab(),
                        self::undanganTab(),
                        self::tamuTab(),
                    ]),
            ]);
    }

    private static function pesananTab(): Tab
    {
        return Tab::make('Pesanan')
            ->icon('heroicon-o-clipboard-document-list')
            ->schema([
                Section::make('Data Pesanan')
                    ->columns(['default' => 1, 'md' => 3])
                    ->columnSpanFull()
                    ->schema([
                        TextEntry::make('code')
                            ->label('Kode Pesanan')
                            ->copyable(),

                        TextEntry::make('status')
                            ->label('Status')
                            ->badge(),

                        TextEntry::make('created_at')
                            ->label('Dibuat')
                            ->dateTime('d M Y H:i'),
                    ]),

                Section::make('Template')
                    ->columnSpanFull()
                    ->schema([
                        Grid::make(['default' => 1, 'md' => 3])
                            ->schema([
                                ImageEntry::make('template.thumbnail')
                                    ->hiddenLabel()
                                    ->disk('public')
                                    ->imageHeight('20rem')
                                    ->extraImgAttributes(['class' => 'rounded-lg object-cover']),

                                Group::make([
                                    TextEntry::make('template.name')
                                        ->label('Nama Template')
                                        ->weight(FontWeight::Bold),

                                    TextEntry::make('template.code')
                                        ->label('Kode')
                                        ->badge()
                                        ->color('gray'),

                                    TextEntry::make('template_summary')
                                        ->label('Isi Formulir')
                                        ->state(fn(Model $record): ?string => $record->template
                                            ? TemplateSummary::text($record->template)
                                            : null),

                                    TextEntry::make('template_sections')
                                        ->label('Bagian Formulir')
                                        ->badge()
                                        ->state(fn(Model $record): array => $record->template
                                            ? TemplateSummary::sections($record->template)
                                            : []),
                                ])->columnSpan(['md' => 2]),
                            ]),
                    ]),

                Section::make('Data Pemesan')
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([
                        TextEntry::make('customer.name')
                            ->label('Nama')
                            ->placeholder('-'),

                        TextEntry::make('customer.phone')
                            ->label('No. WhatsApp')
                            ->placeholder('-'),

                        TextEntry::make('customer.email')
                            ->label('Email')
                            ->placeholder('-'),

                        TextEntry::make('customer.address')
                            ->label('Alamat')
                            ->placeholder('-')
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    private static function undanganTab(): Tab
    {
        return Tab::make('Data Undangan')
            ->icon('heroicon-o-queue-list')
            ->schema([
                Group::make()
                    ->columnSpanFull()
                    ->schema(fn(Model $record): array => self::sectionsFor($record->template)),
            ]);
    }

    private static function tamuTab(): Tab
    {
        return Tab::make('Tamu')
            ->icon('heroicon-o-users')
            ->schema([
                RepeatableEntry::make('guests')
                    ->hiddenLabel()
                    ->columns(2)
                    ->columnSpanFull()
                    ->placeholder('Belum ada tamu.')
                    ->schema([
                        TextEntry::make('name')
                            ->label('Nama tamu'),

                        TextEntry::make('phone')
                            ->label('No. WhatsApp')
                            ->placeholder('-'),
                    ]),
            ]);
    }

    private static function sectionsFor(?Template $template): array
    {
        if (! $template) {
            return [
                Text::make('Template tidak ditemukan.'),
            ];
        }

        return collect($template->form_schema['sections'] ?? [])
            ->map(fn(array $section) => Fieldset::make($section['label'] ?? $section['key'])
                ->columns(2)
                ->columnSpanFull()
                ->schema(self::entriesFor($section['fields'] ?? [])))
            ->all();
    }

    private static function entriesFor(array $fields): array
    {
        return collect($fields)
            ->reject(fn(array $field) => $field['derived'] ?? false)
            ->map(fn(array $field) => self::makeEntry($field))
            ->values()
            ->all();
    }

    private static function makeEntry(array $field): TextEntry|IconEntry
    {
        $name = 'data.' . $field['key'];
        $label = $field['label'] ?? $field['key'];

        if (($field['type'] ?? 'text') === 'boolean') {
            return IconEntry::make($name)
                ->label($label)
                ->boolean();
        }

        $entry = TextEntry::make($name)
            ->label($label)
            ->placeholder('-');

        return match ($field['type'] ?? 'text') {
            'textarea' => $entry->columnSpanFull(),
            'date'     => $entry->date('d M Y'),
            'select'   => $entry->formatStateUsing(function (mixed $state) use ($field): mixed {
                $options = collect($field['options'] ?? [])->pluck('label', 'value');

                return $options->get($state, $state);
            }),
            default    => $entry,
        };
    }
}
