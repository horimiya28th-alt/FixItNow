<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Service extends Model
{
    protected $fillable = ['provider_id', 'category_id', 'title', 'description', 'base_price', 'is_active'];

    protected $casts = ['base_price' => 'decimal:2', 'is_active' => 'boolean'];

    public function provider(): BelongsTo
    {
        return $this->belongsTo(ProviderProfile::class, 'provider_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(ServiceCategory::class, 'category_id');
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    /**
     * Services that visitors may see: active listing, verified provider
     * with an active account, and an active category.
     */
    public function scopeListed(Builder $query): Builder
    {
        return $query->where('is_active', true)
            ->whereHas('provider', fn ($p) => $p->where('verification_status', ProviderProfile::VERIFIED)
                ->whereHas('user', fn ($u) => $u->where('is_active', true)))
            ->whereHas('category', fn ($c) => $c->where('is_active', true));
    }
}
