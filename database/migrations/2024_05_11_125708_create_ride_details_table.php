<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRideDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ride_details', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('ride_id')->nullable();
            $table->bigInteger('driver_id')->nullable();
            $table->bigInteger('user_id')->nullable();
            $table->bigInteger('booking_id')->nullable();
            $table->bigInteger('car_id')->nullable();
            $table->bigInteger('car_type_id')->nullable();
            $table->date('date')->nullable();
            $table->integer('booked_seats')->default(0)->nullable();
            $table->float('amount')->default(0)->nullable();
            $table->enum('ride_type', [1,2,3])->default(1)->comment('1 For One Way | 2 For Round Way | 3 For Shared Booking')->nullable();
            $table->enum('status', [1,2,3,4,5])->default(1)->comment('1 For Active | 2 For Started | 3 For Completed | 4 Cancelled by user | 5 Cancelled by driver')->nullable();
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
        Schema::dropIfExists('ride_details');
    }
}
