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
        Schema::create('orders_services', function (Blueprint $table) {
            $table->bigIncrements('order_id');
            $table->string('invoice_id', 600)->nullable();
            $table->integer('user_id')->default(0);
            $table->integer('address_id')->default(0);
            $table->float('total', 0, 0)->nullable();
            $table->float('vat', 0, 0)->nullable();
            $table->float('discount', 0, 0)->nullable();
            $table->float('grand_total', 0, 0)->nullable();
            $table->integer('payment_mode')->default(0);
            $table->integer('status')->default(0);
            $table->string('booking_date', 600)->nullable();
            $table->float('admin_commission', 0, 0)->nullable();
            $table->float('vendor_commission', 0, 0)->nullable();
            $table->timestamps();
            $table->integer('is_mute')->default(0);
            $table->integer('refund_method')->default(0);
            $table->integer('refund_requested')->default(0);
            $table->integer('refund_accepted')->default(0);
            $table->string('refund_requested_date', 600)->nullable();
            $table->string('refund_accepted_date', 600)->nullable();
            $table->string('order_no', 600)->nullable();
            $table->integer('coupon_id')->default(0);
            $table->integer('coupon_vender_id')->default(0);
            $table->integer('read_admin')->default(0);
            $table->integer('accepted_vendor')->default(0);
            $table->timestamp('accepted_date')->nullable();
            $table->integer('ref_history_id')->default(0);
            $table->string('ref_code', 600)->nullable();
            $table->integer('activity_id')->default(0);
            $table->text('user_latitude')->nullable();
            $table->text('user_longitude')->nullable();
            $table->float('service_charge', 0, 0)->default(0);
            $table->string('task_description', 600)->nullable();
            $table->string('doc', 600)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('orders_services');
    }
};
