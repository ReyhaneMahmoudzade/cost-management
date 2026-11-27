<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cost_estimation_snapshots', function (Blueprint $table) {
            $table->id();
            $table->foreignId('part_id')->nullable()->constrained('parts')->nullOnDelete();
            $table->string('part_code');
            $table->string('part_name');
            $table->decimal('material_cost_usd', 20, 6);
            $table->decimal('process_cost_usd', 20, 6);
            $table->decimal('total_cost_usd', 20, 6);
            $table->decimal('exchange_rate', 20, 2);
            $table->string('exchange_rate_source')->nullable();
            $table->timestamp('exchange_rate_fetched_at')->nullable();
            $table->date('exchange_rate_published_at')->nullable();
            $table->decimal('total_cost_irr', 24, 0);
            $table->json('snapshot_data');
            $table->timestamps();

            $table->index(['part_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cost_estimation_snapshots');
    }
};
