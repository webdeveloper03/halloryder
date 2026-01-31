<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRidesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('rides', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('booking_id')->nullable();
            $table->integer('booked_seats')->nullable();
            $table->integer('remaining_seats')->nullable();
            $table->integer('total_seats')->nullable();
            $table->dateTime('start_time')->nullable();
            $table->dateTime('end_time')->nullable();
            $table->string('ride_uid')->nullable();
            $table->enum('ride_type', [1,2,3])->default(1)->comment('1 For One Way | 2 For Round Way | 3 For Shared Booking')->nullable();
            $table->enum('status', [1,2,3,4,5])->default(1)->comment('1 For Active | 2 For Started | 3 For Completed | 4 Cancelled by user | 5 Cancelled by driver')->nullable();
            $table->float('amount')->nullable();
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
        Schema::dropIfExists('rides');
    }
}
