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
        Schema::create('posts', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('user_id');
            $table->string('caption', 2500)->nullable();
            $table->integer('file_type')->default(1);
            $table->text('file')->nullable();
            $table->text('location_name')->nullable();
            $table->string('lattitude', 250)->nullable();
            $table->string('longitude', 250)->nullable();
            $table->string('post_firebase_node_id', 250)->nullable();
            $table->timestamps();
            $table->integer('active')->default(1);
            $table->string('visibility', 20)->default('public');
            $table->text('extra_file_names')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('posts');
    }
};
