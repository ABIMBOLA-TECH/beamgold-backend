<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
  public function up()
{
    Schema::create('orders', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('user_id')->nullable(); // if using auth
        $table->json('cart_items');
        $table->string('shipping_name');
        $table->string('shipping_phone');
        $table->string('shipping_address');
        $table->string('shipping_state');
        $table->string('payment_method');
        $table->string('status')->default('pending'); // pending, paid, shipped
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
