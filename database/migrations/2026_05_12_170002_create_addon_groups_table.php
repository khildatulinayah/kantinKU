<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('addon_groups', function (Blueprint $table) {
            $table->id();
            $table->foreignId('menu_id')->constrained()->onDelete('cascade');
            $table->string('name'); // e.g., "Tambahan", "Extra Topping"
            $table->enum('type', ['single', 'multiple']); // single choice or multiple choice
            $table->boolean('is_required')->default(false); // addons biasanya tidak required
            $table->integer('min_selection')->default(0);
            $table->integer('max_selection')->nullable();
            $table->timestamps();

            $table->index(['menu_id', 'type']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('addon_groups');
    }
};
