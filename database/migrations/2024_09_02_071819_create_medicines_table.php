<?php

  use Illuminate\Database\Migrations\Migration;
  use Illuminate\Database\Schema\Blueprint;
  use Illuminate\Support\Facades\Schema;
  
  class CreateMedicinesTable extends Migration
  {
      
      public function up()
      {
          Schema::create('medicines', function (Blueprint $table) {
              $table->id();
              $table->string('generic_name')->nullable();$table->string('brand_name')->nullable();$table->string('dose_frequency')->nullable();$table->string('dose_duration')->nullable();$table->string('instruction')->nullable();$table->string('duration_unit')->nullable();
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
          Schema::dropIfExists('medicines');
      }
  }
  