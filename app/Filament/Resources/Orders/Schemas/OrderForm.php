<?php

namespace App\Filament\Resources\Orders\Schemas;

use App\Enums\OrderStatus;
use App\Models\Template;
use App\Support\TemplateSummary;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Field;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\TimePicker;
use Filament\Forms\Components\Toggle;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Fieldset;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Components\Text;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Support\Enums\FontWeight;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;

class OrderForm
{
    private static array $templates = [];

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

    public static function defaultsFor(Template $template): array
    {
        $data = [];

        foreach ($template->form_schema['sections'] ?? [] as $section) {
            foreach ($section['fields'] ?? [] as $field) {
                if (($field['derived'] ?? false) || ! array_key_exists('default', $field) || $field['default'] === null) {
                    continue;
                }

                Arr::set($data, $field['key'], $field['default']);
            }
        }

        return $data;
    }

    private static function resolveTemplate(Get $get, ?Model $record = null): ?Template
    {
        if ($record?->relationLoaded('template') || $record?->template_id) {
            return $record->template;
        }

        $id = $get('template_id');

        if (! $id) {
            return null;
        }

        return self::$templates[$id] ??= Template::query()->find($id);
    }

    private static function pesananTab(): Tab
    {
        return Tab::make('Pesanan')
            ->icon('heroicon-o-clipboard-document-list')
            ->schema([
                Section::make('Data Pesanan')
                    ->columns(['default' => 1, 'md' => 2])
                    ->columnSpanFull()
                    ->visibleOn('edit')
                    ->schema([
                        TextInput::make('code')
                            ->label('Kode Pesanan')
                            ->disabled()
                            ->dehydrated(false),

                        Select::make('status')
                            ->label('Status')
                            ->required()
                            ->options(OrderStatus::class)
                            ->default(OrderStatus::Draft),
                    ]),

                self::templateSection(),

                Fieldset::make('Data Pemesan')
                    ->relationship('customer')
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('name')
                            ->label('Nama')
                            ->required()
                            ->maxLength(255),

                        TextInput::make('phone')
                            ->label('No. WhatsApp')
                            ->tel()
                            ->maxLength(20),

                        TextInput::make('email')
                            ->label('Email')
                            ->email()
                            ->maxLength(255),

                        Textarea::make('address')
                            ->label('Alamat')
                            ->rows(2)
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    private static function templateSection(): Section
    {
        return Section::make('Template')
            ->description('Template tidak bisa diganti setelah pesanan dibuat.')
            ->columnSpanFull()
            ->schema([
                Hidden::make('template_id')
                    ->required()
                    ->exists(Template::class, 'id', fn($rule) => $rule->where('is_active', true))
                    ->dehydrated(fn(string $operation): bool => $operation === 'create'),

                Grid::make(['default' => 1, 'md' => 3])
                    ->schema([
                        ImageEntry::make('template_thumbnail')
                            ->hiddenLabel()
                            ->disk('public')
                            ->imageHeight('20rem')
                            ->extraImgAttributes(['class' => 'rounded-lg object-cover'])
                            ->state(fn(Get $get, ?Model $record): ?string => self::resolveTemplate($get, $record)?->thumbnail),

                        Group::make([
                            TextEntry::make('template_name')
                                ->label('Nama Template')
                                ->weight(FontWeight::Bold)
                                ->state(fn(Get $get, ?Model $record): ?string => self::resolveTemplate($get, $record)?->name),

                            TextEntry::make('template_code_info')
                                ->label('Kode')
                                ->badge()
                                ->color('gray')
                                ->state(fn(Get $get, ?Model $record): ?string => self::resolveTemplate($get, $record)?->code),

                            TextEntry::make('template_summary')
                                ->label('Isi Formulir')
                                ->state(function (Get $get, ?Model $record): ?string {
                                    $template = self::resolveTemplate($get, $record);

                                    return $template ? TemplateSummary::text($template) : null;
                                }),

                            TextEntry::make('template_sections')
                                ->label('Bagian Formulir')
                                ->badge()
                                ->state(function (Get $get, ?Model $record): array {
                                    $template = self::resolveTemplate($get, $record);

                                    return $template ? TemplateSummary::sections($template) : [];
                                }),
                        ])->columnSpan(['md' => 2]),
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
                    ->schema(fn(Get $get, ?Model $record): array => [
                        Group::make(self::sectionsFor(self::resolveTemplate($get, $record)))
                            ->statePath('data')
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    private static function tamuTab(): Tab
    {
        return Tab::make('Tamu')
            ->icon('heroicon-o-users')
            ->schema([
                Repeater::make('guests')
                    ->hiddenLabel()
                    ->relationship()
                    ->columns(2)
                    ->defaultItems(0)
                    ->collapsible()
                    ->itemLabel(fn(array $state): ?string => $state['name'] ?? null)
                    ->addActionLabel('Tambah tamu')
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('name')
                            ->label('Nama tamu')
                            ->required()
                            ->maxLength(35),

                        TextInput::make('phone')
                            ->label('No. WhatsApp')
                            ->tel()
                            ->maxLength(20),
                    ]),
            ]);
    }

    private static function sectionsFor(?Template $template): array
    {
        if (! $template) {
            return [
                Text::make('Template belum dipilih.'),
            ];
        }

        return collect($template->form_schema['sections'] ?? [])
            ->map(fn(array $section) => Fieldset::make($section['label'] ?? $section['key'])
                ->columns(2)
                ->columnSpanFull()
                ->schema(self::fieldsFor($section['fields'] ?? [])))
            ->all();
    }

    private static function fieldsFor(array $fields): array
    {
        return collect($fields)
            ->reject(fn(array $field) => $field['derived'] ?? false)
            ->map(fn(array $field) => self::makeField($field))
            ->values()
            ->all();
    }

    private static function makeField(array $field): Field
    {
        $key = $field['key'];

        $component = match ($field['type'] ?? 'text') {
            'textarea' => Textarea::make($key)->rows(3)->columnSpanFull(),
            'select'   => Select::make($key)
                ->native(false)
                ->options(collect($field['options'] ?? [])->pluck('label', 'value')->all()),
            'date'     => DatePicker::make($key),
            'time'     => TimePicker::make($key)->seconds(false)->format('H:i'),
            'boolean'  => Toggle::make($key)->inline(false),
            'number'   => TextInput::make($key)->numeric(),
            default    => TextInput::make($key),
        };

        $component
            ->label($field['label'] ?? $key)
            ->required($field['required'] ?? false)
            ->default($field['default'] ?? null);

        if (! empty($field['hint'])) {
            $component->helperText($field['hint']);
        }

        if ($component instanceof TextInput || $component instanceof Textarea) {
            if (isset($field['min_length'])) {
                $component->minLength($field['min_length']);
            }

            if (isset($field['max_length'])) {
                $component->maxLength($field['max_length']);
            }
        }

        return $component;
    }
}
