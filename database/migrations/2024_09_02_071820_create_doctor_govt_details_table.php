<?php

  use Illuminate\Database\Migrations\Migration;
  use Illuminate\Database\Schema\Blueprint;
  use Illuminate\Support\Facades\Schema;
  
  class CreateDoctorGovtDetailsTable extends Migration
  {
      
      public function up()
      {
          Schema::create('doctor_govt_details', function (Blueprint $table) {
              $table->id();
              $table->integer('doctor_id')->nullable();$table->integer('govt_details_id')->nullable();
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
          Schema::dropIfExists('doctor_govt_details');
      }
  }
  