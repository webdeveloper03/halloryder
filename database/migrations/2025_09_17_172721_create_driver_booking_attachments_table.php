<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDriverBookingAttachmentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('driver_booking_attachments', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('ride_id')->nullable();
            $table->bigInteger('driver_id')->nullable();
            $table->string('attachment_type')->nullable();
            $table->longText('attachment')->nullable();
            $table->longText('meta_data')->nullable();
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
        Schema::dropIfExists('driver_booking_attachments');
    }
}
