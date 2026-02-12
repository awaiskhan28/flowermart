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
        Schema::create('cart_service', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('service_id')->default(0);
            $table->integer('user_id')->default(0);
            $table->string('device_cart_id', 600)->nullable();
            $table->string('booked_time', 600)->nullable();
            $table->timestamps();
            $table->integer('building_type_id')->nullable();
            $table->string('text', 600)->nullable();
            $table->float('hourly_rate', 0, 0)->default(0);
            $table->text('task_description')->nullable();
            $table->string('doc', 600)->nullable();
            $table->integer('qty')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('cart_service');
    }
};
