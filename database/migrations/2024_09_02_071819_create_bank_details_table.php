<?php

  use Illuminate\Database\Migrations\Migration;
  use Illuminate\Database\Schema\Blueprint;
  use Illuminate\Support\Facades\Schema;
  
  class CreateBankDetailsTable extends Migration
  {
      
      public function up()
      {
          Schema::create('bank_details', function (Blueprint $table) {
              $table->id();
              $table->string('bank_name')->nullable();$table->string('mobile_account')->nullable();$table->string('account_holder_name')->nullable();$table->string('address')->nullable();$table->string('branch')->nullable();$table->string('swift_code')->nullable();$table->string('name')->nullable();$table->integer('account_number')->nullable();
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
          Schema::dropIfExists('bank_details');
      }
  }
  