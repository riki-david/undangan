<?php

namespace App\Models;

use App\Models\Concerns\HasPublicUuid;
use Illuminate\Database\Eloquent\Attributes\Guarded;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Guarded([])]
class Customer extends Model
{
    use HasPublicUuid;

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }
}
