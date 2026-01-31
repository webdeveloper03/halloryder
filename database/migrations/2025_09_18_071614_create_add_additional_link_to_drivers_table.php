<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAddAdditionalLinkToDriversTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('drivers', function (Blueprint $table) {
            if (!Schema::hasColumn('drivers', 'live_location_link')){
                $table->longText('live_location_link')->after('current_location')->nullable();
            }
            if (!Schema::hasColumn('drivers', 'aadhaar_document')){
                $table->longText('aadhaar_document')->after('pan_card')->nullable();
            }
            if (!Schema::hasColumn('drivers', 'pan_document')){
                $table->longText('pan_document')->after('aadhaar_document')->nullable();
            }
            if (!Schema::hasColumn('drivers', 'city_pin_id')){
                $table->integer('city_pin_id')->after('postal')->nullable();
            }
            if (!Schema::hasColumn('drivers', 'franchise_id')){
                $table->integer('franchise_id')->after('city_pin_id')->nullable();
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
            if (!Schema::hasColumn('drivers', 'live_location_link')){
                $table->longText('live_location_link')->after('current_location')->nullable();
            }
            if (!Schema::hasColumn('drivers', 'aadhaar_document')){
                $table->longText('aadhaar_document')->after('pan_card')->nullable();
            }
            if (!Schema::hasColumn('drivers', 'pan_document')){
                $table->longText('pan_document')->after('aadhaar_document')->nullable();
            }
            if (!Schema::hasColumn('drivers', 'city_pin_id')){
                $table->integer('city_pin_id')->after('postal')->nullable();
            }
            if (!Schema::hasColumn('drivers', 'franchise_id')){
                $table->integer('franchise_id')->after('city_pin_id')->nullable();
            }
        });
    }
}
