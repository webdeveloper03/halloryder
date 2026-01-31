<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddVendorId extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('rides', function (Blueprint $table) {
            if (!Schema::hasColumn('rides', 'vendor_id')){
                $table->integer('vendor_id')->after('booking_id')->nullable();
            }
        });
        Schema::table('bookings', function (Blueprint $table) {
            if (!Schema::hasColumn('bookings', 'vendor_id')){
                $table->integer('vendor_id')->after('user_id')->nullable();
            }
        });
        Schema::table('ride_details', function (Blueprint $table) {
             if (!Schema::hasColumn('ride_details', 'vendor_id')){
                $table->integer('vendor_id')->after('user_id')->nullable();
            }
        });
        Schema::table('ride_payments', function (Blueprint $table) {
            if (!Schema::hasColumn('ride_payments', 'vendor_id')){
                $table->integer('vendor_id')->after('user_id')->nullable();
            }
        });
        Schema::table('ride_reviews', function (Blueprint $table) {
            if (!Schema::hasColumn('ride_reviews', 'vendor_id')){
                $table->integer('vendor_id')->after('user_id')->nullable();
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
            if (!Schema::hasColumn('rides', 'vendor_id')){
                $table->integer('vendor_id')->after('booking_id')->nullable();
            }
        });
        Schema::table('bookings', function (Blueprint $table) {
            if (!Schema::hasColumn('bookings', 'vendor_id')){
                $table->integer('vendor_id')->after('user_id')->nullable();
            }
        });
        Schema::table('ride_details', function (Blueprint $table) {
             if (!Schema::hasColumn('ride_details', 'vendor_id')){
                $table->integer('vendor_id')->after('user_id')->nullable();
            }
        });
        Schema::table('ride_payments', function (Blueprint $table) {
            if (!Schema::hasColumn('ride_payments', 'vendor_id')){
                $table->integer('vendor_id')->after('user_id')->nullable();
            }
        });
        Schema::table('ride_reviews', function (Blueprint $table) {
            if (!Schema::hasColumn('ride_reviews', 'vendor_id')){
                $table->integer('vendor_id')->after('user_id')->nullable();
            }
        });
    }
}
