<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->string('phone_number')->nullable();
            $table->longText('address')->nullable();
            $table->integer('state')->nullable();
            $table->integer('city')->nullable();
            $table->longText('profile_picture')->nullable();
            $table->integer('user_status')->default(1)->nullable()->comment('1 For Active | 0 For Inactive');
            $table->integer('is_social_login')->default(0)->nullable()->comment('0 For No | 1 For Yes');
            $table->string('social_media_id');
            $table->integer('created_by')->nullable();
            $table->integer('updated_by')->nullable();
            $table->rememberToken();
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
        Schema::dropIfExists('users');
    }
}
