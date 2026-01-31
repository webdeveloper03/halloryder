<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddPaymentTypeFieldToRidePaymentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('ride_payments', function (Blueprint $table) {
            if (!Schema::hasColumn('ride_payments', 'transaction_type')){
                $table->integer('transaction_type')->after('ride_id')->default(1)->comment('1 For Ride Payment | 2 For Ride Extra Time Fair')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('ride_payments', function (Blueprint $table) {
            if (!Schema::hasColumn('ride_payments', 'transaction_type')){
                $table->integer('transaction_type')->after('ride_id')->default(1)->comment('1 For Ride Payment | 2 For Ride Extra Time Fair')->nullable();
            }
        });
    }
}
