<?php

  use Illuminate\Database\Migrations\Migration;
  use Illuminate\Database\Schema\Blueprint;
  use Illuminate\Support\Facades\Schema;
  
  class CreateAdviceTable extends Migration
  {
      
      public function up()
      {
          Schema::create('advices', function (Blueprint $table) {
              $table->id();
              $table->string('advice')->nullable();$table->integer('consultation')->nullable();$table->integer('prescription_id')->nullable();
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
          Schema::dropIfExists('advices');
      }
  }
  