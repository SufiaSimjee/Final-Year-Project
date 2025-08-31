<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProductsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id(); 
            $table->string('product_code')->unique();
            $table->string('name'); 
            $table->text('description')->nullable(); 
            $table->text('specifications')->nullable(); 
            $table->string('color')->nullable(); 
            $table->integer('stock_quantity')->default(0); 
            $table->decimal('sale_price', 8, 2); 
            $table->integer('warranty_period')->nullable(); 
            $table->integer('low_stock_threshold')->default(10); 
            $table->string('image')->nullable(); 

         
            $table->unsignedBigInteger('category_id'); 
            $table->unsignedBigInteger('brand_id'); 

           
            $table->foreign('category_id')->references('id')->on('categories')->onDelete('cascade');
            $table->foreign('brand_id')->references('id')->on('brands')->onDelete('cascade');

            $table->timestamps(); 
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('products');
    }
}
