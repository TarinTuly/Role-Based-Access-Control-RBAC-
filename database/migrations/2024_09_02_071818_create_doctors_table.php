<?php

  use Illuminate\Database\Migrations\Migration;
  use Illuminate\Database\Schema\Blueprint;
  use Illuminate\Support\Facades\Schema;
  
  class CreateDoctorsTable extends Migration
  {
      
      public function up()
      {
          Schema::create('doctors', function (Blueprint $table) {
              $table->id();
              $table->string('title')->nullable();$table->string('degree')->nullable();$table->string('institute')->nullable();$table->string('medical_field')->nullable();$table->string('chamber_address')->nullable();$table->integer('experience_year')->nullable();$table->integer('consultation_fee')->nullable();$table->integer('followup_fee')->nullable();$table->integer('is_24_7')->nullable();$table->string('gender')->nullable();$table->integer('user_id')->nullable();$table->text('about')->nullable();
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
          Schema::dropIfExists('doctors');
      }
  }
  