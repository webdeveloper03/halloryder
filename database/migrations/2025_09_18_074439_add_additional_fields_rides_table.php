<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddAdditionalFieldsRidesTable extends Migration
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
            if (!Schema::hasColumn('rides', 'cancel_reason')){
                $table->longText('cancel_reason')->after('status')->nullable();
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
            if (!Schema::hasColumn('rides', 'cancel_reason')){
                $table->longText('cancel_reason')->after('status')->nullable();
            }
        });
    }
}
