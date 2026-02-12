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
        Schema::create('product_specifications', function (Blueprint $table) {
            $table->bigIncrements('prod_spec_id');
            $table->integer('product_id')->default(0);
            $table->text('spec_title')->nullable();
            $table->text('spec_descp')->nullable();
            $table->integer('lang')->nullable()->default(1);
            $table->text('spec_title_arabic')->nullable();
            $table->text('spec_descp_arabic')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('product_specifications');
    }
};
