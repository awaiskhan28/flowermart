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
        Schema::create('about_sections', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('about_title')->nullable();
            $table->string('about_highlight')->nullable();
            $table->text('about_description')->nullable();
            $table->text('button_text')->nullable();
            $table->text('button_link')->nullable();
            $table->string('about_img1')->nullable();
            $table->string('about_img2')->nullable();
            $table->string('about_img3')->nullable();
            $table->string('experience_years')->nullable();
            $table->string('counter_1')->nullable();
            $table->string('counter_2')->nullable();
            $table->string('counter_3')->nullable();
            $table->string('counter_4')->nullable();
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
        Schema::dropIfExists('about_sections');
    }
};
