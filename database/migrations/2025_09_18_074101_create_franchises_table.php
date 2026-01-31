<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFranchisesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('franchises', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();
            $table->string('email')->unique()->nullable();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->string('phone_number')->nullable();
            $table->longText('address')->nullable();
            $table->string('city')->nullable();
            $table->string('state')->nullable();
            $table->string('postal')->nullable();
            $table->integer('city_pin_id')->nullable();
            $table->longText('profile_picture')->nullable();
            $table->integer('franchise_status')->default(1)->nullable()->comment('1 For Active | 0 For Inactive');
            $table->string('account_name')->nullable();
            $table->string('account_number')->nullable();
            $table->string('account_ifsc')->nullable();
            $table->string('account_bank')->nullable();
            $table->string('account_branch')->nullable();
            $table->string('account_upi')->nullable();
            $table->string('aadhar_number')->nullable();
            $table->string('pan_card')->nullable();
            $table->longText('aadhaar_document')->nullable();
            $table->longText('pan_document')->nullable();
            $table->integer('fr_state_id')->nullable();
            $table->integer('fr_city_id')->nullable();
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
        Schema::dropIfExists('franchises');
    }
}
