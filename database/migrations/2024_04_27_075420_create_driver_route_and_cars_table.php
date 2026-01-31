<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDriverRouteAndCarsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('driver_route_and_cars', function (Blueprint $table) {
            $table->id();
            $table->integer('driver_id')->nullable();
            $table->integer('from_city')->nullable();
            $table->integer('from_state')->nullable();
            $table->integer('to_city')->nullable();
            $table->integer('to_state')->nullable();
            $table->integer('car_type_id')->nullable();
            $table->integer('car_id')->nullable();
            $table->integer('ride_type')->nullable()->comment('1 For One Way | 2 For Round Way | 3 For Shared Booking');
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
        Schema::dropIfExists('driver_route_and_cars');
    }
}
