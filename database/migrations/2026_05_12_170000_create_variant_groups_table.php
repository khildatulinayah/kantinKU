<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('variant_groups', function (Blueprint $table) {
            $table->id();
            $table->foreignId('menu_id')->constrained()->onDelete('cascade');
            $table->string('name'); // e.g., "Pilih Varian", "Pilih Level"
            $table->enum('type', ['single', 'multiple']); // single choice or multiple choice
            $table->boolean('is_required')->default(true); // apakah user harus memilih
            $table->integer('min_selection')->default(1); // minimal pilihan (untuk multiple)
            $table->integer('max_selection')->nullable(); // maksimal pilihan (untuk multiple)
            $table->timestamps();

            $table->index(['menu_id', 'type']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('variant_groups');
    }
};
