<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddAdditionalDetailsToDriversTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('drivers', function (Blueprint $table) {
            $table->string('account_name')->after('car_id')->nullable();
            $table->string('account_number')->after('account_name')->nullable();
            $table->string('account_ifsc')->after('account_number')->nullable();
            $table->string('account_bank')->after('account_ifsc')->nullable();
            $table->string('account_branch')->after('account_bank')->nullable();
            $table->string('account_upi')->after('account_branch')->nullable();
            $table->string('aadhar_number')->after('account_upi')->nullable();
            $table->string('pan_card')->after('aadhar_number')->nullable();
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
            $table->string('account_name')->after('car_id')->nullable();
            $table->string('account_number')->after('account_name')->nullable();
            $table->string('account_ifsc')->after('account_number')->nullable();
            $table->string('account_bank')->after('account_ifsc')->nullable();
            $table->string('account_branch')->after('account_bank')->nullable();
            $table->string('account_upi')->after('account_branch')->nullable();
            $table->string('aadhar_number')->after('account_upi')->nullable();
            $table->string('pan_card')->after('aadhar_number')->nullable();
        });
    }
}
