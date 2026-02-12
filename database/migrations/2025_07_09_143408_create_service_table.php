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
        Schema::create('service', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name', 600)->nullable();
            $table->string('image', 600)->nullable();
            $table->float('service_price', 0, 0)->nullable();
            $table->integer('active')->default(0);
            $table->integer('deleted')->default(0);
            $table->integer('order')->default(0);
            $table->text('description')->nullable();
            $table->timestamps();
            $table->text('included')->nullable();
            $table->bigInteger('service_user_id')->nullable();
            $table->string('building_type')->nullable();
            $table->string('service_type')->nullable()->comment('0 for one day, 1 for week, 2 for month');
            $table->string('contract_type')->nullable()->comment('0 for fresh, 1 for Extention');
            $table->text('duration')->default('0');
            $table->integer('building_type_id')->nullable();
            $table->string('time')->nullable();
            $table->string('document')->nullable();
            $table->integer('order_count')->default(0);
            $table->text('service_price_type')->nullable()->default('Hourly');
            $table->integer('activity_id')->default(0);
            $table->string('price_label', 600)->nullable();
            $table->integer('sort_order')->default(0);
            $table->string('from_date', 200)->nullable();
            $table->string('to_date', 200)->nullable();
            $table->string('seats', 200)->nullable();
            $table->text('term_and_condition')->nullable();
            $table->string('work_shop_details', 200)->nullable();
            $table->string('to_time', 200)->nullable();
            $table->string('from_time', 200)->nullable();
            $table->string('location', 200)->nullable();
            $table->string('latitude', 200)->nullable();
            $table->string('longitude', 200)->nullable();
            $table->integer('vendor_id')->nullable();
            $table->string('feature_image')->nullable();
            $table->bigInteger('city_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('service');
    }
};
