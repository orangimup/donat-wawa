<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('store_settings', function (Blueprint $table) {
            $table->id();
            $table->boolean('ordering_enabled')->default(true);
            $table->time('order_open')->default('09:00:00');
            $table->time('order_close')->default('21:00:00');
            $table->timestamps();
        });

        $now = now();
        DB::table('store_settings')->insert([
            'ordering_enabled' => true,
            'order_open' => config('shop.default_order_open', '09:00') . ':00',
            'order_close' => config('shop.default_order_close', '21:00') . ':00',
            'created_at' => $now,
            'updated_at' => $now,
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('store_settings');
    }
};
