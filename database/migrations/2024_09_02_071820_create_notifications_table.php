<?php

  use Illuminate\Database\Migrations\Migration;
  use Illuminate\Database\Schema\Blueprint;
  use Illuminate\Support\Facades\Schema;
  
  class CreateNotificationsTable extends Migration
  {
      
      public function up()
      {
          Schema::create('notifications', function (Blueprint $table) {
              $table->id();
              $table->string('title')->nullable();$table->string('body')->nullable();$table->string('type')->nullable();$table->integer('user_id')->nullable();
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
          Schema::dropIfExists('notifications');
      }
  }
  