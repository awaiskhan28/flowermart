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
        Schema::create('settings', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->float('admin_commission', 0, 0);
            $table->float('shipping_charge', 0, 0);
            $table->timestamps();
            $table->float('tax_percentage', 0, 0)->default(0);
            $table->float('store_radius', 0, 0)->default(20);
            $table->float('service_radius', 0, 0)->default(20);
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
        Schema::dropIfExists('settings');
    }
};
