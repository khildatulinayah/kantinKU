<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('variants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('variant_group_id')->constrained()->onDelete('cascade');
            $table->string('name'); // e.g., "Original", "Telur", "Sosis", "Spesial"
            $table->decimal('price', 10, 2); // harga tambahan
            $table->integer('stock')->default(0);
            $table->boolean('is_available')->default(true);
            $table->timestamps();

            $table->index(['variant_group_id', 'is_available']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('variants');
    }
};
