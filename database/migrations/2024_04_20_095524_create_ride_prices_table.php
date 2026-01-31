<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRidePricingTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ride_prices', function (Blueprint $table) {
            $table->id();
            $table->integer('car_type_id')->nullable();
            $table->integer('ride_type')->nullable()->comment('1 For Per Seat | 2 For One Way Ride | 3 For Round Trip');
            $table->integer('from_state_id')->nullable();
            $table->integer('from_city_id')->nullable();
            $table->integer('to_state_id')->nullable();
            $table->integer('to_city_id')->nullable();
            $table->integer('per_seat')->nullable();
            $table->string('strike_price')->nullable();
            $table->string('sale_price')->nullable();
            $table->integer('price_status')->default(1)->nullable()->comment('1 For Active | 0 For Inactive');
            $table->integer('created_by')->nullable();
            $table->integer('updated_by')->nullable();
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
        Schema::dropIfExists('ride_prices');
    }
}
