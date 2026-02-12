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
        Schema::create('coupons', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('title', 600)->nullable();
            $table->string('title_ar', 600)->nullable();
            $table->integer('brand_id')->default(0);
            $table->integer('category_id')->default(0);
            $table->string('coupon_code', 600)->nullable();
            $table->integer('active')->default(0);
            $table->integer('sort_order')->default(0);
            $table->integer('trending')->default(0);
            $table->integer('hot_deal')->default(0);
            $table->text('description')->nullable();
            $table->text('description_ar')->nullable();
            $table->timestamps();
            $table->string('start_date', 600)->nullable();
            $table->string('coupon_end_date', 600)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('coupons');
    }
};
