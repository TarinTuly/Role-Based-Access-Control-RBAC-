<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique()->nullable();
            $table->string('phone')->nullable();
            $table->text('avatar')->unique()->nullable();
            $table->integer('provider_id')->nullable();
            $table->string('provider')->nullable();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password')->nullable();
            $table->text('two_factor_secret')->nullable();
            $table->text('two_factor_recovery_codes')->nullable();
            $table->string('verification_code')->nullable();
            $table->string('facebook_id')->nullable();
            $table->string('google_id')->nullable();   
            $table->string('full_name')->nullable();$table->string('phone_number')->nullable();$table->string('otp')->nullable();$table->string('timezone_code')->nullable();$table->string('timezone_utc')->nullable();$table->string('address')->nullable();$table->string('area')->nullable();$table->string('city')->nullable();$table->string('country')->nullable();$table->string('division')->nullable();$table->date('dob')->nullable();$table->integer('is_profile_created')->nullable();$table->integer('is_information_completed')->nullable();$table->integer('is_active')->nullable();$table->integer('is_verified')->nullable();$table->string('gender')->nullable();$table->string('usertype')->nullable();$table->string('language')->nullable();
            $table->integer('is_active')->default(1);
            $table->rememberToken();
            $table->foreignId('current_team_id')->nullable();
            $table->timestamps();
            $table->softDeletes();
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
}
