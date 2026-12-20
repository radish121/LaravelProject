<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('shipping_name')->nullable()->after('status');
            $table->decimal('shipping_fee', 8, 2)->default(0)->after('shipping_address');
            $table->string('payment_method')->nullable()->after('shipping_fee');
        });

        Schema::table('order_items', function (Blueprint $table) {
            $table->dropColumn('product_name');
        });
    }

    public function down(): void
    {
        Schema::table('order_items', function (Blueprint $table) {
            $table->string('product_name')->default('')->after('product_id');
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['shipping_name', 'shipping_fee', 'payment_method']);
        });
    }
};