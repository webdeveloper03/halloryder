<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFranchisePayoutsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('franchise_payouts', function (Blueprint $table) {
            $table->id();
            $table->integer('franchise_id')->nullable();
            $table->integer('driver_id')->nullable();
            $table->integer('ride_id')->nullable();
            $table->string('payout_amount')->nullable();
            $table->integer('payout_status')->nullable();
            $table->string('payment_method')->nullable();
            $table->string('payment_reference')->nullable();
            $table->date('payment_date')->nullable();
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
        Schema::dropIfExists('franchise_payouts');
    }
}
