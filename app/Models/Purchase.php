<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Purchase extends Model
{
    protected $fillable = [
        'erp_product_id',
        'product_type',
        'product_code',
        'product_name',
        'quantity',
        'unit',
        'expiry_date',
        'warranty',
        'brand_name',
        'model_name',
        'origin_name',
        'supplier_id',
        'supplier_name',
        'supplier_bill_no',
        'purchase_price',
        'purchase_date',
        'payment_mode',
        'bank_name',
        'branch',
        'paid_amount',
        'due_amount',
        'payment_date',
        'image',
    ];

    protected $casts = [
        'quantity' => 'decimal:2',
        'purchase_price' => 'decimal:2',
        'paid_amount' => 'decimal:2',
        'due_amount' => 'decimal:2',
        'expiry_date' => 'date',
        'purchase_date' => 'date',
        'payment_date' => 'date',
    ];

    public function erpProduct(): BelongsTo
    {
        return $this->belongsTo(ErpProduct::class);
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }
}
