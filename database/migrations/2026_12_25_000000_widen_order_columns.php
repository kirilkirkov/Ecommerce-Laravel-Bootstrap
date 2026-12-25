<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Orders with 5 or more different products do not fit in 255 characters,
     * and many city names with a district do not fit in 20.
     */
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->text('products')->comment('serialized array')->change();
        });

        Schema::table('orders_clients', function (Blueprint $table) {
            $table->string('city', 100)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('products')->comment('serialized array')->change();
        });

        Schema::table('orders_clients', function (Blueprint $table) {
            $table->string('city', 20)->change();
        });
    }
};
