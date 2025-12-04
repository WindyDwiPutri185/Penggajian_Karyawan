<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Staff;
use Illuminate\Support\Facades\Hash;

class StaffSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        Staff::create([
            'name' => 'admin',
            'email' => 'admin21@gmail.com',
            'role' => 'admin',
            'password' => Hash::make('admin21') //bcrypt() cara enkripsi selain hash
        ]);
    }
}
