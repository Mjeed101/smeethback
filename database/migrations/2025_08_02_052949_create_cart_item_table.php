<?php
// database/migrations/2025_08_02_052949_create_cart_item_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cart_item', function (Blueprint $table) {
            $table->increments('cart_item_id');

            // Must match the type of cart.cart_id above (INT unsigned):
            $table->unsignedInteger('cart_id');

            // Must match your product PK (we assume BIGINT id()):
            $table->unsignedBigInteger('product_id');

            $table->integer('quantity');
            $table->decimal('unit_price',  10, 2)->default(0);
            $table->decimal('total_price', 10, 2)->default(0);
            $table->timestamps();

            // Now add the FKs:
            $table->foreign('cart_id')
                  ->references('cart_id')->on('cart')
                  ->cascadeOnDelete();

            $table->foreign('product_id')
                  ->references('id')->on('product')
                  ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cart_item');
    }
};
