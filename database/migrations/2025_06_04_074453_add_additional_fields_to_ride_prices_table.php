<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddAdditionalFieldsToRidePricesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('ride_prices', function (Blueprint $table) {
            if (!Schema::hasColumn('ride_prices', 'time_slot')){
                $table->integer('time_slot')->after('per_seat')->nullable();
            }
            if (!Schema::hasColumn('ride_prices', 'car_id')){
                $table->integer('car_id')->after('car_type_id')->nullable();
            }
            if (!Schema::hasColumn('ride_prices', 'cost_per_minute')){
                $table->string('cost_per_minute')->after('time_slot')->nullable();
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
        Schema::table('ride_prices', function (Blueprint $table) {
            if (!Schema::hasColumn('ride_prices', 'time_slot')){
                $table->integer('time_slot')->after('per_seat')->nullable();
            }
            if (!Schema::hasColumn('ride_prices', 'car_id')){
                $table->integer('car_id')->after('car_type_id')->nullable();
            }
            if (!Schema::hasColumn('ride_prices', 'cost_per_minute')){
                $table->string('cost_per_minute')->after('time_slot')->nullable();
            }
        });
    }
}
