<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBookingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('user_id')->nullable();
            $table->date('date')->nullable();
            $table->enum('ride_type', [1,2,3])->default(1)->comment('1 For One Way | 2 For Round Way | 3 For Shared Booking')->nullable();
            $table->enum('status', [0,1,2])->default(1)->comment('0 - Pending | 1 For Confirmed | 2 For Assigned')->nullable();
            $table->integer('booked_seats')->default(0)->nullable();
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
        Schema::dropIfExists('bookings');
    }
}
