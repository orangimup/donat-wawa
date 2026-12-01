<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE menu_items MODIFY category ENUM('classics','special','bundle') NOT NULL");

        Schema::table('menu_items', function (Blueprint $table) {
            if (!Schema::hasColumn('menu_items', 'available_from')) {
                $table->timestamp('available_from')->nullable();
            }
            if (!Schema::hasColumn('menu_items', 'available_until')) {
                $table->timestamp('available_until')->nullable();
            }
        });
    }

    public function down(): void
    {
        DB::table('menu_items')->where('category', 'bundle')->update(['category' => 'special']);
        DB::statement("ALTER TABLE menu_items MODIFY category ENUM('classics','special') NOT NULL");

        Schema::table('menu_items', function (Blueprint $table) {
            $table->dropColumn(['available_from', 'available_until']);
        });
    }
};