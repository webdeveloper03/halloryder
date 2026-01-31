<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddRideDurationColumnsToRidePricesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('ride_prices', function (Blueprint $table) {
            $table->string('ride_duration')->after('ride_type')->nullable();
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
            $table->dropColumn('ride_duration');
        });
    }
}
