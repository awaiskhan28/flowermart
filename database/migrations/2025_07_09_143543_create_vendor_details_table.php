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
        Schema::create('vendor_details', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('homedelivery')->default(1);
            $table->string('logo', 600)->nullable();
            $table->integer('key_control')->default(0);
            $table->integer('branches')->default(0);
            $table->string('company_name', 600)->nullable();
            $table->string('company_brand', 600)->nullable();
            $table->string('legal_staus', 600)->nullable();
            $table->timestamp('reg_date')->nullable();
            $table->string('trade_license', 600)->nullable();
            $table->timestamp('trade_license_expiry')->nullable();
            $table->string('vat_reg_number', 600)->nullable();
            $table->timestamp('vat_reg_expiry')->nullable();
            $table->string('address1', 600)->nullable();
            $table->string('address2', 600)->nullable();
            $table->string('street', 600)->nullable();
            $table->string('zip', 300)->nullable();
            $table->string('trade_license_doc', 600)->nullable();
            $table->string('chamber_of_commerce_doc', 600)->nullable();
            $table->string('share_certificate_doc', 600)->nullable();
            $table->string('power_attorny_doc', 600)->nullable();
            $table->string('vat_reg_doc', 600)->nullable();
            $table->string('signed_agreement_doc', 600)->nullable();
            $table->integer('identy1_type')->default(0);
            $table->string('identy1_doc', 600)->nullable();
            $table->integer('identy2_type')->default(0);
            $table->string('identy2_doc', 600)->nullable();
            $table->integer('company_identy1_type')->default(0);
            $table->string('company_identy1_doc', 600)->nullable();
            $table->integer('company_identy2_type')->default(0);
            $table->string('company_identy2_doc', 600)->nullable();
            $table->timestamps();
            $table->integer('industry_type')->default(0);
            $table->integer('user_id')->default(0);
            $table->integer('store_type')->default(0);
            $table->string('txt_location', 600)->nullable();
            $table->string('location', 600)->nullable();
            $table->string('latitude', 600)->nullable();
            $table->string('longitude', 600)->nullable();
            $table->string('area', 600)->nullable();
            $table->float('pharmacycommission', 0, 0)->nullable();
            $table->float('servicecommission', 0, 0)->nullable();
            $table->integer('featured_flag')->default(0);
            $table->string('open_time', 600)->nullable();
            $table->string('close_time', 600)->nullable();
            $table->text('description')->nullable();
            $table->string('cover_image', 600)->nullable();
            $table->string('country')->nullable()->default('0');
            $table->string('city')->nullable()->default('0');
            $table->string('street1')->nullable()->default('0');
            $table->string('street2')->nullable()->default('0');
            $table->string('state')->nullable()->default('0');
            $table->string('postal_code')->nullable()->default('0');
            $table->string('phone_number')->nullable()->default('0');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('vendor_details');
    }
};
