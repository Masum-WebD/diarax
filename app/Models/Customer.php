<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Customer extends Model
{
    protected $fillable = [
        'customer_id',
        'customer_name',
        'customer_address',
        'contact_person',
        'contact_number',
        'area_mkt_id',
        'area_mkt_code',
        'area_rffm_id',
        'area_rffm_code',
        'area_rfft_id',
        'area_rfft_code',
    ];

    public function areaMkt(): BelongsTo
    {
        return $this->belongsTo(AreaAgent::class, 'area_mkt_id');
    }

    public function areaRffm(): BelongsTo
    {
        return $this->belongsTo(AreaAgent::class, 'area_rffm_id');
    }

    public function areaRfft(): BelongsTo
    {
        return $this->belongsTo(AreaAgent::class, 'area_rfft_id');
    }
}
