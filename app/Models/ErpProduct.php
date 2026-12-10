<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ErpProduct extends Model
{
    protected $fillable = [
        'product_type',
        'product_code',
        'product_name',
        'quantity',
        'unit',
        'brand_name',
        'model_name',
        'origin_name',
        'supplier_id',
        'supplier_name',
        'image',
    ];

    protected $casts = [
        'quantity' => 'decimal:2',
    ];

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }
}
