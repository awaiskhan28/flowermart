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
        Schema::create('category', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name');
            $table->string('image', 1500)->nullable();
            $table->string('banner_image', 1500)->nullable();
            $table->integer('parent_id')->default(0);
            $table->integer('active')->default(1);
            $table->integer('deleted')->default(0);
            $table->integer('sort_order')->default(0);
            $table->integer('created_uid');
            $table->integer('updated_uid')->nullable();
            $table->timestamps();
            $table->bigInteger('activity_id')->nullable();
            $table->boolean('home_page')->default(false);
            $table->string('sub_title')->nullable();
            $table->string('is_gift')->nullable();
            $table->string('show_gift_page')->nullable();
            $table->boolean('is_handmade')->nullable();
            $table->integer('main_category_id')->nullable();
            $table->text('slug')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('category');
    }
};
