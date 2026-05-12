<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void 
    { 
        Schema::create('orders', function (Blueprint $table) {  
            // Primary Key Order
            $table->string('order_code')->primary(); 

            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');

            // UBAH DARI product_id JADI product_code
            $table->string('product_code', 5);

            // Definisikan Foreign Key
            $table->foreign('product_code') // Nama kolom di tabel ini
                  ->references('product_code') // Nama kolom di tabel products
                  ->on('products')
                  ->onDelete('cascade');
            
            $table->string('name'); 
            $table->text('address'); 
            $table->string('email')->nullable(); 
            $table->text('notes')->nullable(); 
            
            $table->integer('total_item'); 
            $table->decimal('total_price', 15, 2); 
            $table->enum('status', ['pending', 'confirmed', 'completed', 'cancelled'])->default('pending');

            $table->timestamps(); 
            $table->softDeletes(); 
        }); 
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};