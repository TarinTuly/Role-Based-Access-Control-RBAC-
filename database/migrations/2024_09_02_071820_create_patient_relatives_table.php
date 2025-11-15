<?php

  use Illuminate\Database\Migrations\Migration;
  use Illuminate\Database\Schema\Blueprint;
  use Illuminate\Support\Facades\Schema;
  
  class CreatePatientRelativesTable extends Migration
  {
      
      public function up()
      {
          Schema::create('patient_relatives', function (Blueprint $table) {
              $table->id();
              $table->string('full_name')->nullable();$table->string('height')->nullable();$table->string('bloodgroup')->nullable();$table->integer('weight')->nullable();$table->date('dob')->nullable();$table->integer('is_under_doctor_care')->nullable();$table->string('gender')->nullable();$table->integer('patient_id')->nullable();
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
          Schema::dropIfExists('patient_relatives');
      }
  }
  