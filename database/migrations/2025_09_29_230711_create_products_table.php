<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->string('id', 36)->primary();
            $table->string('name');
            $table->text('description')->nullable();
            $table->decimal('price_amount', 10, 2);
            $table->string('price_currency', 3)->default('USD');
            $table->integer('stock')->default(0);
            $table->timestamps();
            $table->softDeletes();

            $table->index('name');
            $table->index('price_amount');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
