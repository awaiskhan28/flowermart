<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('product_selected_attribute_list', function (Blueprint $table) {
            $table->bigIncrements('product_attribute_id');
            $table->integer('product_id')->default(0);
            $table->integer('manage_stock')->default(0);
            $table->float('stock_quantity', 0, 0)->nullable();
            $table->integer('allow_back_order')->default(0);
            $table->integer('stock_status')->default(0);
            $table->integer('sold_individually')->default(0);
            $table->float('weight', 0, 0)->nullable();
            $table->float('length', 0, 0)->nullable();
            $table->float('height', 0, 0)->nullable();
            $table->float('width', 0, 0)->nullable();
            $table->integer('shipping_class')->default(0);
            $table->float('sale_price', 0, 0)->nullable();
            $table->float('regular_price', 0, 0)->nullable();
            $table->integer('taxable')->default(0);
            $table->string('image', 600)->nullable();
            $table->string('shipping_note', 600)->nullable();
            $table->string('title', 600)->nullable();
            $table->float('rating', 0, 0)->nullable();
            $table->integer('rated_users')->default(0);
            $table->string('image_temp', 600)->nullable();
            $table->string('barcode', 600)->nullable();
            $table->string('image_action', 600)->nullable();
            $table->string('pr_code', 600)->nullable();
            $table->text('product_desc')->nullable();
            $table->text('product_full_descr')->nullable();
            $table->string('size_chart', 600)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('product_selected_attribute_list');
    }
};
