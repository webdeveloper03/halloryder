<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateVendorWalletPaymentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('vendor_wallet_payments', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('vendor_id')->nullable();
            $table->bigInteger('vendor_wallet_id')->nullable();
            $table->string('wallet_amount')->nullable();
            $table->integer('payment_type')->default(1)->comment('1 For Razorpay')->nullable();
            $table->string('payment_method')->nullable();
            $table->string('reference_id')->nullable();
            $table->longText('payment_details')->nullable();
            $table->integer('payment_status')->comment('1 For Success | 2 For Pending | 3 For Cancelled | 4 For Failed')->nullable();
            $table->longText('payment_notes')->nullable();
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
        Schema::dropIfExists('vendor_wallet_payments');
    }
}
