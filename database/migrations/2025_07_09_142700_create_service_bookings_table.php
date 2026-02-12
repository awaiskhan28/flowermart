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
        Schema::create('service_bookings', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('service_id')->nullable()->default(0);
            $table->integer('user_id')->nullable()->default(0);
            $table->integer('vendor_id')->nullable()->default(0);
            $table->string('seat_no', 600)->nullable()->default('0');
            $table->string('status')->nullable();
            $table->string('payment_type')->nullable();
            $table->string('price')->nullable();
            $table->string('service_charge')->nullable();
            $table->string('Workshop_price')->nullable();
            $table->string('tax')->nullable();
            $table->string('grand_total')->nullable();
            $table->string('ref_id')->nullable();
            $table->timestamps();
            $table->string('number_of_seats')->nullable();
            $table->string('order_number')->nullable();
            $table->decimal('admin_share', 10)->nullable();
            $table->decimal('vendor_share', 10)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('service_bookings');
    }
};
