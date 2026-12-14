<?php

namespace App\Observers;

use App\Models\Order;
use App\Models\Template;
use Illuminate\Support\Str;
use LogicException;

class OrderObserver
{
    public function creating(Order $order): void
    {
        $order->code ??= $this->generateCode();

        if (! $order->template_id || ! Template::whereKey($order->template_id)->exists()) {
            throw new LogicException('Template tidak ditemukan.');
        }
    }

    public function saving(Order $order): void
    {
        $order->event_date = data_get($order->data, 'acara.tanggal');
    }

    public function updating(Order $order): void
    {
        if ($order->isDirty('template_id')) {
            throw new LogicException('Template pesanan tidak bisa diganti. Buat pesanan baru.');
        }
    }

    private function generateCode(): string
    {
        do {
            $code = 'ORD-' . strtoupper(Str::random(8));
        } while (Order::where('code', $code)->exists());

        return $code;
    }
}
