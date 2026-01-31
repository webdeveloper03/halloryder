<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddDistanceFieldsToBookingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('bookings', function (Blueprint $table) {
            if (!Schema::hasColumn('bookings', 'distance_km')){
                $table->string('distance_km')->after('booked_seats')->nullable();
            }
            if (!Schema::hasColumn('bookings', 'distance_meter')){
                $table->string('distance_meter')->after('distance_km')->nullable();
            }
            if (!Schema::hasColumn('bookings', 'distance_seconds')){
                $table->string('distance_seconds')->after('distance_meter')->nullable();
            }
            if (!Schema::hasColumn('bookings', 'distance_minutes')){
                $table->string('distance_minutes')->after('distance_seconds')->nullable();
            }
            if (!Schema::hasColumn('bookings', 'car_type_id')){
                $table->integer('car_type_id')->after('ride_type')->nullable();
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
        Schema::table('bookings', function (Blueprint $table) {
            if (!Schema::hasColumn('bookings', 'distance_km')){
                $table->string('distance_km')->after('booked_seats')->nullable();
            }
            if (!Schema::hasColumn('bookings', 'distance_meter')){
                $table->string('distance_meter')->after('distance_km')->nullable();
            }
            if (!Schema::hasColumn('bookings', 'distance_seconds')){
                $table->string('distance_seconds')->after('distance_meter')->nullable();
            }
            if (!Schema::hasColumn('bookings', 'distance_minutes')){
                $table->string('distance_minutes')->after('distance_seconds')->nullable();
            }
            if (!Schema::hasColumn('bookings', 'car_type_id')){
                $table->integer('car_type_id')->after('ride_type')->nullable();
            }
        });
    }
}
