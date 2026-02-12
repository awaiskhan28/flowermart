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
        Schema::table('city_page_city', function (Blueprint $table) {
            $table->foreign(['city_id'])->references(['id'])->on('cities_data')->onDelete('CASCADE');
            $table->foreign(['city_page_id'])->references(['id'])->on('city_pages')->onDelete('CASCADE');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('city_page_city', function (Blueprint $table) {
            $table->dropForeign('city_page_city_city_id_foreign');
            $table->dropForeign('city_page_city_city_page_id_foreign');
        });
    }
};
