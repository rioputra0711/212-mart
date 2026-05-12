<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            // Primary Key
            $table->string('product_code', 5)->primary(); 

            // UBAH DARI category_id JADI category_code
            $table->string('category_code', 2);
            
            // Definisikan Foreign Key
            $table->foreign('category_code') // Nama kolom di tabel ini
                  ->references('category_code') // Nama kolom di tabel categories
                  ->on('categories')
                  ->onDelete('cascade');

            $table->string('product_name');
            $table->decimal('price', 15, 2);
            $table->integer('stock');
            $table->text('product_description');
            $table->string('product_image');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};