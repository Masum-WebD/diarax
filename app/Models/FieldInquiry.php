<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FieldInquiry extends Model
{
    protected $fillable = [
        'inquiry_group_id',
        'hospital_name',
        'address',
        'upazila',
        'district',
        'division',
        'manager_name',
        'manager_phone',
        'category',
        'brand',
        'origin',
        'model',
        'quantity',
        'purchase_year',
        'purchase_price',
        'new_demand',
        'reagent_purchase_price',
        'price_items',
        'tech_name',
        'tech_phone',
    ];

    protected $casts = [
        'price_items' => 'array',
    ];
}
