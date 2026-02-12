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
        Schema::create('ref_history', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('sender_id')->default(0);
            $table->bigInteger('accepted_user_id')->default(0);
            $table->string('name')->nullable();
            $table->string('ref_code')->nullable();
            $table->integer('status')->default(0);
            $table->integer('discount')->nullable()->default(0);
            $table->string('discount_type')->nullable()->default('1');
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('ref_history');
    }
};
