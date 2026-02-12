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
        Schema::create('users', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name')->nullable();
            $table->string('email')->nullable();
            $table->string('dial_code')->nullable();
            $table->string('phone')->nullable();
            $table->integer('phone_verified')->default(0);
            $table->string('password');
            $table->timestamp('email_verified_at')->nullable();
            $table->string('role')->nullable();
            $table->string('first_name')->nullable();
            $table->string('last_name')->nullable();
            $table->string('user_image')->nullable();
            $table->string('user_phone_otp')->nullable();
            $table->string('user_device_token')->nullable();
            $table->string('user_device_type')->nullable();
            $table->string('user_access_token')->nullable();
            $table->string('firebase_user_key')->nullable();
            $table->rememberToken();
            $table->timestamps();
            $table->integer('country_id')->default(0);
            $table->integer('state_id')->default(0);
            $table->integer('city_id')->default(0);
            $table->integer('area')->default(0);
            $table->integer('active')->default(0);
            $table->integer('deleted')->default(0);
            $table->string('display_name', 600)->nullable();
            $table->string('business_name', 600)->nullable();
            $table->integer('email_verified')->default(0);
            $table->string('user_email_otp')->nullable();
            $table->date('dob')->nullable();
            $table->integer('vendor')->default(0);
            $table->integer('store')->default(0);
            $table->integer('previllege')->default(0);
            $table->text('about_me')->nullable();
            $table->integer('verified')->default(0);
            $table->bigInteger('designation_id')->nullable()->index('designation_id');
            $table->integer('is_private_profile')->default(0);
            $table->string('user_name', 150)->nullable();
            $table->integer('gender')->default(1);
            $table->string('website', 2500)->nullable();
            $table->float('wallet_amount', 0, 0)->default(0);
            $table->string('password_reset_code', 600)->nullable();
            $table->string('password_reset_time', 600)->nullable();
            $table->integer('approve')->default(0);
            $table->text('user_permissions')->nullable();
            $table->string('password_reset_otp', 600)->nullable();
            $table->string('is_social')->nullable()->default('0');
            $table->bigInteger('activity_id')->nullable();
            $table->string('temp_dial_code')->nullable()->default('');
            $table->string('temp_mobile')->nullable()->default('');
            $table->float('minimum_order_amount', 0, 0)->nullable();
            $table->string('ref_code')->nullable()->default('');
            $table->integer('is_dinein')->default(0);
            $table->integer('is_delivery')->default(0);
            $table->string('designation_name')->nullable()->default('');
            $table->integer('admin_viewed')->default(0);
            $table->integer('delivery_charge')->default(0);
            $table->string('location')->nullable();
            $table->string('two_factor_auth')->nullable();
            $table->text('two_factor_code')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('users');
    }
};
