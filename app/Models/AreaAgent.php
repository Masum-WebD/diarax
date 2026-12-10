<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AreaAgent extends Model
{
    protected $fillable = [
        'type',
        'code',
        'name',
        'designation',
        'contact_number',
        'commission_type',
        'commission_value',
    ];

    protected $casts = [
        'commission_value' => 'decimal:2',
    ];

    /**
     * Format commission display label.
     */
    public function formattedCommission(): string
    {
        if ($this->commission_type === 'fixed') {
            return number_format((float) $this->commission_value, 2) . ' Taka';
        }

        return rtrim(rtrim(number_format((float) $this->commission_value, 2), '0'), '.') . '%';
    }

    /**
     * Calculate commission amount for a given sale total.
     */
    public function calculateForAmount(float $totalAmount): float
    {
        if ($this->commission_type === 'fixed') {
            return (float) $this->commission_value;
        }

        return round(($totalAmount * (float) $this->commission_value) / 100, 2);
    }
}
