<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Booking extends Model
{
    public const PENDING = 'pending';
    public const ACCEPTED = 'accepted';
    public const CONFIRMED = 'confirmed';
    public const COMPLETED = 'completed';
    public const DECLINED = 'declined';
    public const CANCELLED = 'cancelled';
    public const EXPIRED = 'expired';

    public const STATUSES = [
        self::PENDING, self::ACCEPTED, self::CONFIRMED, self::COMPLETED,
        self::DECLINED, self::CANCELLED, self::EXPIRED,
    ];

    /** Every job blocks this many hours of the provider's schedule. */
    public const SLOT_HOURS = 2;

    /** Allowed status changes (anything else is refused). */
    public const TRANSITIONS = [
        self::PENDING => [self::ACCEPTED, self::DECLINED, self::CANCELLED, self::EXPIRED],
        self::ACCEPTED => [self::CONFIRMED, self::COMPLETED, self::CANCELLED],
        self::CONFIRMED => [self::COMPLETED, self::CANCELLED],
    ];

    protected $fillable = [
        'customer_id', 'service_id', 'scheduled_at', 'address', 'description',
        'status', 'total_amount',
    ];

    protected $casts = [
        'scheduled_at' => 'datetime',
        'total_amount' => 'decimal:2',
        'responded_at' => 'datetime',
        'completed_at' => 'datetime',
        'cancelled_at' => 'datetime',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function canMoveTo(string $status): bool
    {
        return in_array($status, self::TRANSITIONS[$this->status] ?? [], true);
    }

    public function label(): string
    {
        return ucfirst($this->status);
    }

    public function badgeClass(): string
    {
        return match ($this->status) {
            self::PENDING => 'text-bg-warning',
            self::ACCEPTED, self::CONFIRMED => 'text-bg-primary',
            self::COMPLETED => 'text-bg-success',
            default => 'text-bg-secondary',
        };
    }
}
