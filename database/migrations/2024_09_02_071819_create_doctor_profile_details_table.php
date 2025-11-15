<?php

  use Illuminate\Database\Migrations\Migration;
  use Illuminate\Database\Schema\Blueprint;
  use Illuminate\Support\Facades\Schema;
  
  class CreateDoctorProfileDetailsTable extends Migration
  {
      
      public function up()
      {
          Schema::create('doctor_profile_details', function (Blueprint $table) {
              $table->id();
              $table->integer('doctor_id')->nullable();$table->integer('is_personal_profile_created')->nullable();$table->integer('is_professional_profile_created')->nullable();$table->integer('is_availability_details_completed')->nullable();$table->integer('is_bank_details_completed')->nullable();
              $table->integer('order')->default(0);
              $table->boolean('is_active')->default(true);
              $table->unsignedBigInteger('created_by')->nullable();
              $table->unsignedBigInteger('updated_by')->nullable();
              $table->timestamps();
              $table->softDeletes();
          });
      }

      public function down()
      {
          Schema::dropIfExists('doctor_profile_details');
      }
  }
  