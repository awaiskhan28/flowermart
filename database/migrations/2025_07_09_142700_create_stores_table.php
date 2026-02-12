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
        Schema::create('stores', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('vendor_id');
            $table->integer('industry_type')->nullable()->default(0);
            $table->string('store_name', 1000)->nullable();
            $table->string('business_email', 250)->nullable();
            $table->string('dial_code', 5)->nullable();
            $table->string('mobile', 20)->nullable();
            $table->text('description')->nullable();
            $table->string('location', 1500);
            $table->string('latitude')->nullable();
            $table->string('longitude')->nullable();
            $table->string('address_line1', 900)->nullable();
            $table->string('address_line2')->nullable();
            $table->bigInteger('country_id');
            $table->bigInteger('state_id')->nullable();
            $table->bigInteger('city_id')->nullable();
            $table->string('zip', 10)->nullable();
            $table->string('logo', 900)->nullable();
            $table->string('cover_image', 900)->nullable();
            $table->string('license_number', 100)->nullable();
            $table->string('license_doc', 900)->nullable();
            $table->string('vat_cert_number', 100)->nullable();
            $table->string('vat_cert_doc', 900)->nullable();
            $table->smallInteger('active')->default(1);
            $table->smallInteger('verified')->default(0);
            $table->integer('deleted')->default(0);
            $table->bigInteger('created_uid')->nullable();
            $table->bigInteger('updated_uid')->nullable();
            $table->timestamps();
            $table->float('commission', 0, 0)->nullable();
            $table->string('tax_number', 15)->nullable();
            $table->string('tax_street')->nullable();
            $table->string('tax_address_line_2')->nullable();
            $table->string('tax_city', 100)->nullable();
            $table->string('tax_state', 100)->nullable();
            $table->string('tax_post_code', 10)->nullable();
            $table->string('tax_phone', 15)->nullable();
            $table->string('bank_country')->nullable();
            $table->string('tax_seller_type')->nullable();
            $table->string('residence_country')->nullable();
            $table->string('dob_day')->nullable();
            $table->string('dob_month')->nullable();
            $table->string('dob_year')->nullable();
            $table->string('shop_currency')->nullable();
            $table->string('shop_language')->nullable();
            $table->string('first_name')->nullable();
            $table->string('last_name')->nullable();
            $table->string('delivery_type')->nullable();
            $table->string('standard_delivery_text')->nullable();
            $table->integer('delivery_min_days')->nullable();
            $table->integer('delivery_max_days')->nullable();
            $table->decimal('vendor_share', 5)->default(95);
            $table->decimal('admin_share', 5)->default(5);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('stores');
    }
};
