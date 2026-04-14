<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{

    public function run(): void
    {
        User::create(['name' => 'dafi', 'email' => 'dafi@gmail.com','role' => 'admin', 'status' => 'aktif' ,'password' => '12345']);
        User::create(['name' => 'andra', 'email' => 'andra@gmail.com','role' => 'staff', 'status' => 'aktif' ,'password' => '12345']);
    }
}
