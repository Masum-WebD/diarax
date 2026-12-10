<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('area_agents', function (Blueprint $table) {
            $table->id();
            $table->enum('type', ['rffm', 'rfft', 'mkt'])->index();
            $table->string('code')->unique();
            $table->string('name');
            $table->string('designation')->nullable();
            $table->string('contact_number')->nullable();
            $table->enum('commission_type', ['percentage', 'fixed'])->default('percentage');
            $table->decimal('commission_value', 12, 2)->default(0);
            $table->timestamps();
        });

        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->string('customer_id')->unique();
            $table->string('customer_name');
            $table->text('customer_address')->nullable();
            $table->string('contact_person')->nullable();
            $table->string('contact_number')->nullable();
            $table->foreignId('area_mkt_id')->nullable()->constrained('area_agents')->nullOnDelete();
            $table->string('area_mkt_code')->nullable();
            $table->foreignId('area_rffm_id')->nullable()->constrained('area_agents')->nullOnDelete();
            $table->string('area_rffm_code')->nullable();
            $table->foreignId('area_rfft_id')->nullable()->constrained('area_agents')->nullOnDelete();
            $table->string('area_rfft_code')->nullable();
            $table->timestamps();
        });

        Schema::create('suppliers', function (Blueprint $table) {
            $table->id();
            $table->string('supplier_id')->unique();
            $table->string('supplier_name');
            $table->text('supplier_address')->nullable();
            $table->string('contact_person')->nullable();
            $table->string('contact_number')->nullable();
            $table->timestamps();
        });

        Schema::create('erp_products', function (Blueprint $table) {
            $table->id();
            $table->string('product_type')->default('BRAND NEW');
            $table->string('product_code')->unique();
            $table->string('product_name');
            $table->decimal('quantity', 12, 2)->default(1);
            $table->string('unit')->default('UNIT');
            $table->string('brand_name')->nullable();
            $table->string('model_name')->nullable();
            $table->string('origin_name')->nullable();
            $table->foreignId('supplier_id')->nullable()->constrained('suppliers')->nullOnDelete();
            $table->string('supplier_name')->nullable();
            $table->string('image')->nullable();
            $table->timestamps();
        });

        Schema::create('purchases', function (Blueprint $table) {
            $table->id();
            $table->foreignId('erp_product_id')->nullable()->constrained('erp_products')->nullOnDelete();
            $table->string('product_type')->default('BRAND NEW');
            $table->string('product_code')->nullable()->index();
            $table->string('product_name');
            $table->decimal('quantity', 12, 2)->default(1);
            $table->string('unit')->default('UNIT');
            $table->date('expiry_date')->nullable();
            $table->string('warranty')->nullable();
            $table->string('brand_name')->nullable();
            $table->string('model_name')->nullable();
            $table->string('origin_name')->nullable();
            $table->foreignId('supplier_id')->nullable()->constrained('suppliers')->nullOnDelete();
            $table->string('supplier_name')->nullable();
            $table->string('supplier_bill_no')->nullable()->index();
            $table->decimal('purchase_price', 14, 2)->default(0);
            $table->date('purchase_date')->nullable();
            $table->string('payment_mode')->default('CASH');
            $table->string('bank_name')->nullable();
            $table->string('branch')->nullable();
            $table->decimal('paid_amount', 14, 2)->default(0);
            $table->decimal('due_amount', 14, 2)->default(0);
            $table->date('payment_date')->nullable();
            $table->string('image')->nullable();
            $table->timestamps();
        });

        Schema::create('sales', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_no')->unique();
            $table->foreignId('customer_id')->nullable()->constrained('customers')->nullOnDelete();
            $table->string('customer_code')->nullable()->index();
            $table->string('customer_name');
            $table->text('customer_address')->nullable();
            $table->string('contact_person')->nullable();
            $table->string('contact_number')->nullable();

            $table->foreignId('area_mkt_id')->nullable()->constrained('area_agents')->nullOnDelete();
            $table->string('area_mkt_code')->nullable();
            $table->foreignId('area_rffm_id')->nullable()->constrained('area_agents')->nullOnDelete();
            $table->string('area_rffm_code')->nullable();
            $table->foreignId('area_rfft_id')->nullable()->constrained('area_agents')->nullOnDelete();
            $table->string('area_rfft_code')->nullable();

            $table->foreignId('erp_product_id')->nullable()->constrained('erp_products')->nullOnDelete();
            $table->string('product_type')->default('BRAND NEW');
            $table->string('product_code')->nullable()->index();
            $table->string('product_name');
            $table->string('serial_no')->nullable();
            $table->decimal('quantity', 12, 2)->default(1);
            $table->string('unit')->default('UNIT');
            $table->string('brand_name')->nullable();
            $table->string('model_name')->nullable();
            $table->string('origin_name')->nullable();

            $table->decimal('unit_price', 14, 2)->default(0);
            $table->decimal('discount', 14, 2)->default(0);
            $table->decimal('total_amount', 14, 2)->default(0);

            $table->date('sale_date')->nullable();
            $table->date('expiry_date')->nullable();
            $table->date('warranty_start_date')->nullable();
            $table->date('warranty_end_date')->nullable();
            $table->string('warranty')->nullable();

            $table->string('payment_mode')->default('CASH');
            $table->string('bank_name')->nullable();
            $table->string('branch')->nullable();
            $table->decimal('paid_amount', 14, 2)->default(0);
            $table->decimal('due_amount', 14, 2)->default(0);
            $table->date('payment_date')->nullable();

            $table->enum('commission_mode', ['referral_default', 'product_wise'])->default('referral_default');
            $table->enum('mkt_commission_type', ['percentage', 'fixed'])->default('percentage');
            $table->decimal('mkt_commission_value', 12, 2)->default(0);
            $table->decimal('mkt_commission_amount', 14, 2)->default(0);
            $table->enum('rffm_commission_type', ['percentage', 'fixed'])->default('percentage');
            $table->decimal('rffm_commission_value', 12, 2)->default(0);
            $table->decimal('rffm_commission_amount', 14, 2)->default(0);
            $table->enum('rfft_commission_type', ['percentage', 'fixed'])->default('percentage');
            $table->decimal('rfft_commission_value', 12, 2)->default(0);
            $table->decimal('rfft_commission_amount', 14, 2)->default(0);

            $table->string('image')->nullable();
            $table->timestamps();
        });

        Schema::create('field_inquiries', function (Blueprint $table) {
            $table->id();
            $table->string('hospital_name');
            $table->string('address')->nullable();
            $table->string('upazila')->nullable();
            $table->string('district')->nullable();
            $table->string('division')->nullable();
            $table->string('manager_name')->nullable();
            $table->string('manager_phone')->nullable();
            $table->string('category')->nullable();
            $table->string('brand')->nullable();
            $table->string('origin')->nullable();
            $table->string('model')->nullable();
            $table->integer('quantity')->default(1);
            $table->string('purchase_year')->nullable();
            $table->string('purchase_price')->nullable();
            $table->string('new_demand')->nullable();
            $table->text('reagent_purchase_price')->nullable();
            $table->string('tech_name')->nullable();
            $table->string('tech_phone')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('field_inquiries');
        Schema::dropIfExists('sales');
        Schema::dropIfExists('purchases');
        Schema::dropIfExists('erp_products');
        Schema::dropIfExists('suppliers');
        Schema::dropIfExists('customers');
        Schema::dropIfExists('area_agents');
    }
};
