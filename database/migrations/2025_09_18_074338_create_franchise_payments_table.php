<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFranchisePaymentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('franchise_payments', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('franchise_id')->nullable();
            $table->bigInteger('price_id')->nullable();
            $table->string('total_amount')->nullable();
            $table->integer('discount_type')->comment('1 For Percentage | 2 For Amount')->nullable();
            $table->string('discount_value')->nullable();
            $table->string('discount_amount')->nullable();
            $table->string('paid_amount')->nullable();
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
        Schema::dropIfExists('franchise_payments');
    }
}
