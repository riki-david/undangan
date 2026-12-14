<?php

namespace App\Models;

use App\Enums\OrderStatus;
use App\Models\Concerns\HasPublicUuid;
use App\Observers\OrderObserver;
use Illuminate\Database\Eloquent\Attributes\Guarded;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Guarded([])]
#[ObservedBy(OrderObserver::class)]
class Order extends Model
{
    use HasPublicUuid;

    protected $casts = [
        'data'       => 'array',
        'event_date' => 'date',
        'status'     => OrderStatus::class,
    ];

    public function template(): BelongsTo
    {
        return $this->belongsTo(Template::class);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function guests(): HasMany
    {
        return $this->hasMany(Guest::class);
    }
}
