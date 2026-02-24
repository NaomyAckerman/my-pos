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
        Schema::create('sale_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sale_id')
                ->constrained()
                ->cascadeOnDelete();
            $table->foreignId('product_id')
                ->constrained();
            $table->foreignId('unit_id')
                ->constrained();
            $table->unsignedBigInteger('unit_qty')->default(1);
            $table->unsignedBigInteger('multiplier')->default(1);
            $table->unsignedBigInteger('base_qty')->default(1);
            $table->unsignedBigInteger('discount')->default(0);
            $table->bigInteger('cost_price')->default(0);
            $table->bigInteger('sell_price')->default(0);
            $table->bigInteger('subtotal')->default(0);
            $table->bigInteger('profit')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sale_items');
    }
};
