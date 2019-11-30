<?php
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateUnknownProductsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('unknown_products', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('user_id');
            $table->string('product_name');
            $table->text('product_image')->nullable();
            $table->text('description')->nullable();
            $table->decimal('product_price')->nullable();;
            $table->integer('product_quantity');
            $table->string('contact_number');
            $table->string('email')->nullable();
            $table->string('address')->nullable();
            $table->string('zip')->nullable();
            $table->string('district')->nullable();
            $table->enum('delivery_status', ['approved','pending','delivered','cancel','rejected'])->default('pending');
            $table->enum('payment_method',['cash','bkash','rocket'])->default('cash');
            $table->string('payment_number', 16)->nullable();
            $table->enum('payment_status', ['pending','paid','partials'])->default('pending');
            $table->enum('delivery_method',['standard'])->default('standard');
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
        Schema::dropIfExists('unknown_products');
    }
}
