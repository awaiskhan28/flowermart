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
        Schema::create('app_banners', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('banner_title', 600)->nullable();
            $table->string('banner_image', 600)->nullable();
            $table->integer('active')->nullable()->default(1);
            $table->integer('created_by')->nullable()->default(0);
            $table->integer('updated_by')->nullable()->default(0);
            $table->timestamps();
            $table->integer('type')->default(0);
            $table->integer('category')->default(0);
            $table->integer('product')->default(0);
            $table->integer('service')->default(0);
            $table->integer('banner_type')->default(0);
            $table->integer('activity')->default(0);
            $table->integer('store')->default(0);
            $table->string('url', 1600)->nullable();
            $table->string('is_type_gift')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('app_banners');
    }
};
