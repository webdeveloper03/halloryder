<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCityPinCodesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('city_pin_codes', function (Blueprint $table) {
            $table->id();
            $table->integer('state_id')->nullable();
            $table->integer('city_id')->nullable();
            $table->string('pin_code')->nullable();
            $table->integer('pin_code_status')->default(1)->nullable()->comment('1 For Active | 0 For Inactive');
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
        Schema::dropIfExists('city_pin_codes');
    }
}
