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
    Schema::create('product_info', function (Blueprint $table) {
        $table->increments('product_info_id');
        $table->unsignedBigInteger('product_id');

        // put them here all at once:
        $table->string('name');
        $table->decimal('price', 10, 2);
        $table->text('description')->nullable();
        $table->string('image')->nullable();

        $table->timestamps();

        $table->foreign('product_id')
              ->references('id')->on('product')
              ->cascadeOnDelete();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_info');
    }
};
