<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('addons', function (Blueprint $table) {
            $table->id();
            $table->foreignId('addon_group_id')->constrained()->onDelete('cascade');
            $table->string('name'); // e.g., "Telur", "Keju", "Bakso"
            $table->decimal('price', 10, 2); // harga tambahan
            $table->integer('stock')->default(0);
            $table->boolean('is_available')->default(true);
            $table->timestamps();

            $table->index(['addon_group_id', 'is_available']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('addons');
    }
};
