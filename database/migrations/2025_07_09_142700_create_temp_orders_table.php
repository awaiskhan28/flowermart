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
        Schema::create('temp_orders', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('invoice_id', 100)->nullable();
            $table->integer('user_id')->default(0);
            $table->integer('address_id')->default(0);
            $table->float('total', 0, 0)->nullable()->default(0);
            $table->float('vat', 0, 0)->nullable()->default(0);
            $table->float('discount', 0, 0)->nullable()->default(0);
            $table->float('grand_total', 0, 0)->nullable()->default(0);
            $table->integer('payment_mode')->default(0);
            $table->float('admin_commission', 0, 0)->nullable()->default(0);
            $table->float('vendor_commission', 0, 0)->nullable()->default(0);
            $table->float('shipping_charge', 0, 0)->nullable()->default(0);
            $table->string('temp_id');
            $table->string('ref_history_id')->nullable()->default('0');
            $table->string('ref_code')->nullable()->default('');
            $table->string('admin_commission_percentage')->nullable()->default('0');
            $table->string('vendor_commission_percentage')->nullable()->default('0');
            $table->integer('order_type')->default(0);
            $table->string('pick_up_date')->nullable()->default('');
            $table->string('pick_up_time')->nullable()->default('');
            $table->float('service_charge', 0, 0)->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('temp_orders');
    }
};
