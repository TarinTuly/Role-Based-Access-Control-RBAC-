<?php

  use Illuminate\Database\Migrations\Migration;
  use Illuminate\Database\Schema\Blueprint;
  use Illuminate\Support\Facades\Schema;
  
  class CreateAppoinmentsTable extends Migration
  {
      
      public function up()
      {
          Schema::create('appoinments', function (Blueprint $table) {
              $table->id();
              $table->integer('doctor_id')->nullable();$table->integer('patient_id')->nullable();$table->integer('slot_id')->nullable();$table->string('status')->nullable();$table->integer('is_prescription_written')->nullable();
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
          Schema::dropIfExists('appoinments');
      }
  }
  