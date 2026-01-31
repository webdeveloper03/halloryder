<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddPickupFieldsToBookingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->longText('pickup_location')->after('drop_city')->nullable();
            $table->longText('drop_location')->after('pickup_location')->nullable();
            $table->string('pickup_time')->after('drop_location')->nullable();
            $table->string('drop_lat')->after('pickup_time')->nullable();
            $table->string('drop_lan')->after('drop_lat')->nullable();
            $table->string('pickup_lat')->after('drop_lan')->nullable();
            $table->string('pickup_lan')->after('pickup_lat')->nullable();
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
            $table->dropColumn('pickup_location');
            $table->dropColumn('drop_location');
            $table->dropColumn('pickup_time');
            $table->dropColumn('drop_lat');
            $table->dropColumn('drop_lan');
            $table->dropColumn('pickup_lat');
            $table->dropColumn('pickup_lan');
        });
    }
}
