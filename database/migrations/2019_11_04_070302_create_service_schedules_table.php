<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateServiceSchedulesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('service_schedules', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('service_id');
            $table->unsignedBigInteger('servicecategory_id');
            $table->string('mobile_number');
            $table->string('city');
            $table->string('zip_code');
            $table->text('address');
            $table->date('date');
            $table->time('time');
            $table->float('budget');
            $table->text('description')->nullable();
            $table->enum('delivery_status', ['approved','pending','delivered','cancel','rejected'])->default('pending');
            $table->unsignedBigInteger('admin_id')->nullable();
            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('service_schedules');
    }
}
