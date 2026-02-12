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
        Schema::create('store_managers_types', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name', 600);
            $table->timestamps();
            $table->bigInteger('vendor_id')->nullable()->index('man_vendor_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('store_managers_types');
    }
};
