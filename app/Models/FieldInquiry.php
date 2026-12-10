<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FieldInquiry extends Model
{
    protected $fillable = [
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
        'tech_name',
        'tech_phone',
    ];
}
