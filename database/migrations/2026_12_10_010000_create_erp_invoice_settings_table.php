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
        Schema::create('erp_invoice_settings', function (Blueprint $table) {
            $table->id();
            $table->string('company_name')->default('Biomedical Trade');
            $table->string('company_tagline')->nullable();
            $table->string('header_logo')->nullable();
            $table->text('declaration_text')->nullable();
            $table->string('vat_note')->nullable();
            $table->text('footer_col1')->nullable();
            $table->text('footer_col2')->nullable();
            $table->text('footer_col3')->nullable();
            $table->json('partner_logos')->nullable();
            $table->text('warranty_conditions')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('erp_invoice_settings');
    }
};
