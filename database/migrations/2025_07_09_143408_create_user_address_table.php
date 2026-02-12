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
        Schema::create('user_address', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('user_id');
            $table->string('full_name');
            $table->string('dial_code', 5);
            $table->string('phone', 20);
            $table->text('address');
            $table->integer('country_id')->default(0);
            $table->integer('state_id')->default(0);
            $table->integer('city_id')->default(0);
            $table->string('address_type')->default('Home');
            $table->integer('status')->default(1);
            $table->integer('is_default')->default(0);
            $table->timestamps();
            $table->string('land_mark', 600)->nullable();
            $table->string('building_name', 600)->nullable();
            $table->string('latitude', 600)->nullable();
            $table->string('longitude', 600)->nullable();
            $table->string('location', 1600)->nullable();
            $table->string('area_id')->nullable()->default('');
            $table->string('apartment')->nullable()->default('');
            $table->string('street')->nullable()->default('');
            $table->string('first_name')->nullable();
            $table->string('last_name')->nullable();
            $table->string('address_2')->nullable();
            $table->string('email')->nullable();
            $table->integer('deleted')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('user_address');
    }
};
