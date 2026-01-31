<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Admin;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $admin = Admin::updateOrCreate(['email' => 'webdeveloper030303@gmail.com'],
        [
            'name' => 'Super Admin',
            'email' => 'webdeveloper030303@gmail.com',
            'email_verified_at' => now(), 
            'password' => bcrypt('123456'),
            'admin_status' => 1, 
            'created_by' => 1,
            'updated_by' => 1,
        ]);

        dd('Admin created successfully');
    }
}