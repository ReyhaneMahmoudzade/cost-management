<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('material_rates', function (Blueprint $table) {
            $table->decimal('rate_per_unit', 18, 6)->change();
        });

        Schema::table('process_rates', function (Blueprint $table) {
            $table->decimal('rate_per_unit', 18, 6)->change();
        });
    }

    public function down(): void
    {
        Schema::table('material_rates', function (Blueprint $table) {
            $table->decimal('rate_per_unit', 15, 0)->change();
        });

        Schema::table('process_rates', function (Blueprint $table) {
            $table->decimal('rate_per_unit', 15, 0)->change();
        });
    }
};
