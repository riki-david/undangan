<?php

namespace App\Filament\Resources\Orders\Pages;

use App\Filament\Pages\PilihTemplate;
use App\Filament\Resources\Orders\OrderResource;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListOrders extends ListRecords
{
    protected static string $resource = OrderResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // CreateAction::make(),

            Action::make('create')
                ->label('Buat Pesanan')
                ->icon('heroicon-o-plus')
                ->url(PilihTemplate::getUrl()),
        ];
    }
}
