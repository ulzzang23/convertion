<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('production_materials', function (Blueprint $table) {
            $table->id();
            $table->foreignId('production_id')->constrained('productions')->cascadeOnDelete();
            $table->foreignId('material_id')->constrained('materials')->restrictOnDelete();
            $table->decimal('quantity_used', 12, 2)->default(0);
            $table->timestamps();
            $table->unique(['production_id', 'material_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('production_materials');
    }
};
