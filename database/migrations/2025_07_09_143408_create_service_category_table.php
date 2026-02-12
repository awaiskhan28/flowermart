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
        Schema::create('service_category', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name', 600)->nullable();
            $table->string('image', 600)->nullable();
            $table->string('banner_image', 600)->nullable();
            $table->integer('parent_id')->default(0);
            $table->integer('active')->default(0);
            $table->integer('deleted')->default(0);
            $table->integer('order')->default(0);
            $table->string('description', 600)->nullable();
            $table->timestamps();
            $table->integer('activity_id')->default(0);
            $table->integer('sort_order')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('service_category');
    }
};
