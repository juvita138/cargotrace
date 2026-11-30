<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Shipment extends Model
{
    use HasFactory;

    public const STATUS_CREATED = 'CREATED';
    public const STATUS_BOOKED = 'BOOKED';
    public const STATUS_PICKED_UP = 'PICKED_UP';
    public const STATUS_IN_TRANSIT = 'IN_TRANSIT';
    public const STATUS_DELIVERED = 'DELIVERED';
    public const STATUS_CANCELLED = 'CANCELLED';

    public const DELAY_ON_TIME = 'ON_TIME';
    public const DELAY_DELAYED = 'DELAYED';

    public const PAYMENT_UNPAID = 'UNPAID';
    public const PAYMENT_PAID = 'PAID';

    protected $fillable = [
        'shipment_number',
        'reference_number',
        'user_id',
        'carrier_id',
        'origin_id',
        'destination_id',
        'cargo_type',
        'weight_kg',
        'volume_cbm',
        'total_cost',
        'currency_code',
        'exchange_rate',
        'paid_amount',
        'payment_status',
        'payment_method',
        'paid_at',
        'expected_departure',
        'actual_departure',
        'expected_arrival',
        'estimated_arrival',
        'actual_arrival',
        'current_status',
        'delay_status',
        'delay_hours',
        'delay_severity',
        'delay_reason',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'expected_departure' => 'datetime',
            'actual_departure' => 'datetime',
            'expected_arrival' => 'datetime',
            'estimated_arrival' => 'datetime',
            'actual_arrival' => 'datetime',
            'paid_at' => 'datetime',
            'weight_kg' => 'float',
            'volume_cbm' => 'float',
            'total_cost' => 'float',
            'exchange_rate' => 'float',
            'paid_amount' => 'float',
            'delay_hours' => 'integer',
        ];
    }

    public function isPaid(): bool
    {
        return $this->payment_status === self::PAYMENT_PAID;
    }

    public function currency()
    {
        return $this->belongsTo(Currency::class, 'currency_code', 'code');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function customer()
    {
        return $this->user();
    }

    public function carrier()
    {
        return $this->belongsTo(Carrier::class);
    }

    public function origin()
    {
        return $this->belongsTo(Location::class, 'origin_id');
    }

    public function destination()
    {
        return $this->belongsTo(Location::class, 'destination_id');
    }

    public function items()
    {
        return $this->hasMany(ShipmentItem::class);
    }

    public function trackingEvents()
    {
        return $this->hasMany(TrackingEvent::class)->orderBy('event_time', 'asc');
    }

    public function latestEvent()
    {
        return $this->hasOne(TrackingEvent::class)->latestOfMany('event_time');
    }

    public function exceptions()
    {
        return $this->hasMany(ShipmentException::class)->orderBy('detected_at', 'desc');
    }

    public function openExceptions()
    {
        return $this->hasMany(ShipmentException::class)->whereIn('status', ['OPEN', 'INVESTIGATING']);
    }

    /**
     * Scope query to apply search and filters
     */
    public function scopeFilter($query, array $filters)
    {
        $query->when($filters['search'] ?? null, function ($q, $search) {
            $q->where(function ($sub) use ($search) {
                $sub->where('shipment_number', 'like', "%{$search}%")
                    ->orWhere('reference_number', 'like', "%{$search}%")
                    ->orWhere('cargo_type', 'like', "%{$search}%");
            });
        });

        $query->when($filters['status'] ?? null, function ($q, $status) {
            $q->where('current_status', $status);
        });

        $query->when($filters['carrier_id'] ?? null, function ($q, $carrierId) {
            $q->where('carrier_id', $carrierId);
        });

        $query->when($filters['origin_id'] ?? null, function ($q, $originId) {
            $q->where('origin_id', $originId);
        });

        $query->when($filters['destination_id'] ?? null, function ($q, $destinationId) {
            $q->where('destination_id', $destinationId);
        });

        $query->when($filters['delay_status'] ?? null, function ($q, $delayStatus) {
            $q->where('delay_status', $delayStatus);
        });

        $query->when($filters['customer_id'] ?? null, function ($q, $customerId) {
            $q->where('user_id', $customerId);
        });

        $query->when($filters['date_from'] ?? null, function ($q, $dateFrom) {
            $q->whereDate('expected_departure', '>=', $dateFrom);
        });

        $query->when($filters['date_to'] ?? null, function ($q, $dateTo) {
            $q->whereDate('expected_arrival', '<=', $dateTo);
        });

        return $query;
    }
}

