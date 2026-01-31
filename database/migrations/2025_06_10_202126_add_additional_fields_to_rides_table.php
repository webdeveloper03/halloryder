<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddAdditionalFieldsToRidesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('rides', function (Blueprint $table) {
            if (!Schema::hasColumn('rides', 'price_id')){
                $table->integer('price_id')->after('booking_id')->nullable();
            }
            if (!Schema::hasColumn('rides', 'pickup_lat')){
                $table->string('pickup_lat')->after('total_amount')->nullable();
            }
            if (!Schema::hasColumn('rides', 'pickup_lan')){
                $table->string('pickup_lan')->after('pickup_lat')->nullable();
            }
            if (!Schema::hasColumn('rides', 'drop_lat')){
                $table->string('drop_lat')->after('pickup_lan')->nullable();
            }
            if (!Schema::hasColumn('rides', 'drop_lan')){
                $table->string('drop_lan')->after('drop_lat')->nullable();
            }
            if (!Schema::hasColumn('rides', 'drop_location')){
                $table->string('drop_location')->after('drop_lan')->nullable();
            }
            if (!Schema::hasColumn('rides', 'pickup_location')){
                $table->string('pickup_location')->after('drop_location')->nullable();
            }
            if (!Schema::hasColumn('rides', 'total_time')){
                $table->string('total_time')->after('pickup_location')->nullable();
            }
            if (!Schema::hasColumn('rides', 'total_km')){
                $table->string('total_km')->after('total_time')->nullable();
            }
            if (!Schema::hasColumn('rides', 'distance_km')){
                $table->string('distance_km')->after('total_km')->nullable();
            }
            if (!Schema::hasColumn('rides', 'distance_meter')){
                $table->string('distance_meter')->after('distance_km')->nullable();
            }
            if (!Schema::hasColumn('rides', 'distance_seconds')){
                $table->string('distance_seconds')->after('distance_meter')->nullable();
            }
            if (!Schema::hasColumn('rides', 'distance_minutes')){
                $table->string('distance_minutes')->after('distance_seconds')->nullable();
            }
            if (!Schema::hasColumn('rides', 'is_over_km')){
                $table->integer('is_over_km')->after('distance_minutes')->default(0)->comment('1 For Yes | 0 For No')->nullable();
            }
            if (!Schema::hasColumn('rides', 'over_km_amount')){
                $table->string('over_km_amount')->after('is_over_km')->nullable();
            }
            if (!Schema::hasColumn('rides', 'over_km_minutes')){
                $table->string('over_km_minutes')->after('over_km_amount')->nullable();
            }
            if (!Schema::hasColumn('rides', 'is_over_km_paid')){
                $table->integer('is_over_km_paid')->after('is_over_km')->default(0)->comment('1 For Paid | 0 For Not Paid')->nullable();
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
        Schema::table('rides', function (Blueprint $table) {
            if (!Schema::hasColumn('rides', 'price_id')){
                $table->integer('price_id')->after('booking_id')->nullable();
            }
            if (!Schema::hasColumn('rides', 'pickup_lat')){
                $table->string('pickup_lat')->after('total_amount')->nullable();
            }
            if (!Schema::hasColumn('rides', 'pickup_lan')){
                $table->string('pickup_lan')->after('pickup_lat')->nullable();
            }
            if (!Schema::hasColumn('rides', 'drop_lat')){
                $table->string('drop_lat')->after('pickup_lan')->nullable();
            }
            if (!Schema::hasColumn('rides', 'drop_lan')){
                $table->string('drop_lan')->after('drop_lat')->nullable();
            }
            if (!Schema::hasColumn('rides', 'drop_location')){
                $table->string('drop_location')->after('drop_lan')->nullable();
            }
            if (!Schema::hasColumn('rides', 'pickup_location')){
                $table->string('pickup_location')->after('drop_location')->nullable();
            }
            if (!Schema::hasColumn('rides', 'total_time')){
                $table->string('total_time')->after('pickup_location')->nullable();
            }
            if (!Schema::hasColumn('rides', 'total_km')){
                $table->string('total_km')->after('total_time')->nullable();
            }
            if (!Schema::hasColumn('rides', 'distance_km')){
                $table->string('distance_km')->after('total_km')->nullable();
            }
            if (!Schema::hasColumn('rides', 'distance_meter')){
                $table->string('distance_meter')->after('distance_km')->nullable();
            }
            if (!Schema::hasColumn('rides', 'distance_seconds')){
                $table->string('distance_seconds')->after('distance_meter')->nullable();
            }
            if (!Schema::hasColumn('rides', 'distance_minutes')){
                $table->string('distance_minutes')->after('distance_seconds')->nullable();
            }
            if (!Schema::hasColumn('rides', 'is_over_km')){
                $table->integer('is_over_km')->after('distance_minutes')->default(0)->comment('1 For Yes | 0 For No')->nullable();
            }
            if (!Schema::hasColumn('rides', 'over_km_amount')){
                $table->string('over_km_amount')->after('is_over_km')->nullable();
            }
            if (!Schema::hasColumn('rides', 'over_km_minutes')){
                $table->string('over_km_minutes')->after('over_km_amount')->nullable();
            }
            if (!Schema::hasColumn('rides', 'is_over_km_paid')){
                $table->integer('is_over_km_paid')->after('is_over_km')->default(0)->comment('1 For Paid | 0 For Not Paid')->nullable();
            }
        });
    }
}
