<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAddAdditionalFieldsToRidePricesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('ride_prices', function (Blueprint $table) {
            if (!Schema::hasColumn('ride_prices', 'driver_commission')){
                $table->string('driver_commission')->after('sale_price')->nullable();
            }
            if (!Schema::hasColumn('ride_prices', 'franchise_commission')){
                $table->string('franchise_commission')->after('driver_commission')->nullable();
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
            if (!Schema::hasColumn('ride_prices', 'driver_commission')){
                $table->string('driver_commission')->after('sale_price')->nullable();
            }
            if (!Schema::hasColumn('ride_prices', 'franchise_commission')){
                $table->string('franchise_commission')->after('driver_commission')->nullable();
            }
        });
    }
}
