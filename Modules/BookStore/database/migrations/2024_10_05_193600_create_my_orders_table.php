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
        Schema::create('my_orders', function (Blueprint $table) {
            $table->id(); // Primary key
            $table->string('store_id'); // Store ID from SSLCOMMERZ
            $table->decimal('total_amount', 10, 2); // Total amount (decimal)
            $table->string('currency', 10); // Currency (e.g., BDT)
            $table->string('tran_id')->unique(); // Transaction ID (unique)
            $table->string('cus_name'); // Customer name
            $table->string('cus_email')->index(); // Customer email (indexed)
            $table->text('cus_add1'); // Customer address
            $table->string('cus_phone'); // Customer phone number
            $table->string('cus_city'); // Customer city
            $table->string('cus_country'); // Customer country
            $table->string('status')->default('pending'); // Order status (default: pending)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('my_orders');
    }
};
