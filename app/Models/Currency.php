<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Currency extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'name',
        'symbol',
        'exchange_rate',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'exchange_rate' => 'float',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Convert an amount in IDR (base currency) to this currency.
     */
    public function convertFromIdr(float $amountInIdr): float
    {
        if ($this->exchange_rate <= 0) {
            return $amountInIdr;
        }

        return round($amountInIdr / $this->exchange_rate, 2);
    }

    /**
     * Format a nominal amount with symbol and appropriate decimals.
     */
    public function format(float $amount): string
    {
        if ($this->code === 'IDR') {
            return $this->symbol . ' ' . number_format($amount, 0, ',', '.');
        }

        return $this->symbol . ' ' . number_format($amount, 2, '.', ',');
    }
}
