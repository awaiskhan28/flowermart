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
        Schema::create('contracting', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('title')->nullable();
            $table->string('description')->nullable();
            $table->integer('building_type')->nullable();
            $table->integer('contract_type')->nullable();
            $table->string('file')->nullable();
            $table->integer('deleted')->nullable();
            $table->timestamps();
            $table->integer('user_id')->nullable();
            $table->integer('status')->nullable();
            $table->float('price', 0, 0)->nullable();
            $table->string('qoutation_file')->nullable();
            $table->string('transaction_id')->nullable();
            $table->string('payment_ref')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('contracting');
    }
};
