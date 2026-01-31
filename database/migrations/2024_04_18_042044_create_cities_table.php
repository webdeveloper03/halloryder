<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCitiesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cities', function (Blueprint $table) {
            $table->id();
            $table->integer('state_id')->nullable()->comment('States Table ID');
            $table->string('city_name')->nullable();
            $table->string('city_slug')->nullable();
            $table->string('city_lat')->nullable();
            $table->string('city_lang')->nullable();
            $table->string('city_place_id')->nullable();
            $table->string('city_google_id')->nullable();
            $table->integer('city_status')->default(1)->nullable()->comment('1 For Active | 0 For Inactive');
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
        Schema::dropIfExists('cities');
    }
}
