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
        Schema::create('temp_order_products', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('order_id')->default(0);
            $table->integer('product_id')->default(0);
            $table->integer('product_attribute_id')->default(0);
            $table->integer('product_type')->default(0);
            $table->integer('quantity')->default(0);
            $table->float('price', 0, 0)->nullable();
            $table->float('discount', 0, 0)->nullable();
            $table->float('total', 0, 0)->nullable();
            $table->integer('vendor_id')->default(0);
            $table->float('admin_commission', 0, 0)->nullable();
            $table->float('vendor_commission', 0, 0)->nullable();
            $table->float('shipping_charge', 0, 0)->nullable();
            $table->text('customer_notes')->nullable();
            $table->text('customer_file')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('temp_order_products');
    }
};
