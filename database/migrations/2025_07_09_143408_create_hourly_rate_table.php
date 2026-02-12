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
        Schema::create('hourly_rate', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('text', 600)->nullable();
            $table->float('hourly_rate', 0, 0)->default(0);
            $table->timestamps();
            $table->integer('service_id')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('hourly_rate');
    }
};
