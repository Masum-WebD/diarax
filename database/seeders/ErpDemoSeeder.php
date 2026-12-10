<?php

namespace Database\Seeders;

use App\Models\AreaAgent;
use App\Models\Customer;
use App\Models\ErpProduct;
use App\Models\FieldInquiry;
use App\Models\Purchase;
use App\Models\Sale;
use App\Models\Supplier;
use Illuminate\Database\Seeder;

class ErpDemoSeeder extends Seeder
{
    /**
     * Seed initial ERP Trade demo data idempotently.
     */
    public function run(): void
    {
        if (AreaAgent::count() > 0) {
            return;
        }

        $mkt = AreaAgent::create([
            'type' => 'mkt',
            'code' => 'MKT-DHK-001',
            'name' => 'DIARAX Marketing Team',
            'designation' => 'Area MKT (Company)',
            'contact_number' => '+8801711000001',
            'commission_type' => 'percentage',
            'commission_value' => 2.50,
        ]);

        $rffm = AreaAgent::create([
            'type' => 'rffm',
            'code' => 'RFFM-BAR-001',
            'name' => 'Md. Hasanuzzaman',
            'designation' => 'Area RFFM (Manager)',
            'contact_number' => '+8801711000002',
            'commission_type' => 'percentage',
            'commission_value' => 3.00,
        ]);

        $rfft = AreaAgent::create([
            'type' => 'rfft',
            'code' => 'RFFT-BAR-001',
            'name' => 'Md. Rafiqul Islam',
            'designation' => 'Area RFFT (Technologist)',
            'contact_number' => '+8801711000003',
            'commission_type' => 'fixed',
            'commission_value' => 5000.00,
        ]);

        $customer = Customer::create([
            'customer_id' => 'CITY-BAR-BAR-0001',
            'customer_name' => 'City Diagnostic & Hospital',
            'customer_address' => 'Sadar Road, Barishal',
            'contact_person' => 'Dr. Kamrul Hasan',
            'contact_number' => '+8801712000001',
            'area_mkt_id' => $mkt->id,
            'area_mkt_code' => $mkt->code,
            'area_rffm_id' => $rffm->id,
            'area_rffm_code' => $rffm->code,
            'area_rfft_id' => $rfft->id,
            'area_rfft_code' => $rfft->code,
        ]);

        $supplier = Supplier::create([
            'supplier_id' => 'MTS-PTN-DHA-0001',
            'supplier_name' => 'MedTech Solutions Ltd.',
            'supplier_address' => 'Panthapath, Dhaka-1205',
            'contact_person' => 'Mr. Tariq Ahmed',
            'contact_number' => '+8801811000001',
        ]);

        $product1 = ErpProduct::create([
            'product_type' => 'machine',
            'product_code' => 'CELL-M3-001',
            'product_name' => 'CELL MASTER-3',
            'quantity' => 5,
            'unit' => 'Pcs',
            'brand_name' => 'DIARAX',
            'model_name' => 'CM-300',
            'origin_name' => 'South Korea',
            'supplier_id' => $supplier->id,
            'supplier_name' => $supplier->supplier_name,
        ]);

        ErpProduct::create([
            'product_type' => 'machine',
            'product_code' => 'ES-104-001',
            'product_name' => 'ES-104 Electrolyte Analyzer',
            'quantity' => 8,
            'unit' => 'Pcs',
            'brand_name' => 'DIARAX',
            'model_name' => 'ES-104',
            'origin_name' => 'South Korea',
            'supplier_id' => $supplier->id,
            'supplier_name' => $supplier->supplier_name,
        ]);

        Purchase::create([
            'erp_product_id' => $product1->id,
            'product_type' => 'machine',
            'product_code' => $product1->product_code,
            'product_name' => $product1->product_name,
            'quantity' => 5,
            'unit' => 'Pcs',
            'warranty' => '2 Years',
            'brand_name' => 'DIARAX',
            'model_name' => 'CM-300',
            'origin_name' => 'South Korea',
            'supplier_id' => $supplier->id,
            'supplier_name' => $supplier->supplier_name,
            'supplier_bill_no' => 'PUR-2026-001',
            'purchase_price' => 1750000.00,
            'purchase_date' => now()->toDateString(),
            'payment_mode' => 'bank_payment',
            'bank_name' => 'Dutch-Bangla Bank',
            'branch' => 'Panthapath',
            'paid_amount' => 1500000.00,
            'due_amount' => 250000.00,
            'payment_date' => now()->toDateString(),
        ]);

        $totalAmount = 450000.00;
        Sale::create([
            'invoice_no' => 'BT-261105000001',
            'customer_id' => $customer->id,
            'customer_code' => $customer->customer_id,
            'customer_name' => $customer->customer_name,
            'customer_address' => $customer->customer_address,
            'contact_person' => $customer->contact_person,
            'contact_number' => $customer->contact_number,
            'area_mkt_id' => $mkt->id,
            'area_mkt_code' => $mkt->code,
            'area_rffm_id' => $rffm->id,
            'area_rffm_code' => $rffm->code,
            'area_rfft_id' => $rfft->id,
            'area_rfft_code' => $rfft->code,
            'erp_product_id' => $product1->id,
            'product_type' => 'machine',
            'product_code' => $product1->product_code,
            'product_name' => $product1->product_name,
            'serial_no' => 'SN-CM3-2026-001',
            'quantity' => 1,
            'unit' => 'Pcs',
            'brand_name' => 'DIARAX',
            'model_name' => 'CM-300',
            'origin_name' => 'South Korea',
            'unit_price' => 450000.00,
            'discount' => 0.00,
            'total_amount' => $totalAmount,
            'sale_date' => now()->toDateString(),
            'warranty_start_date' => now()->toDateString(),
            'warranty_end_date' => now()->addYears(2)->toDateString(),
            'warranty' => '2 Years',
            'payment_mode' => 'cash',
            'paid_amount' => 400000.00,
            'due_amount' => 50000.00,
            'payment_date' => now()->toDateString(),
            'commission_mode' => 'referral_default',
            'mkt_commission_type' => $mkt->commission_type,
            'mkt_commission_value' => $mkt->commission_value,
            'mkt_commission_amount' => $mkt->calculateForAmount($totalAmount),
            'rffm_commission_type' => $rffm->commission_type,
            'rffm_commission_value' => $rffm->commission_value,
            'rffm_commission_amount' => $rffm->calculateForAmount($totalAmount),
            'rfft_commission_type' => $rfft->commission_type,
            'rfft_commission_value' => $rfft->commission_value,
            'rfft_commission_amount' => $rfft->calculateForAmount($totalAmount),
        ]);

        FieldInquiry::create([
            'hospital_name' => 'Digital Lifecare Clinic & Diagnostic Center',
            'address' => 'Hospital Road, Sadar',
            'upazila' => 'Barishal Sadar',
            'district' => 'Barishal',
            'division' => 'Barishal',
            'manager_name' => 'Md. Alamgir Hossain',
            'manager_phone' => '+8801713000001',
            'category' => 'Hematology Analyzer',
            'brand' => 'DIARAX',
            'origin' => 'South Korea',
            'model' => 'CM-300',
            'quantity' => 1,
            'purchase_year' => '2025',
            'purchase_price' => 420000.00,
            'new_demand' => '5-Part Hematology Analyzer',
            'reagent_purchase_price' => 35000.00,
            'tech_name' => 'Md. Sohag Mia',
            'tech_phone' => '+8801714000001',
        ]);
    }
}
