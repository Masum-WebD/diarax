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
        Schema::table('field_inquiries', function (Blueprint $table) {
            $table->string('inquiry_group_id', 64)->nullable()->index()->after('id');
            $table->json('price_items')->nullable()->after('reagent_purchase_price');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('field_inquiries', function (Blueprint $table) {
            $table->dropColumn(['inquiry_group_id', 'price_items']);
        });
    }
};
