
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reviews', function (Blueprint $table) {
            // Create the new unique constraint first
            $table->unique(
                ['user_id', 'product_id', 'order_id'],
                'reviews_user_product_order_unique'
            );

            // Then remove the old unique constraint
            $table->dropUnique('reviews_user_id_product_id_unique');
        });
    }

    public function down(): void
    {
        Schema::table('reviews', function (Blueprint $table) {
            $table->dropUnique('reviews_user_product_order_unique');

            $table->unique(
                ['user_id', 'product_id'],
                'reviews_user_id_product_id_unique'
            );
        });
    }
};
