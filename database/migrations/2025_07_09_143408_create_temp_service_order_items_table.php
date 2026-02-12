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
        Schema::create('temp_service_order_items', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('order_id')->default(0);
            $table->integer('service_id')->default(0);
            $table->float('price', 0, 0);
            $table->float('discount', 0, 0);
            $table->float('total', 0, 0);
            $table->float('admin_commission', 0, 0);
            $table->float('vendor_commission', 0, 0);
            $table->string('booking_date', 600)->nullable();
            $table->string('text', 600)->nullable();
            $table->float('hourly_rate', 0, 0)->default(0);
            $table->text('task_description')->nullable();
            $table->string('doc', 600)->nullable();
            $table->integer('qty')->default(0);
            $table->float('vat', 0, 0)->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('temp_service_order_items');
    }
};
