<?php

  use Illuminate\Database\Migrations\Migration;
  use Illuminate\Database\Schema\Blueprint;
  use Illuminate\Support\Facades\Schema;
  
  class CreateGovtDetailsTable extends Migration
  {
      
      public function up()
      {
          Schema::create('govt_details', function (Blueprint $table) {
              $table->id();
              $table->string('number')->nullable();$table->string('name')->nullable();$table->string('key')->nullable();$table->string('url')->nullable();$table->string('duration_unit')->nullable();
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
          Schema::dropIfExists('govt_details');
      }
  }
  