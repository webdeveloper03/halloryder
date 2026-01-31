<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddLocationAndOnlineFieldsToDriversTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('drivers', function (Blueprint $table) {
            if (!Schema::hasColumn('drivers', 'latitude')){
                $table->double('latitude')->after('postal')->nullable();
            }
            if (!Schema::hasColumn('drivers', 'longitude')){
                $table->double('longitude')->after('latitude')->nullable();
            }
            if (!Schema::hasColumn('drivers', 'current_location')){
                $table->string('current_location')->after('longitude')->nullable();
            }
            if (!Schema::hasColumn('drivers', 'car_type_id')){
                $table->integer('car_type_id')->after('current_location')->nullable();
            }
            if (!Schema::hasColumn('drivers', 'car_id')){
                $table->integer('car_id')->after('car_type_id')->nullable();
            }
            if (!Schema::hasColumn('drivers', 'online_status')){
                $table->integer('online_status')->after('driver_status')->default(0)->nullable()->comment('1 For Online | 0 For Offline');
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
        Schema::table('drivers', function (Blueprint $table) {
            if (!Schema::hasColumn('drivers', 'latitude')){
                $table->double('latitude')->after('postal')->nullable();
            }
            if (!Schema::hasColumn('drivers', 'longitude')){
                $table->double('longitude')->after('latitude')->nullable();
            }
            if (!Schema::hasColumn('drivers', 'current_location')){
                $table->string('current_location')->after('longitude')->nullable();
            }
            if (!Schema::hasColumn('drivers', 'car_type_id')){
                $table->integer('car_type_id')->after('current_location')->nullable();
            }
            if (!Schema::hasColumn('drivers', 'car_id')){
                $table->integer('car_id')->after('car_type_id')->nullable();
            }
            if (!Schema::hasColumn('drivers', 'online_status')){
                $table->integer('online_status')->after('driver_status')->default(0)->nullable()->comment('1 For Online | 0 For Offline');
            }
        });
    }
}
