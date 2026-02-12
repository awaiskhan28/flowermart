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
        Schema::create('orders_services_items', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('order_id')->default(0);
            $table->integer('service_id')->default(0);
            $table->float('price', 0, 0)->nullable();
            $table->float('discount', 0, 0)->nullable();
            $table->float('total', 0, 0)->nullable();
            $table->float('order_status', 0, 0)->nullable();
            $table->float('admin_commission', 0, 0)->nullable();
            $table->float('vendor_commission', 0, 0)->nullable();
            $table->string('booking_date', 600)->nullable();
            $table->timestamps();
            $table->integer('accepted_vendor')->default(0);
            $table->string('accepted_date', 600)->nullable();
            $table->string('text', 600)->nullable();
            $table->float('hourly_rate', 0, 0)->default(0);
            $table->text('task_description')->nullable();
            $table->string('doc', 600)->nullable();
            $table->integer('qty')->default(0);
            $table->integer('withdraw_status')->default(0);
            $table->timestamp('withdraw_request_at')->nullable();
            $table->float('vat', 0, 0)->default(0);
            $table->string('vendor_comment', 600)->nullable();
            $table->string('vendor_doc', 600)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('orders_services_items');
    }
};
