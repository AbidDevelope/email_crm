<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use app\Models\User;
class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create(['name' => 'Admin', 'email' => 'admin@crm.test', 'password' => bcrypt('admin123'), 'role' => 'admin']);
User::create(['name' => 'Sales', 'email' => 'sales@crm.test', 'password' => bcrypt('sales123'), 'role' => 'sales']);
    }
}
