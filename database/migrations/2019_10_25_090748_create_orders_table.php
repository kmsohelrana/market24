<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateOrdersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('user_id');
            $table->string('name', 128);
            $table->text('address');
            $table->text('email')->nullable();
            $table->text('comments')->nullable();
            $table->text('district')->nullable();
            $table->string('number', 16);
            $table->decimal('totalQty');
            $table->decimal('subTotal');
            $table->decimal('discount')->nullable();
            $table->decimal('shipping_charge')->nullable();
            $table->decimal('grandTotal');
            $table->enum('delivery_status', ['approved','pending','delivered','cancel','rejected','dispatch','quality_check'])->default('pending');
            $table->enum('payment_method',['cash','bkash','rocket']);
            $table->string('payment_number', 16)->nullable();
            $table->enum('payment_status', ['pending','paid','partials'])->default('pending');
            $table->enum('delivery_method',['standard'])->default('standard');
            $table->unsignedBigInteger('admin_id')->nullable();
            $table->timestamps();
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('admin_id')->references('id')->on('admins')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('orders');
    }
}
