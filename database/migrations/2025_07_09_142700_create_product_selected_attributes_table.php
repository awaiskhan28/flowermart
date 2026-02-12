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
        Schema::create('product_selected_attributes', function (Blueprint $table) {
            $table->bigIncrements('product_selected_attributes_id');
            $table->integer('attribute_id')->default(0);
            $table->integer('attribute_values_id')->default(0);
            $table->integer('product_id')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('product_selected_attributes');
    }
};
