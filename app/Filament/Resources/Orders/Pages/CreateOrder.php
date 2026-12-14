<?php

namespace App\Filament\Resources\Orders\Pages;

use App\Filament\Pages\PilihTemplate;
use App\Filament\Resources\Orders\OrderResource;
use App\Filament\Resources\Orders\Schemas\OrderForm;
use App\Models\Template;
use Filament\Resources\Pages\CreateRecord;

class CreateOrder extends CreateRecord
{
    protected static string $resource = OrderResource::class;

    public function mount(): void
    {
        $template = Template::query()
            ->where('is_active', true)
            ->find(request()->integer('template'));

        if (! $template) {
            $this->redirect(PilihTemplate::getUrl());

            return;
        }

        parent::mount();

        $this->form->fill([
            'template_id' => $template->getKey(),
            'data'        => OrderForm::defaultsFor($template),
        ]);
    }
}
