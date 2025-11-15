<?php

  use Illuminate\Database\Migrations\Migration;
  use Illuminate\Database\Schema\Blueprint;
  use Illuminate\Support\Facades\Schema;
  
  class CreateMedicalCertificatesTable extends Migration
  {
      
      public function up()
      {
          Schema::create('medical_certificates', function (Blueprint $table) {
              $table->id();
              $table->string('number')->nullable();$table->string('name')->nullable();$table->string('key')->nullable();$table->string('url')->nullable();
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
          Schema::dropIfExists('medical_certificates');
      }
  }
  