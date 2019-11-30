<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCouriersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('couriers', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('user_id')->unsigned();
            $table->enum('service_type',['buy_pick_delivery','pick_delivery']);
            $table->string('product_name')->nullable();
            $table->text('product_details')->nullable();
            $table->text('product_image')->nullable();
            $table->text('product_url')->nullable();
            $table->text('product_audio')->nullable();
            $table->text('product_video')->nullable();
            $table->string('pick_country')->nullable();
            $table->string('drop_country')->nullable();
            $table->string('pick_name')->nullable();
            $table->string('pick_email')->nullable();
            $table->text('pick_address')->nullable();
            $table->string('pick_contact')->nullable();
            $table->dateTime('pick_date')->nullable();
            $table->string('drop_name')->nullable();
            $table->string('drop_email')->nullable();
            $table->text('drop_address')->nullable();
            $table->string('drop_contact')->nullable();
            $table->dateTime('drop_date')->nullable();
            $table->longText('additional_details')->nullable();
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
        Schema::dropIfExists('couriers');
    }
}
