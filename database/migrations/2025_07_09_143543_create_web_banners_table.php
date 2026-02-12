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
        Schema::create('web_banners', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name')->nullable();
            $table->text('description')->nullable();
            $table->string('banner_image', 600)->nullable();
            $table->string('button_link')->nullable();
            $table->integer('active')->nullable()->default(1);
            $table->integer('deleted')->nullable()->default(0);
            $table->timestamps();
            $table->text('short_description')->nullable();
            $table->string('place')->nullable();
            $table->string('button_text')->nullable();
            $table->string('youtube_link')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('web_banners');
    }
};
