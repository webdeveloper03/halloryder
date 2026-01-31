<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddDefaultAdminFieldToAdminsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('admins', function (Blueprint $table) {
            $table->integer('admin_type')->after('profile_picture')->default(1)->comment('1 For Super Admin | 2 For Admin')->nullable();
            $table->integer('is_default_admin')->after('admin_type')->default(0)->comment('1 For Yes | 0 For No')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('admins', function (Blueprint $table) {
            $table->dropColumn('admin_type');
            $table->dropColumn('is_default_admin');
        });
    }
}
