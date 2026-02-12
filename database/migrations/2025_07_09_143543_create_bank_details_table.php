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
        Schema::create('bank_details', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('bank_name', 600)->nullable();
            $table->string('company_account', 600)->nullable();
            $table->integer('code_type')->default(0);
            $table->string('account_no', 600)->nullable();
            $table->string('branch_code', 300)->nullable();
            $table->string('branch_name', 300)->nullable();
            $table->string('bank_statement_doc', 600)->nullable();
            $table->string('credit_card_sta_doc', 600)->nullable();
            $table->integer('country')->default(0);
            $table->integer('user_id');
            $table->timestamps();
            $table->string('iban', 600)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('bank_details');
    }
};
