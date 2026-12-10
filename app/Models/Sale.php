<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Sale extends Model
{
    protected $fillable = [
        'invoice_no',
        'customer_id',
        'customer_code',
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
        'erp_product_id',
        'product_type',
        'product_code',
        'product_name',
        'serial_no',
        'quantity',
        'unit',
        'brand_name',
        'model_name',
        'origin_name',
        'unit_price',
        'discount',
        'total_amount',
        'sale_date',
        'expiry_date',
        'warranty_start_date',
        'warranty_end_date',
        'warranty',
        'payment_mode',
        'bank_name',
        'branch',
        'paid_amount',
        'due_amount',
        'payment_date',
        'commission_mode',
        'mkt_commission_type',
        'mkt_commission_value',
        'mkt_commission_amount',
        'rffm_commission_type',
        'rffm_commission_value',
        'rffm_commission_amount',
        'rfft_commission_type',
        'rfft_commission_value',
        'rfft_commission_amount',
        'image',
    ];

    protected $casts = [
        'quantity' => 'decimal:2',
        'unit_price' => 'decimal:2',
        'discount' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'paid_amount' => 'decimal:2',
        'due_amount' => 'decimal:2',
        'mkt_commission_value' => 'decimal:2',
        'mkt_commission_amount' => 'decimal:2',
        'rffm_commission_value' => 'decimal:2',
        'rffm_commission_amount' => 'decimal:2',
        'rfft_commission_value' => 'decimal:2',
        'rfft_commission_amount' => 'decimal:2',
        'sale_date' => 'date',
        'expiry_date' => 'date',
        'warranty_start_date' => 'date',
        'warranty_end_date' => 'date',
        'payment_date' => 'date',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function erpProduct(): BelongsTo
    {
        return $this->belongsTo(ErpProduct::class);
    }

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
