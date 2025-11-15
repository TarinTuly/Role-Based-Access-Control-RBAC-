<?php

  use Illuminate\Database\Migrations\Migration;
  use Illuminate\Database\Schema\Blueprint;
  use Illuminate\Support\Facades\Schema;
  
  class CreateSlotsTable extends Migration
  {
      
      public function up()
      {
          Schema::create('slots', function (Blueprint $table) {
              $table->id();
              $table->date('date')->nullable();$table->time('from')->nullable();$table->time('to')->nullable();$table->integer('is_booked')->nullable();$table->integer('is_active')->nullable();$table->integer('doctor_id')->nullable();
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
          Schema::dropIfExists('slots');
      }
  }
  