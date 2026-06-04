<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('order_items', function (Blueprint $table) {
            $table->text('notes')->nullable()->after('quantity'); // catatan pesanan
            $table->decimal('variant_total', 10, 2)->default(0)->after('price'); // total harga variant
            $table->decimal('addon_total', 10, 2)->default(0)->after('variant_total'); // total harga addon
            $table->decimal('final_price', 10, 2)->after('addon_total'); // harga final termasuk variant+addon
        });
    }

    public function down()
    {
        Schema::table('order_items', function (Blueprint $table) {
            $table->dropColumn(['notes', 'variant_total', 'addon_total', 'final_price']);
        });
    }
};
