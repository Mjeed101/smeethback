<?php
// database/migrations/2025_08_02_052928_create_cart_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cart', function (Blueprint $table) {
            // Creates an INT UNSIGNED `cart_id` primary key:
            $table->increments('cart_id');

            // If you need to link it to users:
            $table->unsignedBigInteger('user_id')->nullable();
            $table->timestamps();

            // Optional: FK back to your users table:
            $table->foreign('user_id')
                  ->references('id')->on('users')
                  ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cart');
    }
};
