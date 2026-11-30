<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::dropIfExists('delivery_zones');
    }

    public function down(): void
    {
        Schema::create('delivery_zones', function (Blueprint $table) {
            $table->id();
            $table->decimal('min_km', 5, 1);
            $table->decimal('max_km', 5, 1);
            $table->unsignedInteger('fee');
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['is_active', 'min_km', 'max_km']);
        });
    }
};
