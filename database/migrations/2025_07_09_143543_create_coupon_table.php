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
        Schema::create('coupon', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('coupon_title', 600)->nullable();
            $table->text('coupon_description')->nullable();
            $table->timestamp('coupon_end_date')->nullable();
            $table->float('coupon_amount', 0, 0)->nullable();
            $table->float('coupon_minimum_spend', 0, 0)->nullable();
            $table->float('coupon_max_spend', 0, 0)->nullable();
            $table->float('coupon_usage_percoupon', 0, 0)->nullable();
            $table->float('coupon_usage_perx', 0, 0)->nullable();
            $table->float('coupon_usage_peruser', 0, 0)->nullable();
            $table->integer('coupon_vender_id')->default(0);
            $table->integer('coupon_status')->default(0);
            $table->integer('deleted')->default(0);
            $table->string('coupon_code', 100)->nullable();
            $table->integer('amount_type')->default(0);
            $table->string('start_date', 600)->nullable();
            $table->integer('applied_to')->default(0);
            $table->float('minimum_amount', 0, 0)->nullable();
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
        Schema::dropIfExists('coupon');
    }
};
