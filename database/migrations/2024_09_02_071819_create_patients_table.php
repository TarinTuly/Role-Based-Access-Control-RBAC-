<?php

  use Illuminate\Database\Migrations\Migration;
  use Illuminate\Database\Schema\Blueprint;
  use Illuminate\Support\Facades\Schema;
  
  class CreatePatientsTable extends Migration
  {
      
      public function up()
      {
          Schema::create('patients', function (Blueprint $table) {
              $table->id();
              $table->string('bloodgroup')->nullable();$table->string('height')->nullable();$table->integer('weight')->nullable();$table->integer('is_under_doctor_care')->nullable();$table->integer('user_id')->nullable();$table->integer('disease_id')->nullable();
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
          Schema::dropIfExists('patients');
      }
  }
  