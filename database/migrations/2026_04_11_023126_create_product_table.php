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
        Schema::create('product', function (Blueprint $table) {
            $table->id();
            $table->integer('id_user');
            $table->string('name');
            $table->decimal('price', 10, 2);
            $table->integer('category_id');
            $table->integer('brand_id');
            $table->boolean('is_sale')->default(false);
            $table->decimal('sale_price', 10, 2)->nullable();
            $table->string('company_profile');
            $table->string('images');
            $table->string('detail');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product');
    }
};
