<?php

use Database\Seeders\DeliveryAreaSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('delivery_areas', function (Blueprint $table) {
            $table->id();
            $table->string('city', 60);
            $table->string('district', 60);
            $table->string('village', 80);
            $table->decimal('distance_km', 4, 1)->nullable();
            $table->unsignedInteger('fee')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['city', 'district', 'village']);
            $table->index(['is_active', 'city', 'district']);
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->foreignId('delivery_area_id')->nullable()->after('distance_km')
                ->constrained('delivery_areas')->nullOnDelete();
        });

        (new DeliveryAreaSeeder())->run();
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropConstrainedForeignId('delivery_area_id');
        });

        Schema::dropIfExists('delivery_areas');
    }
};
