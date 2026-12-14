<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;
use Filament\Support\Icons\Heroicon;

enum OrderStatus: string implements HasLabel, HasColor, HasIcon
{
    case Draft    = 'draft';
    case Paid     = 'paid';
    case Rendered = 'rendered';
    case Sent     = 'sent';

    public function getLabel(): string
    {
        return match ($this) {
            self::Draft    => 'Draft',
            self::Paid     => 'Dibayar',
            self::Rendered => 'Selesai dirender',
            self::Sent     => 'Terkirim',
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::Draft    => 'gray',
            self::Paid     => 'info',
            self::Rendered => 'warning',
            self::Sent     => 'success',
        };
    }

    public function getIcon(): Heroicon
    {
        return match ($this) {
            self::Draft    => Heroicon::OutlinedPencilSquare,
            self::Paid     => Heroicon::OutlinedBanknotes,
            self::Rendered => Heroicon::OutlinedDocumentCheck,
            self::Sent     => Heroicon::OutlinedPaperAirplane,
        };
    }
}
