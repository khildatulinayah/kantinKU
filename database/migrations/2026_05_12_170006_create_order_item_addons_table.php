<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('order_item_addons', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_item_id')->constrained()->onDelete('cascade');
            $table->foreignId('addon_id')->constrained()->onDelete('cascade');
            $table->decimal('price', 10, 2); // harga addon saat pesan (untuk histori)
            $table->timestamps();

            $table->unique(['order_item_id', 'addon_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('order_item_addons');
    }
};
