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
        Schema::create('product_master_request', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name', 600)->nullable();
            $table->string('description', 600)->nullable();
            $table->integer('vendor_id')->default(0);
            $table->integer('deleted')->default(0);
            $table->integer('accepted')->default(0);
            $table->timestamps();
            $table->integer('product_type')->default(0);
            $table->string('category', 600)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('product_master_request');
    }
};
