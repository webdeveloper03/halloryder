<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCarsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cars', function (Blueprint $table) {
            $table->id();
            $table->integer('car_type_id')->nullable();
            $table->string('car_name')->nullable();
            $table->string('car_slug')->nullable();
            $table->string('car_model')->nullable();
            $table->string('car_capacity')->nullable();
            $table->string('car_reg_number')->nullable();
            $table->longText('car_thumbnail')->nullable();
            $table->longText('car_photos')->nullable();
            $table->integer('car_fuel_type')->nullable()->comment('1 For Petrol | 2 For Diesel | 3 For CNG | 4 For Electric');
            $table->integer('car_status')->default(1)->nullable()->comment('1 For Active | 0 For Inactive');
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
        Schema::dropIfExists('cars');
    }
}
