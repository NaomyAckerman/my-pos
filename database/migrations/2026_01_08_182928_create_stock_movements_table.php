<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('stock_movements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')
                ->constrained()
                ->cascadeOnDelete();
            $table->float('qty')->default(0);
            $table->enum('type', [
                'IN',
                'OUT',
                'ADJUST'
            ])->default('IN');
            $table->unsignedBigInteger('reference_id')->nullable();
            $table->enum('reference_type', [
                'PURCHASE',
                'SALE',
                'RETURN',
                'ADJUSTMENT',
            ])->default('PURCHASE');
            $table->text('remark')->nullable();
            $table->timestamps();
            $table->index(['reference_type', 'reference_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stock_movements');
    }
};
