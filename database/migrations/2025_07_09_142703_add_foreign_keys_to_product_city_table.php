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
        Schema::table('product_city', function (Blueprint $table) {
            $table->foreign(['city_id'])->references(['id'])->on('cities_data')->onDelete('CASCADE');
            $table->foreign(['product_id'])->references(['id'])->on('product')->onDelete('CASCADE');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('product_city', function (Blueprint $table) {
            $table->dropForeign('product_city_city_id_foreign');
            $table->dropForeign('product_city_product_id_foreign');
        });
    }
};
