<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('menu_variants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('menu_id')->constrained()->onDelete('cascade');
            $table->string('name'); // e.g., "Small", "Medium", "Jumbo", "Ayam Suwir", "Keju"
            $table->string('type'); // e.g., "size", "flavor", "topping"
            $table->decimal('price', 10, 2);
            $table->integer('stock')->default(0);
            $table->boolean('is_available')->default(true);
            $table->timestamps();

            $table->index(['menu_id', 'type']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('menu_variants');
    }
};
